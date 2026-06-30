<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SepayWebhookController extends Controller
{
    /**
     * Handle the incoming SePay Webhook request.
     */
    public function handleWebhook(Request $request)
    {
        Log::info('SePay Webhook received payload', ['payload' => $request->all(), 'headers' => $request->headers->all()]);

        // 1. Verify SePay HMAC signature if secret is set
        $sepaySecret = config('services.payment.sepay_webhook_secret');
        $expectedKey = config('services.payment.sepay_api_key');

        if (empty($sepaySecret) && empty($expectedKey)) {
            Log::critical('SePay Webhook: Webhook received but neither HMAC secret nor API Key is configured.');
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Payment gateway credentials not configured.'
            ], 500);
        }

        if (!empty($sepaySecret)) {
            $signature = $request->header('X-SePay-Signature');
            $timestamp = $request->header('X-SePay-Timestamp');
            
            if (!$signature || !$timestamp) {
                Log::warning('SePay Webhook: Missing X-SePay-Signature or X-SePay-Timestamp headers');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Missing signature or timestamp'
                ], 401);
            }

            // Clean the signature: SePay might format it as "sha256={hash}"
            $signatureClean = str_replace('sha256=', '', $signature);

            // Reconstruct the sign string: {timestamp}.{raw_body}
            $rawBody = $request->getContent();
            $signData = $timestamp . '.' . $rawBody;

            // Generate HMAC signature
            $expectedSignature = hash_hmac('sha256', $signData, $sepaySecret);

            if (!hash_equals($expectedSignature, $signatureClean)) {
                Log::warning('SePay Webhook: Invalid HMAC signature match attempt', [
                    'signature_received' => $signatureClean,
                    'expected' => $expectedSignature
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Invalid Signature'
                ], 401);
            }
        } else {
            // Fallback to legacy API Key verification
            $authHeader = $request->header('Authorization');
            if (!$authHeader || ($authHeader !== 'Apikey ' . $expectedKey && $authHeader !== $expectedKey)) {
                Log::warning('SePay Webhook unauthorized access attempt', ['auth_header' => $authHeader]);
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Invalid API Key'
                ], 401);
            }
        }

        // Validate transfer type (must be money-in 'in')
        if ($request->input('transferType') !== 'in') {
            return response()->json([
                'success' => false,
                'message' => 'Ignore: Not a money-in transaction.'
            ], 200);
        }

        $transactionCode = $request->input('code') ?? $request->input('id');
        if (!$transactionCode) {
            return response()->json([
                'success' => false,
                'message' => 'Missing transaction code.'
            ], 400);
        }

        // Check if transaction has already been processed
        $exists = PaymentTransaction::where('transaction_code', $transactionCode)->exists();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction already processed.'
            ], 200);
        }

        $content = strtoupper($request->input('content', ''));
        $normalizedContent = preg_replace('/[^A-Z0-9]/', '', $content);
        $transferAmount = (float) $request->input('transferAmount', 0);

        // Fetch all pending orders from last 30 days to match content
        $pendingOrders = Order::where('status', 'pending')
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        $matchedOrder = null;
        foreach ($pendingOrders as $order) {
            $paymentContent = strtoupper($order->payment_content ?? '');
            $normalizedPaymentContent = preg_replace('/[^A-Z0-9]/', '', $paymentContent);

            $orderCode = strtoupper($order->order_code ?? '');
            $normalizedOrderCode = preg_replace('/[^A-Z0-9]/', '', $orderCode);
            
            // Check if the webhook content contains the order payment content or order code (normalized)
            if ($normalizedPaymentContent !== '' && str_contains($normalizedContent, $normalizedPaymentContent)) {
                $matchedOrder = $order;
                break;
            }
            if ($normalizedOrderCode !== '' && str_contains($normalizedContent, $normalizedOrderCode)) {
                $matchedOrder = $order;
                break;
            }
        }

        if (!$matchedOrder) {
            // Log as unmatched transaction
            PaymentTransaction::create([
                'gateway' => $request->input('gateway', 'SePay'),
                'transaction_code' => $transactionCode,
                'amount' => $transferAmount,
                'content' => $request->input('content'),
                'status' => 'unmatched',
                'raw_payload' => $request->all(),
                'received_at' => now(),
            ]);

            Log::warning('SePay Webhook: No pending order matched for transfer content', ['content' => $content, 'code' => $transactionCode]);

            return response()->json([
                'success' => false,
                'message' => 'Order not found for content: ' . $content
            ], 200);
        }

        // Check if the amount is sufficient
        if ($transferAmount < $matchedOrder->final_amount) {
            // Record as partial payment
            PaymentTransaction::create([
                'order_id' => $matchedOrder->id,
                'gateway' => $request->input('gateway', 'SePay'),
                'transaction_code' => $transactionCode,
                'amount' => $transferAmount,
                'content' => $request->input('content'),
                'status' => 'partial',
                'raw_payload' => $request->all(),
                'received_at' => now(),
            ]);

            Log::warning('SePay Webhook: Partial payment received', [
                'order_code' => $matchedOrder->order_code,
                'expected' => $matchedOrder->final_amount,
                'received' => $transferAmount
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Partial payment received. Expected: ' . $matchedOrder->final_amount . ', Received: ' . $transferAmount
            ], 200);
        }

        // Successful payment processing
        $matchedOrder->update([
            'status' => 'paid',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'transaction_id' => $transactionCode,
        ]);

        PaymentTransaction::create([
            'order_id' => $matchedOrder->id,
            'gateway' => $request->input('gateway', 'SePay'),
            'transaction_code' => $transactionCode,
            'amount' => $transferAmount,
            'content' => $request->input('content'),
            'status' => 'success',
            'raw_payload' => $request->all(),
            'received_at' => now(),
        ]);

        // Send payment success email
        $customer = $matchedOrder->customer;
        if ($customer && $customer->email) {
            try {
                $matchedOrder->load('landingPage');
                $landingPage = $matchedOrder->landingPage;

                $customSubject = $landingPage ? ($landingPage->settings['custom_payment_success_subject'] ?? null) : null;
                $customBody = $landingPage ? ($landingPage->settings['custom_payment_success_body'] ?? null) : null;

                if (!empty($customSubject) && !empty($customBody)) {
                    \App\Jobs\SendCampaignEmailJob::dispatch(
                        $customer->email,
                        $customer->name,
                        $customSubject,
                        $customBody,
                        ['payment_success', "Landing-{$landingPage->id}", "Course-{$matchedOrder->course_id}"],
                        $customer->id,
                        $matchedOrder->id,
                        null,
                        'payment_success'
                    );
                } else {
                    $trigger = \App\Models\CourseEmailTrigger::where('course_id', $matchedOrder->course_id)
                        ->where('trigger_type', 'payment_success')
                        ->where('is_active', true)
                        ->first();

                    if ($trigger) {
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $trigger->email_subject,
                            $trigger->email_body_html,
                            ['payment_success', "Course-{$matchedOrder->course_id}"],
                            $customer->id,
                            $matchedOrder->id,
                            null,
                            'payment_success'
                        );
                    } else {
                        $subject = '[Xác nhận thanh toán] Đơn hàng ' . $matchedOrder->order_code . ' đã hoàn tất';
                        $htmlContent = (new \App\Mail\OrderNotificationMail($matchedOrder, 'payment_success'))->render();
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $subject,
                            $htmlContent,
                            ['payment_success', "Course-{$matchedOrder->course_id}"],
                            $customer->id,
                            $matchedOrder->id,
                            null,
                            'payment_success'
                        );
                    }
                }
            } catch (\Exception $e) {
                Log::error('Failed to dispatch payment success email job: ' . $e->getMessage());
                \App\Models\EmailLog::create([
                    'customer_id' => $customer->id,
                    'order_id' => $matchedOrder->id,
                    'email' => $customer->email,
                    'subject' => $customSubject ?? '[Xác nhận thanh toán] Đơn hàng ' . $matchedOrder->order_code . ' đã hoàn tất',
                    'template_key' => 'payment_success',
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'sent_at' => now(),
                ]);
            }
        }

        // Increment customer's total spending
        if ($customer) {
            $customer->increment('total_spent', $transferAmount);
        }

        Log::info('SePay Webhook: Order successfully paid', ['order_code' => $matchedOrder->order_code, 'amount' => $transferAmount]);

        return response()->json([
            'success' => true,
            'message' => 'Order ' . $matchedOrder->order_code . ' marked as paid.'
        ], 200);
    }
}

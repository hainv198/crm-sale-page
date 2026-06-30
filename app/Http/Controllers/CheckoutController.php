<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Customer;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\CheckoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Show the checkout registration form for the landing page.
     */
    public function showCheckout($landing_slug)
    {
        $landingPage = LandingPage::where('slug', $landing_slug)
            ->where('status', 'published')
            ->first();

        if (!$landingPage) {
            // Check if it's a course slug directly
            $course = Course::where('slug', $landing_slug)
                ->where('status', 'active')
                ->first();
            
            if ($course) {
                $landingPage = new LandingPage();
                $landingPage->slug = $course->slug;
                $landingPage->title = $course->name;
                $landingPage->course_id = $course->id;
                $landingPage->status = 'published';
                $landingPage->product_type = $course->product_type ?? 'course';
                $landingPage->checkout_type = 'course_checkout';
                $landingPage->settings = [];
                $landingPage->setRelation('course', $course);
            } else {
                abort(404, 'Landing Page hoặc Khóa học không tồn tại hoặc chưa xuất bản.');
            }
        }

        $course = $landingPage->course;
        if (!$course) {
            abort(404, 'Landing Page này chưa liên kết với khóa học/sản phẩm nào hoặc khóa học đã bị xóa.');
        }
        $course->load(['options' => function($q) {
            $q->where('status', 'active');
        }]);

        // Log checkout session (CTA Click)
        $sessionCode = Str::random(32);
        if ($landingPage->id) {
            CheckoutSession::create([
                'session_code' => $sessionCode,
                'landing_page_id' => $landingPage->id,
                'course_id' => $course->id,
                'status' => 'active',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'utm_source' => request()->query('utm_source'),
                'utm_medium' => request()->query('utm_medium'),
                'utm_campaign' => request()->query('utm_campaign'),
                'affiliate_ref' => request()->query('ref'),
            ]);
            session(['checkout_session_code' => $sessionCode]);
        }

        $customer = session()->has('customer_id') ? Customer::find(session('customer_id')) : null;

        return view('public.checkout', compact('landingPage', 'course', 'customer'));
    }

    /**
     * Handle the registration form submission and create order.
     */
    public function submitCheckout(Request $request, $landing_slug)
    {
        $landingPage = LandingPage::where('slug', $landing_slug)
            ->where('status', 'published')
            ->first();

        if (!$landingPage) {
            // Check if it's a course slug directly
            $course = Course::where('slug', $landing_slug)
                ->where('status', 'active')
                ->first();
            
            if ($course) {
                $landingPage = new LandingPage();
                $landingPage->slug = $course->slug;
                $landingPage->title = $course->name;
                $landingPage->course_id = $course->id;
                $landingPage->status = 'published';
                $landingPage->product_type = $course->product_type ?? 'course';
                $landingPage->checkout_type = 'course_checkout';
                $landingPage->settings = [];
                $landingPage->setRelation('course', $course);
            } else {
                abort(404, 'Landing Page hoặc Khóa học không tồn tại.');
            }
        }

        $course = $landingPage->course;
        if (!$course) {
            abort(404, 'Khóa học liên kết với Landing Page này đã bị xóa hoặc không hoạt động.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'note' => 'nullable|string',
            'course_option_id' => 'nullable|integer',
            // UTM tracking fields hidden in checkout form
            'utm_source' => 'nullable|string|max:100',
            'utm_medium' => 'nullable|string|max:100',
            'utm_campaign' => 'nullable|string|max:100',
            'ref' => 'nullable|string|max:100',
        ]);

        // Find or create customer (prioritize phone)
        $customer = Customer::where('phone', $validated['phone'])->first();
        if (!$customer && !empty($validated['email'])) {
            $customer = Customer::where('email', $validated['email'])->first();
        }

        if ($customer) {
            // Update existing customer info
            $customer->update([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $customer->email,
                'note' => $validated['note'] ?? $customer->note,
            ]);
        } else {
            // Create new customer
            $customer = Customer::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'source' => $validated['utm_source'] ?? $landingPage->slug,
                'first_landing_page_id' => $landingPage->id,
                'status' => 'active',
            ]);
        }

        // Determine price based on selected option
        $courseOption = null;
        if (!empty($validated['course_option_id'])) {
            $courseOption = $course->options()->where('status', 'active')->find($validated['course_option_id']);
        }

        // If course has options but none matches/was selected, default to the first active option
        if (!$courseOption && $course->options()->where('status', 'active')->exists()) {
            $courseOption = $course->options()->where('status', 'active')->first();
        }

        if ($courseOption) {
            $amount = $courseOption->price;
            $discountAmount = 0;
            $finalAmount = $courseOption->sale_price ?: $courseOption->price;

            if ($courseOption->sale_price && $courseOption->sale_price > 0) {
                $discountAmount = $courseOption->price - $courseOption->sale_price;
            }
        } else {
            $amount = $course->price;
            $discountAmount = 0;
            $finalAmount = $course->sale_price ?: $course->price;

            if ($course->sale_price && $course->sale_price > 0) {
                $discountAmount = $course->price - $course->sale_price;
            }
        }

        // Generate a unique order code (e.g. TUDXOABOP-0987654321-A8D12)
        $coursePrefix = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $course->code));
        if (empty($coursePrefix)) {
            $coursePrefix = 'DH';
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);

        do {
            $orderCode = $coursePrefix . '-' . $cleanPhone . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_code', $orderCode)->exists());

        $isFree = ($finalAmount == 0);

        // Create Order
        $order = Order::create([
            'order_code' => $orderCode,
            'customer_id' => $customer->id,
            'course_id' => $course->id,
            'course_option_id' => $courseOption ? $courseOption->id : null,
            'landing_page_id' => $landingPage->id,
            'offer_id' => $courseOption ? $courseOption->name : $landingPage->offer_id,
            'product_type' => $landingPage->product_type ?? 'course',
            'checkout_type' => $landingPage->checkout_type ?? 'course_checkout',
            'amount' => $amount,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'status' => $isFree ? 'paid' : 'pending',
            'payment_status' => $isFree ? 'paid' : 'pending',
            'payment_method' => $isFree ? 'free' : 'bank_transfer',
            'payment_content' => $orderCode, // Memo match content for transfers
            'paid_at' => $isFree ? now() : null,
            'source' => $validated['utm_source'] ?? null,
            'utm_source' => $validated['utm_source'] ?? null,
            'utm_medium' => $validated['utm_medium'] ?? null,
            'utm_campaign' => $validated['utm_campaign'] ?? null,
            'affiliate_id' => null, // Expandable
            'metadata' => [
                'customer_note' => $validated['note'] ?? '',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        // Find existing checkout session to complete it
        $sessionCode = session('checkout_session_code');
        $checkoutSession = null;
        if ($sessionCode) {
            $checkoutSession = CheckoutSession::where('session_code', $sessionCode)->first();
        }

        if ($checkoutSession) {
            $checkoutSession->update([
                'customer_id' => $customer->id,
                'order_id' => $order->id,
                'status' => 'completed',
                'utm_source' => $validated['utm_source'] ?? $checkoutSession->utm_source,
                'utm_medium' => $validated['utm_medium'] ?? $checkoutSession->utm_medium,
                'utm_campaign' => $validated['utm_campaign'] ?? $checkoutSession->utm_campaign,
                'affiliate_ref' => $validated['ref'] ?? $checkoutSession->affiliate_ref,
            ]);
        } elseif ($landingPage->id) {
            // Fallback: Save Completed Checkout Session
            CheckoutSession::create([
                'session_code' => Str::random(32),
                'landing_page_id' => $landingPage->id,
                'course_id' => $course->id,
                'customer_id' => $customer->id,
                'order_id' => $order->id,
                'product_type' => $order->product_type,
                'checkout_type' => $order->checkout_type,
                'status' => 'completed',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'utm_source' => $validated['utm_source'] ?? null,
                'utm_medium' => $validated['utm_medium'] ?? null,
                'utm_campaign' => $validated['utm_campaign'] ?? null,
                'affiliate_ref' => $validated['ref'] ?? null,
            ]);
        }

        // Send email notification
        if ($customer->email) {
            try {
                if ($isFree) {
                    $customSubject = $landingPage->settings['custom_payment_success_subject'] ?? null;
                    $customBody = $landingPage->settings['custom_payment_success_body'] ?? null;
                    $templateKey = 'payment_success';
                    $tags = ['payment_success', "Landing-{$landingPage->id}", "Course-{$order->course_id}"];
                    $triggerType = 'payment_success';
                    $defaultSubject = '[Thanh toán thành công] Đơn hàng ' . $order->order_code . ' đã hoàn tất';
                } else {
                    $customSubject = $landingPage->settings['custom_registration_subject'] ?? null;
                    $customBody = $landingPage->settings['custom_registration_body'] ?? null;
                    $templateKey = 'registration';
                    $tags = ['registration', "Landing-{$landingPage->id}", "Course-{$order->course_id}"];
                    $triggerType = 'registration';
                    $defaultSubject = '[Đăng ký thành công] Hướng dẫn thanh toán đơn hàng ' . $order->order_code;
                }

                if (!empty($customSubject) && !empty($customBody)) {
                    \App\Jobs\SendCampaignEmailJob::dispatch(
                        $customer->email,
                        $customer->name,
                        $customSubject,
                        $customBody,
                        $tags,
                        $customer->id,
                        $order->id,
                        null,
                        $templateKey
                    );
                } else {
                    $trigger = \App\Models\CourseEmailTrigger::where('course_id', $order->course_id)
                        ->where('trigger_type', $triggerType)
                        ->where('is_active', true)
                        ->first();

                    if ($trigger) {
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $trigger->email_subject,
                            $trigger->email_body_html,
                            [$triggerType, "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            $templateKey
                        );
                    } else {
                        $htmlContent = (new \App\Mail\OrderNotificationMail($order, $templateKey))->render();
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $defaultSubject,
                            $htmlContent,
                            [$triggerType, "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            $templateKey
                        );
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to dispatch {$templateKey} email job: " . $e->getMessage());
                \App\Models\EmailLog::create([
                    'customer_id' => $customer->id,
                    'order_id' => $order->id,
                    'email' => $customer->email,
                    'subject' => $customSubject ?? $defaultSubject,
                    'template_key' => $templateKey,
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'sent_at' => now(),
                ]);
            }
        }

        if ($isFree) {
            return redirect()->route('thank-you', ['order_code' => $orderCode]);
        }

        return redirect()->route('checkout.payment', ['order_code' => $orderCode]);
    }

    /**
     * Show the bank transfer instructions and QR code.
     */
    public function showOrderPayment($order_code)
    {
        $order = Order::with(['customer', 'course'])->where('order_code', $order_code)->first();

        if (!$order) {
            abort(404, 'Đơn hàng không tồn tại.');
        }

        // If order is already paid, redirect straight to thank you
        if ($order->status === 'paid' || $order->status === 'success') {
            return redirect()->route('thank-you', ['order_code' => $order->order_code]);
        }

        $bankId = config('services.payment.bank_id', 'MB');
        $bankAccount = config('services.payment.bank_account', '');
        $bankAccountName = config('services.payment.bank_account_name', '');

        // VietQR Code Generator URL format
        $qrTemplate = 'compact2';
        $amount = (int) $order->final_amount;
        $memo = $order->payment_content;
        
        $vietQrUrl = "https://img.vietqr.io/image/{$bankId}-{$bankAccount}-{$qrTemplate}.png?amount={$amount}&addInfo=" . urlencode($memo) . "&accountName=" . urlencode($bankAccountName);

        return view('public.checkout_payment', compact('order', 'vietQrUrl', 'bankId', 'bankAccount', 'bankAccountName'));
    }

    /**
     * AJAX endpoint to check order status.
     */
    public function checkOrderStatus($order_code)
    {
        $order = Order::where('order_code', $order_code)->first();

        if (!$order) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'status' => ($order->status === 'paid' || $order->status === 'success') ? 'paid' : 'pending'
        ]);
    }
}

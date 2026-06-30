<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Course;
use App\Models\PaymentTransaction;
use App\Models\EmailLog;
use App\Mail\OrderNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('orders')) {
                    abort(403, 'Bạn không có quyền quản lý Đơn hàng.');
                }
                return $next($request);
            }),
        ];
    }
    /**
     * Display a listing of the orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'course', 'landingPage'])->orderBy('created_at', 'desc');

        // Filters
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($custQuery) use ($search) {
                      $custQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->input('course_id'));
        }

        $orders = $query->paginate(15)->withQueryString();
        
        // Courses for filter
        $courses = Course::orderBy('name', 'asc')->get();
        
        // Active courses with options for the popup modal
        $activeCourses = Course::where('status', 'active')->with(['options' => function($q) {
            $q->where('status', 'active');
        }])->get();

        // Prefilled customer (if redirected with parameter)
        $prefilledCustomer = null;
        if ($request->filled('customer_id')) {
            $prefilledCustomer = \App\Models\Customer::find($request->input('customer_id'));
        } elseif ($request->filled('phone')) {
            $cleanPhone = preg_replace('/[^0-9+]/', '', $request->input('phone'));
            if (str_starts_with($cleanPhone, '84') && strlen($cleanPhone) > 9) {
                $cleanPhone = '0' . substr($cleanPhone, 2);
            }
            $prefilledCustomer = \App\Models\Customer::where('phone', $cleanPhone)->first();
        }

        return view('admin.orders.index', compact('orders', 'courses', 'activeCourses', 'prefilledCustomer'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create(Request $request)
    {
        return redirect()->route('admin.orders.index', $request->query());
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Customer Info
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            
            // Order Info
            'course_id' => 'required|exists:courses,id',
            'course_option_id' => 'nullable|exists:course_options,id',
            'amount' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'final_amount' => 'required|numeric|min:0',
            
            // Status & Payment
            'status' => 'required|string|in:pending,paid,success,failed,cancelled',
            'payment_status' => 'required|string|in:pending,partial,paid',
            'payment_method' => 'required|string',
            'payment_content' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        // 1. Find or create customer based on standardized phone
        $cleanPhone = preg_replace('/[^0-9+]/', '', $validated['customer_phone']);
        if (str_starts_with($cleanPhone, '84') && strlen($cleanPhone) > 9) {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        }

        $customer = \App\Models\Customer::where('phone', $cleanPhone)->first();
        if ($customer) {
            $customer->update([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'] ?? $customer->email,
            ]);
        } else {
            $customer = \App\Models\Customer::create([
                'name' => $validated['customer_name'],
                'phone' => $cleanPhone,
                'email' => $validated['customer_email'] ?? null,
                'source' => 'direct_sale', // Nguồn mua trực tiếp
                'status' => 'active',
            ]);
        }

        // 2. Fetch Course
        $course = Course::findOrFail($validated['course_id']);

        // 3. Generate Unique Order Code
        $coursePrefix = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $course->code));
        if (empty($coursePrefix)) {
            $coursePrefix = 'DH';
        }
        $phoneDigits = preg_replace('/[^0-9]/', '', $cleanPhone);

        do {
            $orderCode = $coursePrefix . '-' . $phoneDigits . '-' . strtoupper(\Illuminate\Support\Str::random(5));
        } while (Order::where('order_code', $orderCode)->exists());

        // 4. Create Order
        $courseOptionId = $validated['course_option_id'] ?? null;
        $offerId = null;
        if ($courseOptionId) {
            $opt = \App\Models\CourseOption::find($courseOptionId);
            if ($opt) {
                $offerId = $opt->name;
            }
        }

        $orderData = [
            'order_code' => $orderCode,
            'customer_id' => $customer->id,
            'course_id' => $course->id,
            'course_option_id' => $courseOptionId,
            'offer_id' => $offerId,
            'product_type' => 'course',
            'checkout_type' => 'manual',
            'amount' => $validated['amount'],
            'discount_amount' => $validated['discount_amount'],
            'final_amount' => $validated['final_amount'],
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'],
            'payment_content' => $validated['payment_content'] ?: $orderCode,
            'transaction_id' => $validated['transaction_id'],
            'source' => 'direct_sale',
            'metadata' => [
                'admin_notes' => $validated['note'] ?? '',
                'created_by_id' => auth()->id(),
                'created_by_name' => auth()->user()->name,
            ],
        ];

        $isPaid = in_array($validated['status'], ['paid', 'success']);
        if ($isPaid) {
            $orderData['paid_at'] = now();
        }

        $order = Order::create($orderData);

        // 5. If paid, update spending and log transaction
        if ($isPaid) {
            $customer->increment('total_spent', $validated['final_amount']);

            $transactionId = $validated['transaction_id'];
            if (empty($transactionId)) {
                $transactionId = 'MAN-' . strtoupper(\Illuminate\Support\Str::random(8));
                $order->update(['transaction_id' => $transactionId]);
            }

            PaymentTransaction::create([
                'order_id' => $order->id,
                'gateway' => 'manual',
                'transaction_code' => $transactionId,
                'amount' => $validated['final_amount'],
                'content' => 'Tạo trực tiếp: ' . ($validated['payment_content'] ?: $orderCode),
                'status' => 'success',
                'received_at' => now(),
            ]);

            // Try sending confirmation email
            if ($customer->email) {
                try {
                    $trigger = \App\Models\CourseEmailTrigger::where('course_id', $order->course_id)
                        ->where('trigger_type', 'payment_success')
                        ->where('is_active', true)
                        ->first();

                    if ($trigger) {
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $trigger->email_subject,
                            $trigger->email_body_html,
                            ['payment_success', "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            'payment_success'
                        );
                    } else {
                        $subject = '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất';
                        $htmlContent = (new OrderNotificationMail($order, 'payment_success'))->render();
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $subject,
                            $htmlContent,
                            ['payment_success', "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            'payment_success'
                        );
                    }
                } catch (\Exception $e) {
                    Log::error('Manual create: Failed to dispatch success email job: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được tạo thủ công thành công.');
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order)
    {
        $order->load(['customer', 'course', 'landingPage', 'transactions']);
        
        // Load email logs related to this order
        $emailLogs = EmailLog::where('order_id', $order->id)->orderBy('created_at', 'desc')->get();

        return view('admin.orders.show', compact('order', 'emailLogs'));
    }

    /**
     * Show the form for editing the order.
     */
    public function edit(Order $order)
    {
        $courses = Course::where('status', 'active')->get();
        $order->course?->load('options');
        return view('admin.orders.edit', compact('order', 'courses'));
    }

    /**
     * Update the order in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'course_option_id' => 'nullable|exists:course_options,id',
            'amount' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'final_amount' => 'required|numeric|min:0',
            'status' => 'required|string|in:pending,paid,success,failed,cancelled,refunded,expired',
            'payment_status' => 'required|string|in:pending,partial,paid',
            'payment_method' => 'required|string',
            'payment_content' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        // If status changed from pending to paid/success and wasn't paid before, update paid_at
        $wasPaid = in_array($order->status, ['paid', 'success']);
        $isNowPaid = in_array($validated['status'], ['paid', 'success']);

        if (!$wasPaid && $isNowPaid) {
            $order->paid_at = now();
            
            // Also increment customer's total spent
            $customer = $order->customer;
            if ($customer) {
                $customer->increment('total_spent', $validated['final_amount']);
            }

            // Record admin who approved
            $metadata = $order->metadata ?: [];
            if (auth()->check()) {
                $metadata['approved_by_id'] = auth()->id();
                $metadata['approved_by_name'] = auth()->user()->name;
                $metadata['approved_at'] = now()->toDateTimeString();
            }
            $order->metadata = $metadata;

            // Create manual transaction log if not exists
            if (empty($validated['transaction_id'])) {
                $validated['transaction_id'] = 'MAN-' . strtoupper(\Illuminate\Support\Str::random(8));
            }

            PaymentTransaction::create([
                'order_id' => $order->id,
                'gateway' => 'manual',
                'transaction_code' => $validated['transaction_id'],
                'amount' => $validated['final_amount'],
                'content' => 'Duyệt thủ công: ' . $validated['payment_content'],
                'status' => 'success',
                'received_at' => now(),
            ]);

            // Try sending payment confirmation email
            if ($customer && $customer->email) {
                try {
                    $order->loadMissing('landingPage');
                    $landingPage = $order->landingPage;

                    $customSubject = $landingPage ? ($landingPage->settings['custom_payment_success_subject'] ?? null) : null;
                    $customBody = $landingPage ? ($landingPage->settings['custom_payment_success_body'] ?? null) : null;

                    if (!empty($customSubject) && !empty($customBody)) {
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $customSubject,
                            $customBody,
                            ['payment_success', "Landing-{$landingPage->id}", "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            'payment_success'
                        );
                    } else {
                        $trigger = \App\Models\CourseEmailTrigger::where('course_id', $order->course_id)
                            ->where('trigger_type', 'payment_success')
                            ->where('is_active', true)
                            ->first();

                        if ($trigger) {
                            \App\Jobs\SendCampaignEmailJob::dispatch(
                                $customer->email,
                                $customer->name,
                                $trigger->email_subject,
                                $trigger->email_body_html,
                                ['payment_success', "Course-{$order->course_id}"],
                                $customer->id,
                                $order->id,
                                null,
                                'payment_success'
                            );
                        } else {
                            $subject = '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất';
                            $htmlContent = (new OrderNotificationMail($order, 'payment_success'))->render();
                            \App\Jobs\SendCampaignEmailJob::dispatch(
                                $customer->email,
                                $customer->name,
                                $subject,
                                $htmlContent,
                                ['payment_success', "Course-{$order->course_id}"],
                                $customer->id,
                                $order->id,
                                null,
                                'payment_success'
                            );
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Manual update: Failed to dispatch success email job: ' . $e->getMessage());
                    EmailLog::create([
                        'customer_id' => $customer->id,
                        'order_id' => $order->id,
                        'email' => $customer->email,
                        'subject' => $customSubject ?? '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất',
                        'template_key' => 'payment_success',
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                        'sent_at' => now(),
                    ]);
                }
            }
        }

        // Store custom notes in metadata
        $metadata = $order->metadata ?: [];
        $metadata['admin_notes'] = $validated['note'] ?? '';
        $order->metadata = $metadata;

        // Set course option relationship and offer_id
        $courseOptionId = $validated['course_option_id'] ?? null;
        if ($courseOptionId) {
            $opt = \App\Models\CourseOption::find($courseOptionId);
            if ($opt) {
                $order->offer_id = $opt->name;
            }
        }
        $order->course_option_id = $courseOptionId;

        unset($validated['note']);
        unset($validated['course_option_id']);

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Đơn hàng đã được cập nhật thành công.');
    }

    /**
     * Manually approve order payment (Mark as Paid).
     */
    public function approvePayment(Order $order)
    {
        if (in_array($order->status, ['paid', 'success'])) {
            return back()->with('success', 'Đơn hàng này đã được thanh toán từ trước.');
        }

        $transactionId = 'MAN-' . strtoupper(\Illuminate\Support\Str::random(8));

        // Record admin who approved
        $metadata = $order->metadata ?: [];
        if (auth()->check()) {
            $metadata['approved_by_id'] = auth()->id();
            $metadata['approved_by_name'] = auth()->user()->name;
            $metadata['approved_at'] = now()->toDateTimeString();
        }

        // Update order status
        $order->update([
            'status' => 'paid',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'transaction_id' => $transactionId,
            'metadata' => $metadata,
        ]);

        // Create transaction log
        PaymentTransaction::create([
            'order_id' => $order->id,
            'gateway' => 'manual',
            'transaction_code' => $transactionId,
            'amount' => $order->final_amount,
            'content' => 'Duyệt thanh toán thủ công đơn ' . $order->order_code,
            'status' => 'success',
            'received_at' => now(),
        ]);

        // Increment customer total spending
        $customer = $order->customer;
        if ($customer) {
            $customer->increment('total_spent', $order->final_amount);

            // Send confirmation email
            if ($customer->email) {
                try {
                    $order->loadMissing('landingPage');
                    $landingPage = $order->landingPage;

                    $customSubject = $landingPage ? ($landingPage->settings['custom_payment_success_subject'] ?? null) : null;
                    $customBody = $landingPage ? ($landingPage->settings['custom_payment_success_body'] ?? null) : null;

                    if (!empty($customSubject) && !empty($customBody)) {
                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $customSubject,
                            $customBody,
                            ['payment_success', "Landing-{$landingPage->id}", "Course-{$order->course_id}"],
                            $customer->id,
                            $order->id,
                            null,
                            'payment_success'
                        );
                    } else {
                        $trigger = \App\Models\CourseEmailTrigger::where('course_id', $order->course_id)
                            ->where('trigger_type', 'payment_success')
                            ->where('is_active', true)
                            ->first();

                        if ($trigger) {
                            \App\Jobs\SendCampaignEmailJob::dispatch(
                                $customer->email,
                                $customer->name,
                                $trigger->email_subject,
                                $trigger->email_body_html,
                                ['payment_success', "Course-{$order->course_id}"],
                                $customer->id,
                                $order->id,
                                null,
                                'payment_success'
                            );
                        } else {
                            $subject = '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất';
                            $htmlContent = (new OrderNotificationMail($order, 'payment_success'))->render();
                            \App\Jobs\SendCampaignEmailJob::dispatch(
                                $customer->email,
                                $customer->name,
                                $subject,
                                $htmlContent,
                                ['payment_success', "Course-{$order->course_id}"],
                                $customer->id,
                                $order->id,
                                null,
                                'payment_success'
                            );
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Manual approval: Failed to dispatch success email job: ' . $e->getMessage());
                    EmailLog::create([
                        'customer_id' => $customer->id,
                        'order_id' => $order->id,
                        'email' => $customer->email,
                        'subject' => $customSubject ?? '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất',
                        'template_key' => 'payment_success',
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                        'sent_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Xác nhận thanh toán đơn hàng thành công. Email phản hồi đã được gửi.');
    }

    /**
     * Remove the order from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Xóa đơn hàng thành công.');
    }

    /**
     * Bulk delete orders.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một đơn hàng để xóa.');
        }

        $deletedCount = 0;
        $orders = Order::whereIn('id', $ids)->get();

        foreach ($orders as $order) {
            $order->delete();
            $deletedCount++;
        }

        return redirect()->route('admin.orders.index')->with('success', "Đã xóa thành công {$deletedCount} đơn hàng.");
    }

    /**
     * Bulk approve order payments.
     */
    public function bulkApprove(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một đơn hàng để duyệt.');
        }

        $approvedCount = 0;
        $alreadyPaidCount = 0;
        $orders = Order::whereIn('id', $ids)->get();

        foreach ($orders as $order) {
            if (in_array($order->status, ['paid', 'success'])) {
                $alreadyPaidCount++;
                continue;
            }

            $transactionId = 'MAN-' . strtoupper(\Illuminate\Support\Str::random(8));

            // Record admin who approved
            $metadata = $order->metadata ?: [];
            if (auth()->check()) {
                $metadata['approved_by_id'] = auth()->id();
                $metadata['approved_by_name'] = auth()->user()->name;
                $metadata['approved_at'] = now()->toDateTimeString();
            }

            // Update order status
            $order->update([
                'status' => 'paid',
                'payment_status' => 'paid',
                'paid_at' => now(),
                'transaction_id' => $transactionId,
                'metadata' => $metadata,
            ]);

            // Create transaction log
            PaymentTransaction::create([
                'order_id' => $order->id,
                'gateway' => 'manual',
                'transaction_code' => $transactionId,
                'amount' => $order->final_amount,
                'content' => 'Duyệt thanh toán thủ công hàng loạt đơn ' . $order->order_code,
                'status' => 'success',
                'received_at' => now(),
            ]);

            // Increment customer total spending & send mail
            $customer = $order->customer;
            if ($customer) {
                $customer->increment('total_spent', $order->final_amount);

                if ($customer->email) {
                    try {
                        $order->loadMissing('landingPage');
                        $landingPage = $order->landingPage;

                        $customSubject = $landingPage ? ($landingPage->settings['custom_payment_success_subject'] ?? null) : null;
                        $customBody = $landingPage ? ($landingPage->settings['custom_payment_success_body'] ?? null) : null;

                        if (!empty($customSubject) && !empty($customBody)) {
                            \App\Jobs\SendCampaignEmailJob::dispatch(
                                $customer->email,
                                $customer->name,
                                $customSubject,
                                $customBody,
                                ['payment_success', "Landing-{$landingPage->id}", "Course-{$order->course_id}"],
                                $customer->id,
                                $order->id,
                                null,
                                'payment_success'
                            );
                        } else {
                            $trigger = \App\Models\CourseEmailTrigger::where('course_id', $order->course_id)
                                ->where('trigger_type', 'payment_success')
                                ->where('is_active', true)
                                ->first();

                            if ($trigger) {
                                \App\Jobs\SendCampaignEmailJob::dispatch(
                                    $customer->email,
                                    $customer->name,
                                    $trigger->email_subject,
                                    $trigger->email_body_html,
                                    ['payment_success', "Course-{$order->course_id}"],
                                    $customer->id,
                                    $order->id,
                                    null,
                                    'payment_success'
                                );
                            } else {
                                $subject = '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất';
                                $htmlContent = (new OrderNotificationMail($order, 'payment_success'))->render();
                                \App\Jobs\SendCampaignEmailJob::dispatch(
                                    $customer->email,
                                    $customer->name,
                                    $subject,
                                    $htmlContent,
                                    ['payment_success', "Course-{$order->course_id}"],
                                    $customer->id,
                                    $order->id,
                                    null,
                                    'payment_success'
                                );
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Bulk manual approval: Failed to dispatch success email job: ' . $e->getMessage());
                        EmailLog::create([
                            'customer_id' => $customer->id,
                            'order_id' => $order->id,
                            'email' => $customer->email,
                            'subject' => $customSubject ?? '[Xác nhận thanh toán] Đơn hàng ' . $order->order_code . ' đã hoàn tất',
                            'template_key' => 'payment_success',
                            'status' => 'failed',
                            'error_message' => $e->getMessage(),
                            'sent_at' => now(),
                        ]);
                    }
                }
            }

            $approvedCount++;
        }

        $message = "Đã duyệt thanh toán thành công {$approvedCount} đơn hàng.";
        if ($alreadyPaidCount > 0) {
            $message .= " Bỏ qua {$alreadyPaidCount} đơn hàng đã thanh toán trước đó.";
        }

        return redirect()->route('admin.orders.index')->with('success', $message);
    }
}

<?php

use App\Models\Course;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\Customer;
use App\Models\PaymentTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('full checkout, payment and webhook integration flow', function () {
    // 1. Create a course and a landing page
    $course = Course::create([
        'name' => 'Reset Course K02',
        'code' => 'RESETK02',
        'slug' => 'reset-course-k02',
        'product_type' => 'course',
        'description' => 'Reset course desc',
        'price' => 2999000,
        'sale_price' => 1999000,
        'status' => 'active',
        'zalo_group_url' => 'https://zalo.me/g/resetk02',
        'support_phone' => '0909123456',
        'thank_you_title' => 'Chúc mừng bạn đã đăng ký thành công!',
        'thank_you_success_message' => 'Lịch học sẽ được gửi qua email.',
    ]);

    $landingPage = LandingPage::create([
        'course_id' => $course->id,
        'title' => 'Reset Course K02 Landing Page',
        'slug' => 'reset-k02-landing',
        'status' => 'published',
        'render_type' => 'custom_code',
        'html_content' => '<h1>Thiên Ứng Đạo</h1>',
    ]);

    // 2. Visit checkout page
    $response = $this->get('/checkout/reset-k02-landing');
    $response->assertStatus(200);
    $response->assertSee('Reset Course K02');
    $response->assertSee('1.999.000'); // final sale price

    // 3. Submit checkout form
    $formData = [
        'name' => 'Test Customer',
        'phone' => '0987654321',
        'email' => 'test@example.com',
        'note' => 'Some test note',
        'utm_source' => 'facebook',
    ];

    $response = $this->post('/checkout/reset-k02-landing/submit', $formData);
    
    // Check that customer was created/updated
    $customer = Customer::where('phone', '0987654321')->first();
    expect($customer)->not->toBeNull();
    expect($customer->name)->toBe('Test Customer');

    // Check that order was created
    $order = Order::where('customer_id', $customer->id)->first();
    expect($order)->not->toBeNull();
    expect($order->status)->toBe('pending');
    expect((int) $order->final_amount)->toBe(1999000);
    expect($order->payment_content)->not->toBeNull();
    
    // Check redirection to payment page
    $response->assertRedirect(route('checkout.payment', ['order_code' => $order->order_code]));

    // 4. Visit payment page
    $response = $this->get(route('checkout.payment', ['order_code' => $order->order_code]));
    $response->assertStatus(200);
    $response->assertSee($order->order_code);
    $response->assertSee('Ngân hàng TMCP Quân Đội');

    // 5. Test AJAX status check (currently pending)
    $response = $this->get(route('checkout.status', ['order_code' => $order->order_code]));
    $response->assertStatus(200);
    $response->assertJson(['status' => 'pending']);

    // 6. Test Webhook SePay payment notification
    $sepayPayload = [
        'id' => 999999,
        'gateway' => 'MBBank',
        'transactionDate' => now()->format('Y-m-d H:i:s'),
        'accountNumber' => '190211111111',
        'code' => 'TX123456789',
        'content' => 'Chuyen khoan cho don hang ' . $order->order_code,
        'transferType' => 'in',
        'transferAmount' => 1999000,
        'outstandingBalance' => 10000000,
        'referenceCode' => 'REF123456789',
        'bankName' => 'MBBank',
    ];

    // Configure SePay API key in config temporarily for testing
    config(['services.payment.sepay_api_key' => 'sepay_test_key']);

    // Call webhook with invalid key - expect 401
    $response = $this->withHeaders(['Authorization' => 'Apikey invalid_key'])
        ->postJson('/api/webhooks/sepay', $sepayPayload);
    $response->assertStatus(401);

    // Call webhook with valid key
    $response = $this->withHeaders(['Authorization' => 'Apikey sepay_test_key'])
        ->postJson('/api/webhooks/sepay', $sepayPayload);
    $response->assertStatus(200);
    $response->assertJson(['success' => true]);

    // Verify order is now paid
    $order->refresh();
    expect($order->status)->toBe('paid');
    expect($order->payment_status)->toBe('paid');
    expect($order->paid_at)->not->toBeNull();
    expect($order->transaction_id)->toBe('TX123456789');

    // Verify customer spent is updated
    $customer->refresh();
    expect((int) $customer->total_spent)->toBe(1999000);

    // Verify transaction log exists
    $transaction = PaymentTransaction::where('transaction_code', 'TX123456789')->first();
    expect($transaction)->not->toBeNull();
    expect($transaction->status)->toBe('success');
    expect($transaction->order_id)->toBe($order->id);

    // 7. Check AJAX status check again (should be paid)
    $response = $this->get(route('checkout.status', ['order_code' => $order->order_code]));
    $response->assertStatus(200);
    $response->assertJson(['status' => 'paid']);

    // 8. Visit thank you page
    $response = $this->get(route('thank-you', ['order_code' => $order->order_code]));
    $response->assertStatus(200);
    $response->assertSee('Chúc mừng bạn đã đăng ký thành công!');
    $response->assertSee('Tham gia Nhóm Zalo Học Tập');
});

test('free order 0 VND redirects immediately to thank you and sets paid status', function () {
    // 1. Create a free course and a landing page
    $course = Course::create([
        'name' => 'Free Workshop',
        'code' => 'FREEWORK',
        'slug' => 'free-workshop',
        'product_type' => 'course',
        'description' => 'Free description',
        'price' => 0,
        'sale_price' => 0,
        'status' => 'active',
        'zalo_group_url' => 'https://zalo.me/g/freework',
    ]);

    $landingPage = LandingPage::create([
        'course_id' => $course->id,
        'title' => 'Free Landing Page',
        'slug' => 'free-landing',
        'status' => 'published',
        'render_type' => 'custom_code',
        'html_content' => '<h1>Free Workshop</h1>',
    ]);

    // 2. Submit checkout form
    $formData = [
        'name' => 'Free Customer',
        'phone' => '0999999999',
        'email' => 'free@example.com',
    ];

    $response = $this->post('/checkout/free-landing/submit', $formData);

    // Verify customer is created
    $customer = Customer::where('phone', '0999999999')->first();
    expect($customer)->not->toBeNull();

    // Verify order is created and immediately set to 'paid' status
    $order = Order::where('customer_id', $customer->id)->first();
    expect($order)->not->toBeNull();
    expect($order->status)->toBe('paid');
    expect($order->payment_status)->toBe('paid');
    expect($order->payment_method)->toBe('free');

    // Check redirection to thank you page directly
    $response->assertRedirect(route('thank-you', ['order_code' => $order->order_code]));
});

test('unmatched transaction webhook logs transaction as unmatched and sets order_id to null', function () {
    $sepayPayload = [
        'id' => 888888,
        'gateway' => 'MBBank',
        'transactionDate' => now()->format('Y-m-d H:i:s'),
        'accountNumber' => '190211111111',
        'code' => 'TX888888888',
        'content' => 'UNMATCHED CONTENT',
        'transferType' => 'in',
        'transferAmount' => 50000,
        'outstandingBalance' => 10000000,
        'referenceCode' => 'REF888888888',
        'bankName' => 'MBBank',
    ];

    config(['services.payment.sepay_api_key' => 'sepay_test_key']);

    $response = $this->withHeaders(['Authorization' => 'Apikey sepay_test_key'])
        ->postJson('/api/webhooks/sepay', $sepayPayload);
    
    $response->assertStatus(200);
    $response->assertJson(['success' => false, 'message' => 'Order not found for content: UNMATCHED CONTENT']);

    // Verify transaction log exists with null order_id and unmatched status
    $transaction = PaymentTransaction::where('transaction_code', 'TX888888888')->first();
    expect($transaction)->not->toBeNull();
    expect($transaction->status)->toBe('unmatched');
    expect($transaction->order_id)->toBeNull();
});


<?php

use App\Models\Course;
use App\Models\LandingPage;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\EmailLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $admin = \App\Models\User::create([
        'name' => 'Super Admin',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'role' => 'super_admin',
    ]);
    $this->actingAs($admin);
});

test('admin can access dashboard with live statistics', function () {
    // Setup initial data
    $course = Course::create([
        'name' => 'Test Course',
        'code' => 'TCRSE',
        'slug' => 'test-course',
        'price' => 1000000,
        'sale_price' => 800000,
        'status' => 'active',
    ]);

    $customer1 = Customer::create([
        'name' => 'Jane Doe',
        'phone' => '0911111111',
        'email' => 'jane@example.com',
    ]);

    $order1 = Order::create([
        'order_code' => 'TCRSE-ABCDE',
        'customer_id' => $customer1->id,
        'course_id' => $course->id,
        'amount' => 1000000,
        'discount_amount' => 200000,
        'final_amount' => 800000,
        'status' => 'paid',
        'payment_status' => 'paid',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'TCRSE-ABCDE',
        'paid_at' => now(),
    ]);

    $customer1->increment('total_spent', 800000);

    // Call Dashboard route
    $response = $this->get(route('admin.dashboard'));
    $response->assertStatus(200);
    $response->assertSee('Jane Doe');
    $response->assertSee('800.000đ'); // total revenue formatted
});

test('admin can access customer lists and details', function () {
    $course = Course::create([
        'name' => 'Index Course Alpha',
        'code' => 'ICALPHA',
        'slug' => 'index-course-alpha',
        'price' => 100000,
        'status' => 'active',
    ]);

    $module = \App\Models\CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Index Module',
        'sort_order' => 1,
    ]);

    $lesson = \App\Models\CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Index Lesson',
        'sort_order' => 1,
    ]);

    $customer = Customer::create([
        'name' => 'Alice Smith',
        'phone' => '0922222222',
        'email' => 'alice@example.com',
        'status' => 'vip',
    ]);

    // Enroll
    \App\Models\Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'course_code' => $course->code,
        'status' => 'active',
    ]);

    // Complete lesson (100% progress)
    \App\Models\LessonProgress::create([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'completed_at' => now(),
    ]);

    $response = $this->get(route('admin.customers.index'));
    $response->assertStatus(200);
    $response->assertSee('Alice Smith');
    $response->assertSee('0922222222');
    $response->assertSee('Tiến độ học tập');
    $response->assertSee('Index Course Alpha');
    $response->assertSee('100%');

    $response = $this->get(route('admin.customers.show', $customer));
    $response->assertStatus(200);
    $response->assertSee('Alice Smith');
    $response->assertSee('VIP');
});

test('admin can export customers filtered by course and source', function () {
    $course1 = Course::create([
        'name' => 'Course Alpha',
        'code' => 'ALPHA',
        'slug' => 'course-alpha',
        'price' => 100000,
        'status' => 'active',
    ]);

    $course2 = Course::create([
        'name' => 'Course Beta',
        'code' => 'BETA',
        'slug' => 'course-beta',
        'price' => 200000,
        'status' => 'active',
    ]);

    $customer1 = Customer::create([
        'name' => 'Export Alpha Customer',
        'phone' => '0999999991',
        'source' => 'facebook',
    ]);

    $customer2 = Customer::create([
        'name' => 'Export Beta Customer',
        'phone' => '0999999992',
        'source' => 'google',
    ]);

    // Create order to link customer1 to course1
    Order::create([
        'order_code' => 'ALPHA-123',
        'customer_id' => $customer1->id,
        'course_id' => $course1->id,
        'amount' => 100000,
        'final_amount' => 100000,
        'status' => 'paid',
        'payment_status' => 'paid',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'ALPHA-123',
    ]);

    // Create order to link customer2 to course2
    Order::create([
        'order_code' => 'BETA-123',
        'customer_id' => $customer2->id,
        'course_id' => $course2->id,
        'amount' => 200000,
        'final_amount' => 200000,
        'status' => 'paid',
        'payment_status' => 'paid',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'BETA-123',
    ]);

    // 1. Export all customers
    $response = $this->get(route('admin.customers.export'));
    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    $content = $response->streamedContent();
    expect($content)->toContain('Export Alpha Customer');
    expect($content)->toContain('Export Beta Customer');

    // 2. Export filtered by course1
    $response = $this->get(route('admin.customers.export', ['course_id' => $course1->id]));
    $response->assertStatus(200);
    $content = $response->streamedContent();
    expect($content)->toContain('Export Alpha Customer');
    expect($content)->not->toContain('Export Beta Customer');

    // 3. Export filtered by source 'google'
    $response = $this->get(route('admin.customers.export', ['source' => 'google']));
    $response->assertStatus(200);
    $content = $response->streamedContent();
    expect($content)->not->toContain('Export Alpha Customer');
    expect($content)->toContain('Export Beta Customer');
});


test('admin can access orders and approve payment manually', function () {
    $course = Course::create([
        'name' => 'Test Course 2',
        'code' => 'TC2',
        'slug' => 'test-course-2',
        'price' => 500000,
        'status' => 'active',
        'thank_you_success_message' => 'Thanks for paying.',
    ]);

    $customer = Customer::create([
        'name' => 'Bob Brown',
        'phone' => '0933333333',
        'email' => 'bob@example.com',
    ]);

    $order = Order::create([
        'order_code' => 'TC2-XYZ12',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 500000,
        'final_amount' => 500000,
        'status' => 'pending',
        'payment_status' => 'pending',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'TC2-XYZ12',
    ]);

    // Go to order details
    $response = $this->get(route('admin.orders.show', $order));
    $response->assertStatus(200);
    $response->assertSee('TC2-XYZ12');
    $response->assertSee('Chờ thanh toán');

    // Approve payment manually
    $response = $this->post(route('admin.orders.approve', $order));
    $response->assertRedirect(route('admin.orders.show', $order));

    // Verify DB states
    $order->refresh();
    expect($order->status)->toBe('paid');
    expect($order->payment_status)->toBe('paid');
    expect($order->paid_at)->not->toBeNull();
    expect($order->metadata)->toHaveKey('approved_by_id');
    expect($order->metadata['approved_by_name'])->toBe('Super Admin');

    $customer->refresh();
    expect((int)$customer->total_spent)->toBe(500000);

    // Verify transaction created
    $tx = PaymentTransaction::where('order_id', $order->id)->first();
    expect($tx)->not->toBeNull();
    expect($tx->gateway)->toBe('manual');
    expect($tx->amount)->toEqual(500000);

    // Verify email log created for payment success
    $emailLog = EmailLog::where('order_id', $order->id)
        ->where('template_key', 'payment_success')
        ->first();
    expect($emailLog)->not->toBeNull();
    expect($emailLog->status)->toBe('sent');
});

test('admin can access business performance reports', function () {
    $course = Course::create([
        'name' => 'Report Course',
        'code' => 'RC1',
        'slug' => 'report-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Report Customer',
        'phone' => '0944444444',
    ]);

    Order::create([
        'order_code' => 'RC1-11111',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 100000,
        'final_amount' => 100000,
        'status' => 'paid',
        'payment_status' => 'paid',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'RC1-11111',
    ]);

    $response = $this->get(route('admin.reports.index'));
    $response->assertStatus(200);
    $response->assertSee('Report Course');
    $response->assertSee('100.000đ'); // course revenue
});

test('admin can access customer import page', function () {
    $response = $this->get(route('admin.customers.import.show'));
    $response->assertStatus(200);
    $response->assertSee('Nhập danh sách khách hàng cũ');
    $response->assertSee('Tải lên file CSV / TXT');
    $response->assertSee('Dán trực tiếp từ bảng Excel');
});

test('admin can import customers via csv file', function () {
    $csvContent = "Họ tên,Số điện thoại,Email,Nguồn,Ghi chú\n" .
                  "Nguyen Van A,0912345678,nva@example.com,excel,test note\n" .
                  "Tran Thi B,84987654321,ttb@example.com,,second note";
                  
    $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('customers.csv', $csvContent);
    
    $response = $this->post(route('admin.customers.import.handle'), [
        'import_type' => 'csv',
        'csv_file' => $file,
    ]);
    
    $response->assertRedirect(route('admin.customers.index'));
    $response->assertSessionHas('success', 'Đã nhập thành công 2 khách hàng vào hệ thống.');
    
    $this->assertDatabaseHas('customers', [
        'name' => 'Nguyen Van A',
        'phone' => '0912345678',
        'email' => 'nva@example.com',
        'source' => 'excel',
        'note' => '[Import] test note',
    ]);
    
    $this->assertDatabaseHas('customers', [
        'name' => 'Tran Thi B',
        'phone' => '0987654321', // normalizes 84...
        'email' => 'ttb@example.com',
        'source' => 'excel_import',
        'note' => '[Import] second note',
    ]);
});

test('admin can import customers via pasted tsv text', function () {
    $tsvContent = "Họ tên\tSố điện thoại\tEmail\tNguồn\tGhi chú\n" .
                  "Nguyen Van A\t0912345678\tnva@example.com\texcel\ttest note\n" .
                  "Tran Thi B\t84987654321\tttb@example.com\t\tsecond note";
                  
    $response = $this->post(route('admin.customers.import.handle'), [
        'import_type' => 'paste',
        'pasted_data' => $tsvContent,
    ]);
    
    $response->assertRedirect(route('admin.customers.index'));
    $response->assertSessionHas('success', 'Đã nhập thành công 2 khách hàng vào hệ thống.');
    
    $this->assertDatabaseHas('customers', [
        'name' => 'Nguyen Van A',
        'phone' => '0912345678',
        'email' => 'nva@example.com',
        'source' => 'excel',
        'note' => '[Import] test note',
    ]);
    
    $this->assertDatabaseHas('customers', [
        'name' => 'Tran Thi B',
        'phone' => '0987654321', // normalizes 84...
        'email' => 'ttb@example.com',
        'source' => 'excel_import',
        'note' => '[Import] second note',
    ]);
});

test('admin can view landing pages index and create form', function () {
    $response = $this->get(route('admin.landing-pages.index'));
    $response->assertStatus(200);

    $response = $this->get(route('admin.landing-pages.create'));
    $response->assertStatus(200);
});

test('admin can create a landing page with customization settings', function () {
    $course = Course::create([
        'name' => 'Test Course LP',
        'code' => 'TCRSELP',
        'slug' => 'test-course-lp',
        'price' => 1000000,
        'status' => 'active',
    ]);

    $formData = [
        'title' => 'My New Landing Page',
        'slug' => 'my-new-landing-page',
        'course_id' => $course->id,
        'status' => 'published',
        'render_type' => 'custom_code',
        'offer_id' => 'LP-PROMO',
        'cta_label' => 'Register Now',
        'cta_action_type' => 'checkout',
        'product_type' => 'course',
        'checkout_type' => 'course_checkout',
        'is_course_checkout' => 1,
        'seo_title' => 'My SEO Title',
        'seo_description' => 'My SEO Desc',
        'settings' => [
            'custom_registration_subject' => 'Reg Subject LP',
            'custom_registration_body' => '<p>Reg Body LP</p>',
            'custom_payment_success_subject' => 'Success Subject LP',
            'custom_payment_success_body' => '<p>Success Body LP</p>',
        ]
    ];

    $response = $this->post(route('admin.landing-pages.store'), $formData);
    $response->assertRedirect(route('admin.landing-pages.index'));

    $lp = LandingPage::where('slug', 'my-new-landing-page')->first();
    expect($lp)->not->toBeNull();
    expect($lp->title)->toBe('My New Landing Page');
    expect($lp->settings)->toBeArray();
    expect($lp->settings['custom_registration_subject'])->toBe('Reg Subject LP');
    expect($lp->settings['custom_payment_success_subject'])->toBe('Success Subject LP');
});

test('admin can update a landing page settings', function () {
    $lp = LandingPage::create([
        'title' => 'Old LP',
        'slug' => 'old-lp',
        'status' => 'draft',
        'render_type' => 'custom_code',
        'cta_action_type' => 'checkout',
        'product_type' => 'course',
        'checkout_type' => 'course_checkout',
        'is_course_checkout' => 1,
    ]);

    $updateData = [
        'title' => 'Updated LP',
        'slug' => 'updated-lp',
        'status' => 'published',
        'render_type' => 'custom_code',
        'cta_action_type' => 'checkout',
        'product_type' => 'course',
        'checkout_type' => 'course_checkout',
        'is_course_checkout' => 1,
        'settings' => [
            'custom_registration_subject' => 'New Reg Subject',
            'custom_registration_body' => 'New Reg Body',
        ]
    ];

    $response = $this->put(route('admin.landing-pages.update', $lp), $updateData);
    $response->assertRedirect(route('admin.landing-pages.index'));

    $lp->refresh();
    expect($lp->title)->toBe('Updated LP');
    expect($lp->slug)->toBe('updated-lp');
    expect($lp->settings['custom_registration_subject'])->toBe('New Reg Subject');
    expect($lp->settings['custom_registration_body'])->toBe('New Reg Body');
});

test('admin can search customers by name or phone', function () {
    Customer::create([
        'name' => 'John Doe Searchable',
        'phone' => '0988888888',
        'email' => 'johndoeseach@example.com',
    ]);

    $response = $this->get(route('admin.customers.search', ['q' => 'John']));
    $response->assertStatus(200);
    $response->assertJsonFragment(['name' => 'John Doe Searchable']);

    $response = $this->get(route('admin.customers.search', ['phone' => '09888']));
    $response->assertStatus(200);
    $response->assertJsonFragment(['phone' => '0988888888']);
});

test('admin can store manual order and set source to direct_sale', function () {
    $course = Course::create([
        'name' => 'Manual Sale Course',
        'code' => 'MSC',
        'slug' => 'manual-sale-course',
        'price' => 250000,
        'status' => 'active',
    ]);

    $postData = [
        'customer_name' => 'Jane Manual Test',
        'customer_phone' => '0966666666',
        'customer_email' => 'janemanual@example.com',
        'course_id' => $course->id,
        'amount' => 250000,
        'discount_amount' => 0,
        'final_amount' => 250000,
        'status' => 'paid',
        'payment_status' => 'paid',
        'payment_method' => 'direct_sale',
        'payment_content' => 'Manual direct purchase test',
        'transaction_id' => 'MSC-12345',
        'note' => 'Direct walk-in customer',
    ];

    $response = $this->post(route('admin.orders.store'), $postData);
    $response->assertRedirect(route('admin.orders.index'));

    $this->assertDatabaseHas('customers', [
        'name' => 'Jane Manual Test',
        'phone' => '0966666666',
        'source' => 'direct_sale',
    ]);

    $order = Order::where('order_code', 'like', 'MSC-%')->first();
    expect($order)->not->toBeNull();
    expect($order->source)->toBe('direct_sale');
    expect($order->checkout_type)->toBe('manual');
    expect($order->final_amount)->toEqual(250000);
});

test('admin can access enrollments index and create views', function () {
    $course = Course::create([
        'name' => 'Enrollment Test Course',
        'code' => 'ETC1',
        'slug' => 'enrollment-test-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Enrolled Student',
        'phone' => '0912345600',
    ]);

    \App\Models\Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'course_code' => $course->code,
        'status' => 'active',
    ]);

    $response = $this->get(route('admin.enrollments.index'));
    $response->assertStatus(200);
    $response->assertSee('Enrolled Student');
    $response->assertSee('Enrollment Test Course');

    $response = $this->get(route('admin.enrollments.create'));
    $response->assertStatus(200);
    $response->assertSee('Cấp quyền học tập mới');
});

test('admin can search customer via enrollments search-customer endpoint', function () {
    Customer::create([
        'name' => 'Searchable Student',
        'phone' => '0987654321',
        'email' => 'searchable@example.com',
    ]);

    $response = $this->get(route('admin.enrollments.search-customer', ['q' => 'Searchable']));
    $response->assertStatus(200);
    $response->assertJsonFragment([
        'name' => 'Searchable Student',
        'phone' => '0987654321',
    ]);
});

test('admin can create enrollment for an existing customer via customer_ids', function () {
    $course = Course::create([
        'name' => 'Enrollment Target Course',
        'code' => 'ETC2',
        'slug' => 'enrollment-target-course',
        'price' => 200005,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Old Student',
        'phone' => '0900000001',
    ]);

    $postData = [
        'import_mode' => 'single',
        'duration' => 'unlimited',
        'customer_ids' => [$customer->id],
        'course_id' => $course->id,
        'access_starts_at' => now()->format('Y-m-d H:i:s'),
        'status' => 'active',
    ];

    $response = $this->post(route('admin.enrollments.store'), $postData);
    $response->assertRedirect(route('admin.enrollments.index'));

    $this->assertDatabaseHas('enrollments', [
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'course_code' => $course->code,
        'status' => 'active',
    ]);
});

test('admin can enroll a new customer creating them on the fly inline', function () {
    $course = Course::create([
        'name' => 'Fly Course',
        'code' => 'FC1',
        'slug' => 'fly-course',
        'price' => 150000,
        'status' => 'active',
    ]);

    $postData = [
        'import_mode' => 'single',
        'duration' => 'unlimited',
        'new_customers' => json_encode([[
            'name' => 'New Student On Fly',
            'phone' => '84900000002',
            'email' => 'new_student_on_fly@example.com',
        ]]),
        'course_id' => $course->id,
        'access_starts_at' => now()->format('Y-m-d H:i:s'),
        'status' => 'active',
    ];

    $response = $this->post(route('admin.enrollments.store'), $postData);
    $response->assertRedirect(route('admin.enrollments.index'));

    $this->assertDatabaseHas('customers', [
        'name' => 'New Student On Fly',
        'phone' => '0900000002',
        'email' => 'new_student_on_fly@example.com',
        'source' => 'manual_enrollment',
    ]);

    $customer = Customer::where('phone', '0900000002')->first();

    $this->assertDatabaseHas('enrollments', [
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);
});

test('admin can revoke or delete student enrollment', function () {
    $course = Course::create([
        'name' => 'Revocable Course',
        'code' => 'RC2',
        'slug' => 'revocable-course',
        'price' => 220000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Temporary Student',
        'phone' => '0900000003',
    ]);

    $enrollment = \App\Models\Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'course_code' => $course->code,
        'status' => 'active',
    ]);

    $response = $this->delete(route('admin.enrollments.destroy', $enrollment));
    $response->assertRedirect(route('admin.enrollments.index'));

    $this->assertDatabaseMissing('enrollments', [
        'id' => $enrollment->id,
    ]);
});

test('admin can enroll multiple students at once via pasted tsv text', function () {
    $course = Course::create([
        'name' => 'Bulk Test Course',
        'code' => 'BTC',
        'slug' => 'bulk-test-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $tsvContent = "Họ tên\tSố điện thoại\tEmail\n" .
                  "Nguyen Van A\t0987654321\tnva@example.com\n" .
                  "Tran Thi B\t0977654321\tttb@example.com";

    $postData = [
        'import_mode' => 'bulk',
        'pasted_data' => $tsvContent,
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'duration' => '3_months',
        'status' => 'active',
    ];

    $response = $this->post(route('admin.enrollments.store'), $postData);
    $response->assertRedirect(route('admin.enrollments.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('customers', [
        'name' => 'Nguyen Van A',
        'phone' => '0987654321',
        'email' => 'nva@example.com',
    ]);

    $this->assertDatabaseHas('customers', [
        'name' => 'Tran Thi B',
        'phone' => '0977654321',
        'email' => 'ttb@example.com',
    ]);

    $customerA = Customer::where('phone', '0987654321')->first();
    $customerB = Customer::where('phone', '0977654321')->first();

    $this->assertDatabaseHas('enrollments', [
        'customer_id' => $customerA->id,
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'access_ends_at' => '2026-09-15 12:00:00',
        'status' => 'active',
    ]);

    $this->assertDatabaseHas('enrollments', [
        'customer_id' => $customerB->id,
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'access_ends_at' => '2026-09-15 12:00:00',
        'status' => 'active',
    ]);
});

test('admin can enroll a single student with 1 month duration', function () {
    $course = Course::create([
        'name' => 'Single Duration Course',
        'code' => 'SDC',
        'slug' => 'single-duration-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $postData = [
        'import_mode' => 'single',
        'new_customers' => json_encode([[
            'name' => 'Single Month User',
            'phone' => '0912345678',
            'email' => 'single@example.com',
        ]]),
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'duration' => '1_month',
        'status' => 'active',
    ];

    $response = $this->post(route('admin.enrollments.store'), $postData);
    $response->assertRedirect(route('admin.enrollments.index'));

    $customer = Customer::where('phone', '0912345678')->first();
    expect($customer)->not->toBeNull();

    $this->assertDatabaseHas('enrollments', [
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'access_ends_at' => '2026-07-15 12:00:00',
        'status' => 'active',
    ]);
});

test('admin can enroll student and trigger welcome email with sso link', function () {
    $course = Course::create([
        'name' => 'Mail Welcome Course',
        'code' => 'MWC',
        'slug' => 'mail-welcome-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    \Illuminate\Support\Facades\Queue::fake();

    $postData = [
        'import_mode' => 'single',
        'new_customers' => json_encode([[
            'name' => 'Email Student',
            'phone' => '0988887777',
            'email' => 'welcome_student@example.com',
        ]]),
        'course_id' => $course->id,
        'access_starts_at' => '2026-06-15 12:00:00',
        'duration' => 'unlimited',
        'status' => 'active',
        'send_welcome_email' => '1',
    ];

    $response = $this->post(route('admin.enrollments.store'), $postData);
    $response->assertRedirect(route('admin.enrollments.index'));

    \Illuminate\Support\Facades\Queue::assertPushed(\App\Jobs\SendCampaignEmailJob::class, function ($job) {
        return $job->toEmail === 'welcome_student@example.com' && $job->templateKey === 'welcome';
    });
});

test('admin can list homework submissions with filters', function () {
    $course = Course::create([
        'name' => 'LMS Course',
        'code' => 'LMS101',
        'slug' => 'lms-course',
        'price' => 100000,
        'status' => 'active',
    ]);
    
    $module = \App\Models\CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
    ]);

    $lesson = \App\Models\CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Lesson 1',
    ]);

    $customer = Customer::create([
        'name' => 'Student A',
        'phone' => '0912121212',
    ]);

    $submission = \App\Models\HomeworkSubmission::create([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'solution_text' => 'My first submission',
        'status' => 'pending',
    ]);

    $response = $this->get(route('admin.homework.index'));
    $response->assertStatus(200);
    $response->assertSee('Student A');
    $response->assertSee('Lesson 1');

    $response = $this->get(route('admin.homework.index', ['status' => 'approved']));
    $response->assertStatus(200);
    $response->assertDontSee('Student A'); // because status is pending

    $response = $this->get(route('admin.homework.show', $submission));
    $response->assertStatus(200);
    $response->assertSee('My first submission');
});

test('admin can grade homework submission with approved or rejected and feedback', function () {
    $course = Course::create([
        'name' => 'LMS Course 2',
        'code' => 'LMS102',
        'slug' => 'lms-course-2',
        'price' => 100000,
        'status' => 'active',
    ]);
    
    $module = \App\Models\CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
    ]);

    $lesson = \App\Models\CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Lesson 1',
    ]);

    $customer = Customer::create([
        'name' => 'Student B',
        'phone' => '0913131313',
    ]);

    $submission = \App\Models\HomeworkSubmission::create([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'solution_text' => 'My solution text',
        'status' => 'pending',
    ]);

    // Grade to Approved
    $response = $this->post(route('admin.homework.grade', $submission), [
        'status' => 'approved',
        'feedback' => 'Excellent work!',
    ]);
    
    $response->assertRedirect(route('admin.homework.show', $submission));
    
    $submission->refresh();
    expect($submission->status)->toBe('approved');
    expect($submission->feedback)->toBe('Excellent work!');
    expect($submission->graded_by)->not->toBeNull();
    expect($submission->graded_at)->not->toBeNull();

    // Grade to Rejected
    $response = $this->post(route('admin.homework.grade', $submission), [
        'status' => 'rejected',
        'feedback' => 'Please redo it.',
    ]);
    
    $submission->refresh();
    expect($submission->status)->toBe('rejected');
    expect($submission->feedback)->toBe('Please redo it.');
});

test('admin can create and update lesson with attachment via builder API', function () {
    $course = Course::create([
        'name' => 'Course Builder Test',
        'code' => 'CBT1',
        'slug' => 'course-builder-test',
        'price' => 100000,
        'status' => 'active',
    ]);
    
    $module = \App\Models\CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module Alpha',
    ]);

    \Illuminate\Support\Facades\Storage::fake('public');

    // 1. Create lesson with attachment file
    $file = \Illuminate\Http\UploadedFile::fake()->create('slides.pdf', 500); // 500 KB

    $response = $this->post(route('admin.courses.lessons.store', $module->id), [
        'title' => 'Lesson with pdf',
        'video_url' => 'https://youtube.com/watch?v=abc',
        'content' => 'Theory notes',
        'homework_requirement' => 'Submit essay',
        'attachment' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();
    expect($data['success'])->toBeTrue();
    
    $lessonId = $data['lesson']['id'];
    $lesson = \App\Models\CourseLesson::find($lessonId);
    expect($lesson->attachment_path)->not->toBeNull();
    \Illuminate\Support\Facades\Storage::disk('public')->assertExists($lesson->attachment_path);

    // 2. Update lesson details and upload new attachment file
    $newFile = \Illuminate\Http\UploadedFile::fake()->create('handout.zip', 1000); // 1 MB
    $oldAttachmentPath = $lesson->attachment_path;

    $response = $this->put(route('admin.courses.lessons.update', $lesson->id), [
        'title' => 'Updated lesson title',
        'video_url' => 'https://youtube.com/watch?v=xyz',
        'content' => 'Updated notes',
        'homework_requirement' => 'Submit code zip',
        'attachment' => $newFile,
    ]);

    $response->assertStatus(200);
    
    $lesson->refresh();
    expect($lesson->title)->toBe('Updated lesson title');
    expect($lesson->video_url)->toBe('https://youtube.com/watch?v=xyz');
    expect($lesson->attachment_path)->not->toBeNull();
    expect($lesson->attachment_path)->not->toBe($oldAttachmentPath);

    // Check old attachment deleted, new exists
    \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($oldAttachmentPath);
    \Illuminate\Support\Facades\Storage::disk('public')->assertExists($lesson->attachment_path);
});

test('admin can view customer details with integrated LMS info', function () {
    $course = Course::create([
        'name' => 'LMS Integration Course',
        'code' => 'LMSINT',
        'slug' => 'lms-integration-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $module = \App\Models\CourseModule::create([
        'course_id' => $course->id,
        'title' => 'LMS Module',
        'sort_order' => 1,
    ]);

    $lesson = \App\Models\CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'LMS Lesson',
        'sort_order' => 1,
        'homework_requirement' => 'Please submit homework',
    ]);

    $customer = Customer::create([
        'name' => 'LMS Student Details User',
        'phone' => '0919191919',
        'email' => 'lmsdetails@example.com',
    ]);

    // Create active enrollment
    $enrollment = \App\Models\Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'course_code' => $course->code,
        'status' => 'active',
    ]);

    // Complete the lesson to achieve 100% progress
    \App\Models\LessonProgress::create([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'completed_at' => now(),
    ]);

    // Create homework submission
    $submission = \App\Models\HomeworkSubmission::create([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'solution_text' => 'Integrations work!',
        'status' => 'pending',
    ]);

    // Create certificate
    $certificate = \App\Models\Certificate::create([
        'id' => 'RST-CERT-TEST123456',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'issued_at' => now(),
    ]);

    $response = $this->get(route('admin.customers.show', $customer));
    $response->assertStatus(200);

    // Assert LMS section is visible and details are shown
    $response->assertSee('Tiến độ học tập');
    $response->assertSee('LMS Integration Course');
    $response->assertSee('100%'); // Progress percentage

    $response->assertSee('Chứng chỉ tốt nghiệp');
    $response->assertSee('RST-CERT-TEST123456');

    $response->assertSee('Lịch sử bài tập');
    $response->assertSee('LMS Lesson');
    $response->assertSee('Chờ duyệt');
    $response->assertSee('Integrations work!');

    // Assert Detailed Learning Pathway section is visible
    $response->assertSee('Lộ trình và Tiến trình bài học chi tiết');
    $response->assertSee('Mô-đun 1: LMS Module');
    $response->assertSee('LMS Lesson');
    $response->assertSee('Ngày hoàn thành:');
    $response->assertSee('Bài tập:');
    $response->assertSee('Chờ duyệt');
});

test('admin can bulk delete orders', function () {
    $course = Course::create([
        'name' => 'Bulk Delete Course',
        'code' => 'BDC',
        'slug' => 'bulk-delete-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Alice Doe',
        'phone' => '0933333333',
    ]);

    $order1 = Order::create([
        'order_code' => 'BDC-ORDER1',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 100000,
        'discount_amount' => 0,
        'final_amount' => 100000,
        'status' => 'pending',
    ]);

    $order2 = Order::create([
        'order_code' => 'BDC-ORDER2',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 100000,
        'discount_amount' => 0,
        'final_amount' => 100000,
        'status' => 'pending',
    ]);

    $response = $this->post(route('admin.orders.bulk-delete'), [
        'ids' => [$order1->id, $order2->id],
    ]);

    $response->assertRedirect(route('admin.orders.index'));
    $response->assertSessionHas('success', 'Đã xóa thành công 2 đơn hàng.');

    $this->assertDatabaseMissing('orders', ['id' => $order1->id]);
    $this->assertDatabaseMissing('orders', ['id' => $order2->id]);
});

test('admin can bulk approve order payments', function () {
    $course = Course::create([
        'name' => 'Bulk Approve Course',
        'code' => 'BAC',
        'slug' => 'bulk-approve-course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'Bob Doe',
        'phone' => '0944444444',
        'email' => 'bob@example.com',
    ]);

    $order1 = Order::create([
        'order_code' => 'BAC-ORDER1',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 100000,
        'discount_amount' => 0,
        'final_amount' => 100000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
    ]);

    $order2 = Order::create([
        'order_code' => 'BAC-ORDER2',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 100000,
        'discount_amount' => 0,
        'final_amount' => 100000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
    ]);

    $response = $this->post(route('admin.orders.bulk-approve'), [
        'ids' => [$order1->id, $order2->id],
    ]);

    $response->assertRedirect(route('admin.orders.index'));
    $response->assertSessionHas('success');

    $order1->refresh();
    $order2->refresh();

    expect($order1->status)->toBe('paid');
    expect($order2->status)->toBe('paid');
    expect($order1->payment_status)->toBe('paid');
    expect($order2->payment_status)->toBe('paid');
    expect($customer->fresh()->total_spent)->toBe(200000);
});

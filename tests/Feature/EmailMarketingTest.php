<?php

use App\Models\Course;
use App\Models\CourseEmailTrigger;
use App\Models\Customer;
use App\Models\EmailCampaign;
use App\Models\EmailLog;
use App\Models\LandingPage;
use App\Models\Order;
use App\Jobs\SendCampaignEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

test('course triggers CRUD and save configurations', function () {
    // 1. Create a course
    $course = Course::create([
        'name' => 'Web Design Bootcamp',
        'code' => 'WDB01',
        'slug' => 'web-design-bootcamp',
        'product_type' => 'course',
        'price' => 1000000,
        'status' => 'active',
    ]);

    // 2. Create triggers
    $registrationTrigger = CourseEmailTrigger::create([
        'course_id' => $course->id,
        'trigger_type' => 'registration',
        'email_subject' => 'Welcome to Web Design {ho_ten}',
        'email_body_html' => '<p>Hello {ho_ten}, your code is {ten_khoa_hoc}.</p>',
        'is_active' => true,
    ]);

    $paymentSuccessTrigger = CourseEmailTrigger::create([
        'course_id' => $course->id,
        'trigger_type' => 'payment_success',
        'email_subject' => 'Payment Confirmed for {ten_khoa_hoc}',
        'email_body_html' => '<p>Thank you, click here {link_nhom_zalo}</p>',
        'is_active' => true,
    ]);

    expect(CourseEmailTrigger::count())->toBe(2);
    expect($course->emailTriggers()->count())->toBe(2);
    expect($registrationTrigger->course->name)->toBe('Web Design Bootcamp');
});

test('submitting checkout form dispatches registration trigger job', function () {
    Queue::fake();

    // 1. Create course and landing page
    $course = Course::create([
        'name' => 'Web Design Bootcamp',
        'code' => 'WDB01',
        'slug' => 'web-design-bootcamp',
        'product_type' => 'course',
        'price' => 1000000,
        'status' => 'active',
        'thank_you_title' => 'Success',
    ]);

    $landingPage = LandingPage::create([
        'course_id' => $course->id,
        'title' => 'LP',
        'slug' => 'lp-slug',
        'status' => 'published',
        'render_type' => 'custom_code',
        'html_content' => 'Content',
    ]);

    // 2. Create dynamic trigger
    CourseEmailTrigger::create([
        'course_id' => $course->id,
        'trigger_type' => 'registration',
        'email_subject' => 'Custom registration email {ho_ten}',
        'email_body_html' => 'Hi {ho_ten}, amount is {so_tien_can_thanh_toan}',
        'is_active' => true,
    ]);

    // 3. Post checkout submit
    $response = $this->post('/checkout/lp-slug/submit', [
        'name' => 'John Doe',
        'phone' => '0911222333',
        'email' => 'john@example.com',
    ]);

    $order = Order::first();
    expect($order)->not->toBeNull();

    // 4. Assert SendCampaignEmailJob was pushed to queue with trigger details
    Queue::assertPushed(SendCampaignEmailJob::class, function ($job) use ($order) {
        return $job->toEmail === 'john@example.com'
            && $job->toName === 'John Doe'
            && $job->subject === 'Custom registration email {ho_ten}'
            && $job->templateKey === 'registration'
            && $job->orderId === $order->id;
    });
});

test('scheduled campaign cron command dispatches job for target segment', function () {
    Queue::fake();

    // 1. Create course and landing page
    $course = Course::create([
        'name' => 'Reset Course',
        'code' => 'RESET',
        'slug' => 'reset-course',
        'product_type' => 'course',
        'price' => 1000000,
        'status' => 'active',
    ]);

    $landingPage = LandingPage::create([
        'course_id' => $course->id,
        'title' => 'LP',
        'slug' => 'lp',
        'status' => 'published',
        'render_type' => 'custom_code',
        'html_content' => 'Content',
    ]);

    // 2. Create customer and order
    $customer = Customer::create([
        'name' => 'Alice Smith',
        'phone' => '0999999999',
        'email' => 'alice@example.com',
    ]);

    Order::create([
        'order_code' => 'ORD-123',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'landing_page_id' => $landingPage->id,
        'amount' => 1000000,
        'final_amount' => 1000000,
        'status' => 'pending',
        'payment_status' => 'pending',
    ]);

    // 3. Create due email campaign
    $campaign = EmailCampaign::create([
        'name' => 'June Newsletter',
        'subject' => 'Hello {ho_ten}',
        'body_html' => 'Newsletter content',
        'target_filters' => [
            'course_ids' => [(string)$course->id],
            'landing_page_ids' => [(string)$landingPage->id],
            'payment_status' => 'unpaid',
        ],
        'scheduled_at' => now()->subMinutes(5),
        'status' => 'scheduled',
    ]);

    // 4. Run scheduling command
    Artisan::call('email:send-scheduled-campaigns');

    $campaign->refresh();
    expect($campaign->status)->toBe('sent');
    expect($campaign->total_sent)->toBe(1);

    // 5. Assert job dispatched
    Queue::assertPushed(SendCampaignEmailJob::class, function ($job) use ($customer, $campaign) {
        return $job->toEmail === 'alice@example.com'
            && $job->toName === 'Alice Smith'
            && $job->subject === 'Hello {ho_ten}'
            && $job->campaignId === $campaign->id;
    });
});

test('brevo webhook updates email logs and aggregates campaign stats', function () {
    // 1. Create a campaign
    $campaign = EmailCampaign::create([
        'name' => 'Newsletter X',
        'subject' => 'Hello',
        'body_html' => '<p>Hi</p>',
        'status' => 'sent',
        'total_sent' => 2,
    ]);

    // 2. Create log records with Brevo message ID
    $log1 = EmailLog::create([
        'campaign_id' => $campaign->id,
        'message_id' => 'msg-id-111',
        'email' => 'client1@example.com',
        'subject' => 'Hello',
        'status' => 'sent',
    ]);

    $log2 = EmailLog::create([
        'campaign_id' => $campaign->id,
        'message_id' => 'msg-id-222',
        'email' => 'client2@example.com',
        'subject' => 'Hello',
        'status' => 'sent',
    ]);

    // 3. Call webhook for opened event on msg-id-111
    $response = $this->postJson('/api/webhooks/brevo', [
        'event' => 'opened',
        'email' => 'client1@example.com',
        'message-id' => 'msg-id-111',
        'ts_event' => time(),
    ]);

    $response->assertStatus(200);

    $log1->refresh();
    expect($log1->status)->toBe('opened');

    $campaign->refresh();
    expect($campaign->total_opened)->toBe(1);
    expect($campaign->total_delivered)->toBe(1); // opened implies delivered!

    // 4. Call webhook for click event on msg-id-111
    $response = $this->postJson('/api/webhooks/brevo', [
        'event' => 'click',
        'email' => 'client1@example.com',
        'message-id' => 'msg-id-111',
        'ts_event' => time(),
    ]);

    $response->assertStatus(200);

    $log1->refresh();
    expect($log1->status)->toBe('clicked');

    $campaign->refresh();
    expect($campaign->total_clicked)->toBe(1);
    expect($campaign->total_opened)->toBe(1);
});

test('admin can access general email stats dashboard', function () {
    $admin = \App\Models\User::create([
        'name' => 'Super Admin',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'role' => 'super_admin',
    ]);

    $response = $this->actingAs($admin)->get(route('admin.email-campaigns.stats'));
    $response->assertStatus(200);
    $response->assertSee('Thống kê chung chỉ số Email');
});

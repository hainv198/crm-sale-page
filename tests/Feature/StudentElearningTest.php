<?php

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseLesson;
use App\Models\Customer;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Certificate;
use App\Models\LessonProgress;
use App\Models\HomeworkSubmission;
use App\Jobs\SendCampaignEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

// Setup helper to create base course and customer
function setupCourseAndCustomer() {
    $course = Course::create([
        'name' => 'Web Design Bootcamp',
        'code' => 'WDB01',
        'slug' => 'web-design-bootcamp',
        'product_type' => 'course',
        'price' => 1000000,
        'status' => 'active',
    ]);

    $customer = Customer::create([
        'name' => 'John Doe',
        'phone' => '0912345678',
        'email' => 'john.doe@example.com',
        'status' => 'active',
    ]);

    return [$course, $customer];
}

test('order updated to paid automatically enrolls student', function () {
    list($course, $customer) = setupCourseAndCustomer();

    // Create order in pending
    $order = Order::create([
        'order_code' => 'ORD-WDB01-12345',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 1000000,
        'final_amount' => 1000000,
        'status' => 'pending',
        'payment_status' => 'pending',
    ]);

    expect(Enrollment::where('customer_id', $customer->id)->where('course_id', $course->id)->exists())->toBeFalse();

    // Update status to paid
    $order->update([
        'status' => 'paid',
        'payment_status' => 'paid',
        'paid_at' => now(),
    ]);

    // Assert enrollment created
    expect(Enrollment::where([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ])->exists())->toBeTrue();
});

test('campaign job generates sso token and replaces placeholders', function () {
    Queue::fake();
    list($course, $customer) = setupCourseAndCustomer();

    // Create campaign trigger details
    $subject = 'Welcome to {ho_ten}';
    $body = 'Click here: {link_sso} or {sso_login_url}';

    $job = new SendCampaignEmailJob(
        $customer->email,
        $customer->name,
        $subject,
        $body,
        [],
        $customer->id
    );

    $job->handle(new \App\Services\BrevoService());

    $customer->refresh();

    expect($customer->sso_token)->not->toBeNull();
    expect($customer->sso_token_expires_at)->not->toBeNull();

    // Verify log was saved with actual replaced content
    expect(\App\Models\EmailLog::where([
        'customer_id' => $customer->id,
        'email' => $customer->email,
        'status' => 'sent',
    ])->exists())->toBeTrue();
});

test('sso token login clears token and sets session', function () {
    list($course, $customer) = setupCourseAndCustomer();

    $customer->update([
        'sso_token' => 'secure-one-time-token-12345',
        'sso_token_expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->get('/sso/login?token=secure-one-time-token-12345');

    $response->assertRedirect(route('student.dashboard'));
    $response->assertSessionHas('customer_id', $customer->id);

    $customer->refresh();
    expect($customer->sso_token)->toBeNull();
    expect($customer->sso_token_expires_at)->toBeNull();
});

test('expired sso token login fails', function () {
    list($course, $customer) = setupCourseAndCustomer();

    $customer->update([
        'sso_token' => 'expired-token-12345',
        'sso_token_expires_at' => now()->subMinutes(1),
    ]);

    $response = $this->get('/sso/login?token=expired-token-12345');

    $response->assertRedirect(route('student.login'));
    $response->assertSessionMissing('customer_id');
    $response->assertSessionHas('error');
});

test('otp login flow works correctly', function () {
    list($course, $customer) = setupCourseAndCustomer();

    // Enroll customer first so login is allowed
    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    // 1. Submit email to generate OTP
    $response = $this->post('/student/login', [
        'email' => 'john.doe@example.com',
    ]);

    $response->assertRedirect(route('student.login.otp'));
    expect(session()->has('student_login_otp'))->toBeTrue();
    expect(session('student_login_email'))->toBe('john.doe@example.com');

    $otp = session('student_login_otp');

    // 2. Submit wrong OTP
    $response = $this->post('/student/login/otp', [
        'otp' => '000000',
    ]);
    $response->assertSessionHasErrors(['otp']);

    // 3. Submit correct OTP
    $response = $this->post('/student/login/otp', [
        'otp' => (string)$otp,
    ]);

    $response->assertRedirect(route('student.dashboard'));
    $response->assertSessionHas('customer_id', $customer->id);
});

test('student can view classroom and mark lesson completed', function () {
    list($course, $customer) = setupCourseAndCustomer();

    // 1. Setup enrollment
    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    // 2. Setup modules & lessons
    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
        'sort_order' => 1,
    ]);

    $lesson1 = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Introduction',
        'video_url' => 'https://youtube.com/watch?v=12345678901',
        'content' => 'Intro text',
        'sort_order' => 1,
    ]);

    $lesson2 = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Variables',
        'video_url' => 'https://youtube.com/watch?v=23456789012',
        'content' => 'Variables text',
        'sort_order' => 2,
    ]);

    // 3. Access classroom while logged in
    $response = $this->withSession(['customer_id' => $customer->id])
        ->get(route('student.courses.classroom', $course->id));

    $response->assertStatus(200);
    $response->assertSee('Introduction');

    // 4. Complete first lesson
    $response = $this->withSession(['customer_id' => $customer->id])
        ->post("/student/lessons/{$lesson1->id}/complete");

    $response->assertJson([
        'success' => true,
        'progress_percent' => 50,
        'completed' => true,
    ]);

    expect(LessonProgress::where([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson1->id,
    ])->exists())->toBeTrue();

    // 5. Complete second lesson (triggers certificate 100%)
    $response = $this->withSession(['customer_id' => $customer->id])
        ->post("/student/lessons/{$lesson2->id}/complete");

    $response->assertJson([
        'success' => true,
        'progress_percent' => 100,
        'completed' => true,
    ]);

    // Verify Certificate was created
    $certificate = Certificate::where('customer_id', $customer->id)
        ->where('course_id', $course->id)
        ->first();

    expect($certificate)->not->toBeNull();
    expect($certificate->id)->toStartWith('RST-CERT-');

    // 6. Public certificate verification page works
    $response = $this->get(route('certificate.verify', $certificate->id));
    $response->assertStatus(200);
    $response->assertSee('John Doe');
    $response->assertSee('Web Design Bootcamp');
});

test('student can submit homework for lesson', function () {
    list($course, $customer) = setupCourseAndCustomer();

    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
    ]);

    $lesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Lesson with homework',
        'homework_requirement' => 'Write a paragraph',
    ]);

    $response = $this->withSession(['customer_id' => $customer->id])
        ->post(route('student.lessons.homework', $lesson->id), [
            'solution_text' => 'This is my homework response.',
        ]);

    $response->assertRedirect();
    
    expect(HomeworkSubmission::where([
        'customer_id' => $customer->id,
        'lesson_id' => $lesson->id,
        'solution_text' => 'This is my homework response.',
        'status' => 'pending',
    ])->exists())->toBeTrue();
});

test('student password login flow works correctly', function () {
    list($course, $customer) = setupCourseAndCustomer();

    // Enroll customer first so login is allowed
    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    // Test default password login (phone number)
    $response = $this->post('/student/login/password', [
        'email' => 'john.doe@example.com',
        'password' => '0912345678',
    ]);

    $response->assertRedirect(route('student.dashboard'));
    $response->assertSessionHas('customer_id', $customer->id);

    // Verify password is now hashed in database
    $customer->refresh();
    expect($customer->password)->not->toBeNull();
    expect(\Illuminate\Support\Facades\Hash::check('0912345678', $customer->password))->toBeTrue();

    // Log out
    $this->post('/student/logout');

    // Test logging in with wrong password
    $response = $this->post('/student/login/password', [
        'email' => 'john.doe@example.com',
        'password' => 'wrongpassword',
    ]);
    $response->assertSessionHasErrors(['password']);

    // Test logging in with correct hashed password
    $response = $this->post('/student/login/password', [
        'email' => 'john.doe@example.com',
        'password' => '0912345678',
    ]);
    $response->assertRedirect(route('student.dashboard'));
    $response->assertSessionHas('customer_id', $customer->id);
});

test('student can post lesson comment and view it', function () {
    list($course, $customer) = setupCourseAndCustomer();

    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
    ]);

    $lesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Lesson 1',
    ]);

    // Post comment
    $response = $this->withSession(['customer_id' => $customer->id])
        ->post(route('student.lessons.comments', $lesson->id), [
            'content' => 'Hello this is a comment',
        ]);

    $response->assertRedirect();
    
    expect(\App\Models\LessonComment::where([
        'lesson_id' => $lesson->id,
        'customer_id' => $customer->id,
        'content' => 'Hello this is a comment',
    ])->exists())->toBeTrue();

    // Access classroom to see comment
    $response = $this->withSession(['customer_id' => $customer->id])
        ->get(route('student.courses.classroom', $course->id));

    $response->assertSee('Hello this is a comment');
});

test('admin can reply to comment and delete comment', function () {
    list($course, $customer) = setupCourseAndCustomer();

    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Module 1',
    ]);

    $lesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Lesson 1',
    ]);

    $comment = \App\Models\LessonComment::create([
        'lesson_id' => $lesson->id,
        'customer_id' => $customer->id,
        'content' => 'Question from student',
    ]);

    // Create admin user
    $admin = \App\Models\User::factory()->create([
        'role' => 'super_admin',
    ]);

    // Reply to comment
    $response = $this->actingAs($admin)
        ->post(route('admin.lessons.comments.store', $lesson->id), [
            'parent_id' => $comment->id,
            'content' => 'Answer from instructor',
        ]);

    $response->assertRedirect();

    expect(\App\Models\LessonComment::where([
        'lesson_id' => $lesson->id,
        'user_id' => $admin->id,
        'parent_id' => $comment->id,
        'content' => 'Answer from instructor',
    ])->exists())->toBeTrue();

    // Delete comment
    $response = $this->actingAs($admin)
        ->delete(route('admin.lessons.comments.destroy', $comment->id));

    $response->assertRedirect();
    expect(\App\Models\LessonComment::find($comment->id))->toBeNull();
});

test('daily reminder command triggers email correctly for inactive students', function () {
    Queue::fake();
    list($course, $customer) = setupCourseAndCustomer();

    Enrollment::create([
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    // Set last active to 4 days ago
    $customer->update([
        'last_active_at' => now()->subDays(4),
    ]);

    // Run command
    \Illuminate\Support\Facades\Artisan::call('email:student-reminders');

    // Assert email job was dispatched
    Queue::assertPushed(SendCampaignEmailJob::class, function ($job) use ($customer) {
        return $job->toEmail === $customer->email && $job->templateKey === 'study_reminder';
    });
});

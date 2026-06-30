<?php

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseLesson;
use App\Models\CourseOption;
use App\Models\CourseEmailTrigger;
use App\Models\LandingPage;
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

test('admin can duplicate a course with options, modules, lessons and triggers', function () {
    // 1. Create a base course
    $course = Course::create([
        'name' => 'Original Course',
        'code' => 'OC1',
        'slug' => 'original-course',
        'product_type' => 'course',
        'price' => 500000,
        'status' => 'active',
    ]);

    // 2. Create course option
    $option = CourseOption::create([
        'course_id' => $course->id,
        'name' => 'Pro Option',
        'price' => 1000000,
        'status' => 'active',
    ]);

    // 3. Create course email trigger
    $trigger = CourseEmailTrigger::create([
        'course_id' => $course->id,
        'trigger_type' => 'payment_success',
        'email_subject' => 'Congrats!',
        'email_body_html' => '<p>Congrats!</p>',
        'is_active' => true,
    ]);

    // 4. Create module and lesson
    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'First Module',
        'sort_order' => 1,
    ]);

    $lesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'First Lesson',
        'sort_order' => 1,
    ]);

    // 5. Post to duplicate endpoint
    $response = $this->post(route('admin.courses.duplicate', $course));
    $response->assertRedirect(route('admin.courses.index'));

    // 6. Verify duplicate course exists in database
    $duplicatedCourse = Course::where('slug', 'original-course-copy')->first();
    expect($duplicatedCourse)->not->toBeNull();
    expect($duplicatedCourse->name)->toBe('Bản sao của Original Course');
    expect($duplicatedCourse->code)->toBe('OC1-COPY');

    // 7. Verify options, triggers, modules, lessons were copied
    expect(CourseOption::where('course_id', $duplicatedCourse->id)->where('name', 'Pro Option')->exists())->toBeTrue();
    expect(CourseEmailTrigger::where('course_id', $duplicatedCourse->id)->where('trigger_type', 'payment_success')->exists())->toBeTrue();
    
    $dupModule = CourseModule::where('course_id', $duplicatedCourse->id)->where('title', 'First Module')->first();
    expect($dupModule)->not->toBeNull();
    expect(CourseLesson::where('module_id', $dupModule->id)->where('title', 'First Lesson')->exists())->toBeTrue();
});

test('admin can duplicate a landing page', function () {
    // 1. Create a base landing page
    $landingPage = LandingPage::create([
        'title' => 'Original LP',
        'slug' => 'original-lp',
        'status' => 'published',
        'render_type' => 'custom_code',
        'cta_action_type' => 'checkout',
        'product_type' => 'course',
        'checkout_type' => 'course_checkout',
        'is_course_checkout' => true,
    ]);

    // 2. Post to duplicate endpoint
    $response = $this->post(route('admin.landing-pages.duplicate', $landingPage));
    $response->assertRedirect(route('admin.landing-pages.index'));

    // 3. Verify duplicate landing page exists in database
    $duplicatedLP = LandingPage::where('slug', 'original-lp-copy')->first();
    expect($duplicatedLP)->not->toBeNull();
    expect($duplicatedLP->title)->toBe('Bản sao của Original LP');
    expect($duplicatedLP->status)->toBe('draft');
    expect($duplicatedLP->published_at)->toBeNull();
});

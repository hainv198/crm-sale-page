<?php

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseLesson;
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

test('admin can create a course with new builder fields', function () {
    $lp = LandingPage::create([
        'title' => 'Related Landing Page',
        'slug' => 'related-lp',
        'status' => 'published',
        'render_type' => 'custom_code',
        'cta_action_type' => 'checkout',
        'product_type' => 'course',
        'checkout_type' => 'course_checkout',
        'is_course_checkout' => 1,
    ]);

    $postData = [
        'name' => 'Coaching Course',
        'code' => 'CC1',
        'slug' => 'coaching-course',
        'product_type' => 'course',
        'description' => 'Detail description.',
        'short_description' => 'Short description.',
        'benefits' => 'Benefit 1, Benefit 2',
        'difficulty_level' => 'intermediate',
        'landing_page_id' => $lp->id,
        'external_landing_page_url' => 'https://external.com/lp',
        'zoom_url' => 'https://zoom.us/j/12345',
        'getresponse_sequence_id' => 'abc12',
        'webhook_mapping_keywords' => 'keyword1, keyword2',
        'affiliate_commission_type' => 'percent',
        'affiliate_commission_value' => 10,
        'intro_video_url' => 'https://youtube.com/watch?v=123',
        'pricing_model' => 'paid',
        'price' => 500000,
        'sale_price' => 400000,
        'status' => 'active',
        // Toggles
        'is_affiliate_enabled' => 1,
        'is_public' => 1,
        'allow_qa' => 1,
        'show_on_web' => 1,
        'is_scheduled' => 1,
    ];

    $response = $this->post(route('admin.courses.store'), $postData);
    
    $course = Course::where('code', 'CC1')->first();
    expect($course)->not->toBeNull();
    
    $response->assertRedirect(route('admin.courses.index'));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Coaching Course',
        'is_affiliate_enabled' => true,
        'is_public' => true,
        'allow_qa' => true,
        'show_on_web' => true,
        'is_scheduled' => true,
        'difficulty_level' => 'intermediate',
        'landing_page_id' => $lp->id,
        'external_landing_page_url' => 'https://external.com/lp',
        'zoom_url' => 'https://zoom.us/j/12345',
        'pricing_model' => 'paid',
    ]);
});

test('admin can update a course with builder fields', function () {
    $course = Course::create([
        'name' => 'Old Builder Name',
        'code' => 'OBC1',
        'slug' => 'old-builder-course',
        'product_type' => 'course',
        'price' => 100000,
        'difficulty_level' => 'beginner',
        'affiliate_commission_type' => 'fixed',
        'affiliate_commission_value' => 0,
        'pricing_model' => 'free',
        'status' => 'active',
    ]);

    $updateData = [
        'name' => 'New Builder Name',
        'code' => 'OBC1',
        'slug' => 'new-builder-course',
        'product_type' => 'course',
        'price' => 200000,
        'difficulty_level' => 'advanced',
        'affiliate_commission_type' => 'fixed',
        'affiliate_commission_value' => 50000,
        'pricing_model' => 'paid',
        'status' => 'active',
        'allow_qa' => 1,
    ];

    $response = $this->put(route('admin.courses.update', $course), $updateData);
    $response->assertRedirect(route('admin.courses.index'));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'New Builder Name',
        'price' => 200000,
        'difficulty_level' => 'advanced',
        'affiliate_commission_type' => 'fixed',
        'affiliate_commission_value' => 50000,
        'pricing_model' => 'paid',
        'allow_qa' => true,
    ]);
});

test('admin can manage curriculum (modules & lessons) via AJAX endpoints', function () {
    $course = Course::create([
        'name' => 'Curriculum Course',
        'code' => 'CURR1',
        'slug' => 'curriculum-course',
        'product_type' => 'course',
        'price' => 100000,
        'status' => 'active',
    ]);

    // 1. Create a module
    $response = $this->postJson(route('admin.courses.modules.store', $course), [
        'title' => 'Intro Module',
    ]);
    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'module' => ['id', 'title']]);
    
    $moduleId = $response->json('module.id');
    $this->assertDatabaseHas('course_modules', [
        'id' => $moduleId,
        'course_id' => $course->id,
        'title' => 'Intro Module',
    ]);

    // 2. Create a lesson in that module
    $module = CourseModule::find($moduleId);
    $response = $this->postJson(route('admin.courses.lessons.store', $module), [
        'title' => 'Lesson One',
        'video_url' => 'https://youtube.com/watch?v=abc',
        'content' => 'Lesson content here.',
        'homework_requirement' => 'Write 3 items.',
    ]);
    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'lesson' => ['id', 'title']]);

    $lessonId = $response->json('lesson.id');
    $this->assertDatabaseHas('course_lessons', [
        'id' => $lessonId,
        'module_id' => $moduleId,
        'title' => 'Lesson One',
        'video_url' => 'https://youtube.com/watch?v=abc',
    ]);

    // 3. Delete the lesson
    $response = $this->deleteJson(route('admin.courses.lessons.destroy', $lessonId));
    $response->assertStatus(200);
    $this->assertDatabaseMissing('course_lessons', ['id' => $lessonId]);

    // 4. Delete the module
    $response = $this->deleteJson(route('admin.courses.modules.destroy', $moduleId));
    $response->assertStatus(200);
    $this->assertDatabaseMissing('course_modules', ['id' => $moduleId]);
});

test('admin can update module title and reorder modules & lessons', function () {
    $course = Course::create([
        'name' => 'Reorder Course',
        'code' => 'REORD1',
        'slug' => 'reorder-course',
        'product_type' => 'course',
        'price' => 100000,
        'status' => 'active',
    ]);

    $m1 = $course->modules()->create(['title' => 'Module 1', 'sort_order' => 1]);
    $m2 = $course->modules()->create(['title' => 'Module 2', 'sort_order' => 2]);

    $l1 = $m1->lessons()->create(['title' => 'Lesson 1', 'sort_order' => 1]);
    $l2 = $m1->lessons()->create(['title' => 'Lesson 2', 'sort_order' => 2]);

    // 1. Test update module title
    $response = $this->putJson(route('admin.courses.modules.update', $m1), [
        'title' => 'Updated Module 1',
    ]);
    $response->assertStatus(200);
    $this->assertDatabaseHas('course_modules', [
        'id' => $m1->id,
        'title' => 'Updated Module 1',
    ]);

    // 2. Test reorder modules
    $response = $this->postJson(route('admin.courses.modules.reorder', $course), [
        'module_ids' => [$m2->id, $m1->id],
    ]);
    $response->assertStatus(200);
    
    $this->assertEquals(1, $m2->fresh()->sort_order);
    $this->assertEquals(2, $m1->fresh()->sort_order);

    // 3. Test reorder/move lessons
    $response = $this->postJson(route('admin.courses.lessons.reorder', $course), [
        'structure' => [
            [
                'module_id' => $m1->id,
                'lesson_ids' => [$l2->id],
            ],
            [
                'module_id' => $m2->id,
                'lesson_ids' => [$l1->id],
            ],
        ],
    ]);
    $response->assertStatus(200);

    $this->assertEquals($m1->id, $l2->fresh()->module_id);
    $this->assertEquals(1, $l2->fresh()->sort_order);

    $this->assertEquals($m2->id, $l1->fresh()->module_id);
    $this->assertEquals(1, $l1->fresh()->sort_order);
});

<?php

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Super Admin',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'role' => 'super_admin',
    ]);
});

test('non-admin or user without permission cannot manage categories', function () {
    $nonAdmin = User::create([
        'name' => 'Standard User',
        'email' => 'user@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'role' => 'user',
        'permissions' => []
    ]);

    $this->actingAs($nonAdmin);

    $response = $this->get(route('admin.course-categories.index'));
    $response->assertStatus(403);

    $response = $this->post(route('admin.course-categories.store'), [
        'name' => 'New Category',
        'slug' => 'new-category'
    ]);
    $response->assertStatus(403);
});

test('admin can list, store, update, and delete course categories', function () {
    $this->actingAs($this->admin);

    // 1. List (verify default seeded ones exist)
    $response = $this->get(route('admin.course-categories.index'));
    $response->assertStatus(200);
    $response->assertSee('Vật lý trị liệu');
    $response->assertSee('Đột quỵ');

    // 2. Store
    $response = $this->post(route('admin.course-categories.store'), [
        'name' => 'Cơ xương khớp',
        'slug' => 'co-xuong-khop'
    ]);
    $response->assertRedirect(route('admin.course-categories.index'));
    $this->assertDatabaseHas('course_categories', [
        'name' => 'Cơ xương khớp',
        'slug' => 'co-xuong-khop'
    ]);

    $category = CourseCategory::where('slug', 'co-xuong-khop')->first();

    // 3. Update
    $response = $this->put(route('admin.course-categories.update', $category), [
        'name' => 'Cơ xương khớp Update',
        'slug' => 'co-xuong-khop-updated'
    ]);
    $response->assertRedirect(route('admin.course-categories.index'));
    $this->assertDatabaseHas('course_categories', [
        'id' => $category->id,
        'name' => 'Cơ xương khớp Update',
        'slug' => 'co-xuong-khop-updated'
    ]);

    // 4. Destroy
    $response = $this->delete(route('admin.course-categories.destroy', $category));
    $response->assertRedirect(route('admin.course-categories.index'));
    $this->assertDatabaseMissing('course_categories', [
        'id' => $category->id
    ]);
});

test('admin can assign course to a dynamic category and view list', function () {
    $this->actingAs($this->admin);

    $category = CourseCategory::create([
        'name' => 'Đột quỵ',
        'slug' => 'dot-quy'
    ]);

    $postData = [
        'name' => 'Dynamic Category Course',
        'code' => 'DCC1',
        'slug' => 'dynamic-category-course',
        'product_type' => 'course',
        'price' => 500000,
        'status' => 'active',
        'category' => 'dot-quy'
    ];

    $response = $this->post(route('admin.courses.store'), $postData);
    $response->assertRedirect(route('admin.courses.index'));

    $this->assertDatabaseHas('courses', [
        'code' => 'DCC1',
        'category' => 'dot-quy'
    ]);
});

test('admin cannot assign course to an invalid category', function () {
    $this->actingAs($this->admin);

    $postData = [
        'name' => 'Invalid Category Course',
        'code' => 'ICC1',
        'slug' => 'invalid-category-course',
        'product_type' => 'course',
        'price' => 500000,
        'status' => 'active',
        'category' => 'non-existent-category-slug'
    ];

    $response = $this->post(route('admin.courses.store'), $postData);
    $response->assertSessionHasErrors(['category']);
});

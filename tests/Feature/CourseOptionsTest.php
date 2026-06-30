<?php

use App\Models\Course;
use App\Models\CourseOption;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\Customer;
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

test('admin can create a course with options', function () {
    $courseData = [
        'name' => 'New Course',
        'code' => 'NCRS',
        'slug' => 'new-course',
        'product_type' => 'course',
        'price' => 2000000,
        'sale_price' => 1500000,
        'status' => 'active',
        'options' => [
            [
                'name' => 'Standard Option',
                'price' => 2000000,
                'sale_price' => 1500000,
                'description' => "Standard Perk 1\nStandard Perk 2"
            ],
            [
                'name' => 'VIP Option',
                'price' => 4000000,
                'sale_price' => 3000000,
                'description' => "VIP Perk 1\nVIP Perk 2"
            ]
        ]
    ];

    $response = $this->post(route('admin.courses.store'), $courseData);
    $response->assertRedirect(route('admin.courses.index'));

    $course = Course::where('code', 'NCRS')->first();
    expect($course)->not->toBeNull();
    expect($course->options)->toHaveCount(2);
    expect($course->options[0]->name)->toBe('Standard Option');
    expect($course->options[1]->name)->toBe('VIP Option');
});

test('admin can update a course options', function () {
    $course = Course::create([
        'name' => 'Update Course',
        'code' => 'UPCRS',
        'slug' => 'update-course',
        'product_type' => 'course',
        'price' => 2000000,
        'status' => 'active'
    ]);

    $opt1 = $course->options()->create([
        'name' => 'Old Option 1',
        'price' => 1000000,
        'status' => 'active'
    ]);

    $opt2 = $course->options()->create([
        'name' => 'Old Option 2',
        'price' => 2000000,
        'status' => 'active'
    ]);

    // Send update: update opt1, delete opt2, add new opt3
    $updateData = [
        'name' => 'Update Course',
        'code' => 'UPCRS',
        'slug' => 'update-course',
        'product_type' => 'course',
        'price' => 2000000,
        'status' => 'active',
        'options' => [
            [
                'id' => $opt1->id,
                'name' => 'Updated Option 1',
                'price' => 1200000,
                'sale_price' => 1000000,
                'description' => 'updated'
            ],
            [
                'name' => 'New Option 3',
                'price' => 3000000,
                'sale_price' => 2500000,
                'description' => 'newly added'
            ]
        ]
    ];

    $response = $this->put(route('admin.courses.update', $course), $updateData);
    $response->assertRedirect(route('admin.courses.index'));

    $course->refresh();
    expect($course->options)->toHaveCount(2);
    
    // opt2 should be deleted
    expect(CourseOption::find($opt2->id))->toBeNull();

    // opt1 should be updated
    $opt1->refresh();
    expect($opt1->name)->toBe('Updated Option 1');
    expect((int)$opt1->price)->toBe(1200000);

    // opt3 should be created
    $opt3 = $course->options()->where('name', 'New Option 3')->first();
    expect($opt3)->not->toBeNull();
    expect((int)$opt3->price)->toBe(3000000);
});

test('public checkout submits correct prices for selected course option', function () {
    $course = Course::create([
        'name' => 'Option Checkout Course',
        'code' => 'OPTCHK',
        'slug' => 'option-checkout-course',
        'product_type' => 'course',
        'price' => 2000000,
        'status' => 'active'
    ]);

    $vipOption = $course->options()->create([
        'name' => 'VIP Gói',
        'price' => 5000000,
        'sale_price' => 4000000,
        'description' => "Vip perk\nAnother perk",
        'status' => 'active'
    ]);

    $landingPage = LandingPage::create([
        'course_id' => $course->id,
        'title' => 'Landing Page',
        'slug' => 'opt-landing',
        'status' => 'published',
        'render_type' => 'custom_code',
        'html_content' => 'Content'
    ]);

    // Submit checkout selecting the VIP Gói option
    $formData = [
        'name' => 'Bob VIP',
        'phone' => '0999888777',
        'email' => 'vip@example.com',
        'course_option_id' => $vipOption->id
    ];

    $response = $this->post('/checkout/opt-landing/submit', $formData);

    $customer = Customer::where('phone', '0999888777')->first();
    expect($customer)->not->toBeNull();

    $order = Order::where('customer_id', $customer->id)->first();
    expect($order)->not->toBeNull();
    expect($order->course_option_id)->toBe($vipOption->id);
    expect($order->offer_id)->toBe('VIP Gói');
    expect((int)$order->amount)->toBe(5000000);
    expect((int)$order->discount_amount)->toBe(1000000);
    expect((int)$order->final_amount)->toBe(4000000);
});

test('admin can update order course option and recalculate pricing', function () {
    $course = Course::create([
        'name' => 'Admin Edit Order Course',
        'code' => 'ADMED',
        'slug' => 'admin-edit-order-course',
        'product_type' => 'course',
        'price' => 2000000,
        'status' => 'active'
    ]);

    $option = $course->options()->create([
        'name' => 'Pro Package',
        'price' => 3000000,
        'sale_price' => 2500000,
        'status' => 'active'
    ]);

    $customer = Customer::create([
        'name' => 'Order Customer',
        'phone' => '0888777666'
    ]);

    $order = Order::create([
        'order_code' => 'ADMED-AAAAA',
        'customer_id' => $customer->id,
        'course_id' => $course->id,
        'amount' => 2000000,
        'final_amount' => 2000000,
        'status' => 'pending',
        'payment_status' => 'pending',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'ADMED-AAAAA'
    ]);

    // Update order with selected option
    $updateData = [
        'course_option_id' => $option->id,
        'amount' => 3000000,
        'discount_amount' => 500000,
        'final_amount' => 2500000,
        'status' => 'pending',
        'payment_status' => 'pending',
        'payment_method' => 'bank_transfer',
        'payment_content' => 'ADMED-AAAAA'
    ];

    $response = $this->put(route('admin.orders.update', $order), $updateData);
    $response->assertRedirect(route('admin.orders.show', $order));

    $order->refresh();
    expect($order->course_option_id)->toBe($option->id);
    expect($order->offer_id)->toBe('Pro Package');
    expect((int)$order->amount)->toBe(3000000);
    expect((int)$order->discount_amount)->toBe(500000);
    expect((int)$order->final_amount)->toBe(2500000);
});

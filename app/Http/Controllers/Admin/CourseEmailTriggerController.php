<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEmailTrigger;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseEmailTriggerController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('email_marketing')) {
                    abort(403, 'Bạn không có quyền cấu hình Email Marketing.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Display a listing of courses with their trigger configurations.
     */
    public function index()
    {
        $courses = Course::with('emailTriggers')->orderBy('name', 'asc')->get();
        return view('admin.course_email_triggers.index', compact('courses'));
    }

    /**
     * Show the form for editing the triggers for a course.
     */
    public function edit(string $id)
    {
        $course = Course::with('emailTriggers')->findOrFail($id);

        $registrationTrigger = $course->emailTriggers->where('trigger_type', 'registration')->first();
        $paymentSuccessTrigger = $course->emailTriggers->where('trigger_type', 'payment_success')->first();

        return view('admin.course_email_triggers.edit', compact(
            'course',
            'registrationTrigger',
            'paymentSuccessTrigger'
        ));
    }

    /**
     * Update the triggers for a course.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'registration_subject' => 'required|string|max:255',
            'registration_body_html' => 'required|string',
            'payment_success_subject' => 'required|string|max:255',
            'payment_success_body_html' => 'required|string',
        ]);

        // 1. Update/Create Registration Trigger
        CourseEmailTrigger::updateOrCreate(
            [
                'course_id' => $course->id,
                'trigger_type' => 'registration',
            ],
            [
                'email_subject' => $request->input('registration_subject'),
                'email_body_html' => $request->input('registration_body_html'),
                'is_active' => $request->boolean('registration_is_active'),
            ]
        );

        // 2. Update/Create Payment Success Trigger
        CourseEmailTrigger::updateOrCreate(
            [
                'course_id' => $course->id,
                'trigger_type' => 'payment_success',
            ],
            [
                'email_subject' => $request->input('payment_success_subject'),
                'email_body_html' => $request->input('payment_success_body_html'),
                'is_active' => $request->boolean('payment_success_is_active'),
            ]
        );

        return redirect()->route('admin.course-email-triggers.index')
            ->with('success', "Cấu hình email tự động cho khóa học '{$course->name}' đã được cập nhật thành công.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý thư viện Khóa học & Sản phẩm.');
                }
                return $next($request);
            }),
        ];
    }
    /**
     * Display a listing of the courses.
     */
    public function index()
    {
        $courses = Course::orderBy('created_at', 'desc')->get();
        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $landingPages = \App\Models\LandingPage::where('status', 'published')->orderBy('title', 'asc')->get();
        $categories = \App\Models\CourseCategory::orderBy('name', 'asc')->get();
        return view('admin.courses.create', compact('landingPages', 'categories'));
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code|max:50',
            'slug' => 'required|string|unique:courses,slug|max:255',
            'product_type' => 'required|string|in:course,book,coaching,event,community,digital_product',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,inactive',
            'thumbnail' => 'nullable|string|max:255',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'zalo_group_url' => 'nullable|url|max:255',
            'support_phone' => 'nullable|string|max:50',
            'thank_you_title' => 'nullable|string|max:255',
            'thank_you_pending_message' => 'nullable|string',
            'thank_you_success_message' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.id' => 'nullable',
            'options.*.name' => 'required|string|max:255',
            'options.*.price' => 'required|numeric|min:0',
            'options.*.sale_price' => 'nullable|numeric|min:0',
            'options.*.description' => 'nullable|string',
            
            // New builder fields
            'short_description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'difficulty_level' => 'nullable|string|in:beginner,intermediate,advanced',
            'landing_page_id' => 'nullable|exists:landing_pages,id',
            'external_landing_page_url' => 'nullable|string|max:255',
            'zoom_url' => 'nullable|string|max:255',
            'getresponse_sequence_id' => 'nullable|string|max:100',
            'webhook_mapping_keywords' => 'nullable|string|max:255',
            'affiliate_commission_type' => 'nullable|string|in:percent,fixed',
            'affiliate_commission_value' => 'nullable|numeric|min:0',
            'intro_video_url' => 'nullable|string|max:255',
            'pricing_model' => 'nullable|string|in:free,paid',
            'category' => 'nullable|string|exists:course_categories,slug',
        ]);

        // Auto format slug
        $validated['slug'] = Str::slug($validated['slug']);

        $validated['difficulty_level'] = $validated['difficulty_level'] ?? 'intermediate';
        $validated['affiliate_commission_type'] = $validated['affiliate_commission_type'] ?? 'percent';
        $validated['affiliate_commission_value'] = $validated['affiliate_commission_value'] ?? 0.00;
        $validated['pricing_model'] = $validated['pricing_model'] ?? 'paid';
        
        // Handle file upload
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('courses/thumbnails', 'public');
            $validated['thumbnail'] = '/storage/' . $path;
        }

        // Handle toggles/checkboxes
        $validated['is_affiliate_enabled'] = $request->has('is_affiliate_enabled');
        $validated['is_public'] = $request->has('is_public');
        $validated['allow_qa'] = $request->has('allow_qa');
        $validated['show_on_web'] = $request->has('show_on_web');
        $validated['is_scheduled'] = $request->has('is_scheduled');

        $course = Course::create($validated);

        if ($request->has('options')) {
            foreach ($request->input('options') as $optData) {
                $course->options()->create([
                    'name' => $optData['name'],
                    'price' => $optData['price'],
                    'sale_price' => $optData['sale_price'] ?: null,
                    'description' => $optData['description'] ?? null,
                    'status' => 'active',
                ]);
            }
        }

        return redirect()->route('admin.courses.index')
            ->with('success', 'Khóa học/Sản phẩm được tạo thành công.');
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        $course->load(['options', 'modules.lessons']);
        $landingPages = \App\Models\LandingPage::where('status', 'published')->orderBy('title', 'asc')->get();
        $categories = \App\Models\CourseCategory::orderBy('name', 'asc')->get();
        return view('admin.courses.edit', compact('course', 'landingPages', 'categories'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code,' . $course->id . '|max:50',
            'slug' => 'required|string|unique:courses,slug,' . $course->id . '|max:255',
            'product_type' => 'required|string|in:course,book,coaching,event,community,digital_product',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,inactive',
            'thumbnail' => 'nullable|string|max:255',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'zalo_group_url' => 'nullable|url|max:255',
            'support_phone' => 'nullable|string|max:50',
            'thank_you_title' => 'nullable|string|max:255',
            'thank_you_pending_message' => 'nullable|string',
            'thank_you_success_message' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.id' => 'nullable',
            'options.*.name' => 'required|string|max:255',
            'options.*.price' => 'required|numeric|min:0',
            'options.*.sale_price' => 'nullable|numeric|min:0',
            'options.*.description' => 'nullable|string',
            
            // New builder fields
            'short_description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'difficulty_level' => 'nullable|string|in:beginner,intermediate,advanced',
            'landing_page_id' => 'nullable|exists:landing_pages,id',
            'external_landing_page_url' => 'nullable|string|max:255',
            'zoom_url' => 'nullable|string|max:255',
            'getresponse_sequence_id' => 'nullable|string|max:100',
            'webhook_mapping_keywords' => 'nullable|string|max:255',
            'affiliate_commission_type' => 'nullable|string|in:percent,fixed',
            'affiliate_commission_value' => 'nullable|numeric|min:0',
            'intro_video_url' => 'nullable|string|max:255',
            'pricing_model' => 'nullable|string|in:free,paid',
            'category' => 'nullable|string|exists:course_categories,slug',
        ]);

        // Auto format slug
        $validated['slug'] = Str::slug($validated['slug']);

        $validated['difficulty_level'] = $validated['difficulty_level'] ?? 'intermediate';
        $validated['affiliate_commission_type'] = $validated['affiliate_commission_type'] ?? 'percent';
        $validated['affiliate_commission_value'] = $validated['affiliate_commission_value'] ?? 0.00;
        $validated['pricing_model'] = $validated['pricing_model'] ?? 'paid';
        
        // Handle file upload
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('courses/thumbnails', 'public');
            $validated['thumbnail'] = '/storage/' . $path;
        }

        // Handle toggles/checkboxes
        $validated['is_affiliate_enabled'] = $request->has('is_affiliate_enabled');
        $validated['is_public'] = $request->has('is_public');
        $validated['allow_qa'] = $request->has('allow_qa');
        $validated['show_on_web'] = $request->has('show_on_web');
        $validated['is_scheduled'] = $request->has('is_scheduled');

        $course->update($validated);

        $submittedIds = [];
        if ($request->has('options')) {
            foreach ($request->input('options') as $optData) {
                if (!empty($optData['id'])) {
                    $option = $course->options()->find($optData['id']);
                    if ($option) {
                        $option->update([
                            'name' => $optData['name'],
                            'price' => $optData['price'],
                            'sale_price' => $optData['sale_price'] ?: null,
                            'description' => $optData['description'] ?? null,
                        ]);
                        $submittedIds[] = $option->id;
                    }
                } else {
                    $newOpt = $course->options()->create([
                        'name' => $optData['name'],
                        'price' => $optData['price'],
                        'sale_price' => $optData['sale_price'] ?: null,
                        'description' => $optData['description'] ?? null,
                        'status' => 'active',
                    ]);
                    $submittedIds[] = $newOpt->id;
                }
            }
        }
        
        // Delete options that were not submitted
        $course->options()->whereNotIn('id', $submittedIds)->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Cập nhật khóa học/Sản phẩm thành công.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        if ($course->orders()->exists() || $course->enrollments()->exists()) {
            return redirect()->route('admin.courses.index')
                ->with('error', 'Không thể xóa khóa học/sản phẩm này vì đã có dữ liệu đơn hàng hoặc học viên đăng ký học. Bạn nên chuyển trạng thái sang "Đóng bán" thay vì xóa.');
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Xóa khóa học/Sản phẩm thành công.');
    }

    /**
     * Duplicate the specified course.
     */
    public function duplicate(Course $course)
    {
        $newName = 'Bản sao của ' . $course->name;

        $baseCode = $course->code;
        $newCode = $baseCode . '-COPY';
        $codeCount = 1;
        while (Course::where('code', $newCode)->exists()) {
            $newCode = $baseCode . '-COPY' . $codeCount;
            $codeCount++;
        }

        $baseSlug = $course->slug;
        $newSlug = $baseSlug . '-copy';
        $slugCount = 1;
        while (Course::where('slug', $newSlug)->exists()) {
            $newSlug = $baseSlug . '-copy' . $slugCount;
            $slugCount++;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($course, $newName, $newCode, $newSlug) {
            // Replicate course
            $newCourse = $course->replicate();
            $newCourse->name = $newName;
            $newCourse->code = $newCode;
            $newCourse->slug = $newSlug;
            $newCourse->landing_page_id = null; // Clear landing page link for copy
            $newCourse->save();

            // 1. Duplicate options
            foreach ($course->options as $option) {
                $newOption = $option->replicate();
                $newOption->course_id = $newCourse->id;
                $newOption->save();
            }

            // 2. Duplicate email triggers
            foreach ($course->emailTriggers as $trigger) {
                $newTrigger = $trigger->replicate();
                $newTrigger->course_id = $newCourse->id;
                $newTrigger->save();
            }

            // 3. Duplicate modules & lessons
            foreach ($course->modules as $module) {
                $newModule = $module->replicate();
                $newModule->course_id = $newCourse->id;
                $newModule->save();

                foreach ($module->lessons as $lesson) {
                    $newLesson = $lesson->replicate();
                    $newLesson->module_id = $newModule->id;
                    $newLesson->save();
                }
            }
        });

        return redirect()->route('admin.courses.index')
            ->with('success', 'Nhân bản khóa học/Sản phẩm thành công.');
    }
}

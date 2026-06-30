<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseCategoryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý Chuyên khoa / Danh mục.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = CourseCategory::orderBy('created_at', 'desc')->get();
        return view('admin.course-categories.index', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:course_categories,slug',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        CourseCategory::create($validated);

        return redirect()->route('admin.course-categories.index')
            ->with('success', 'Chuyên khoa đã được tạo thành công.');
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, CourseCategory $courseCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:course_categories,slug,' . $courseCategory->id,
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        $courseCategory->update($validated);

        return redirect()->route('admin.course-categories.index')
            ->with('success', 'Chuyên khoa đã được cập nhật thành công.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(CourseCategory $courseCategory)
    {
        $courseCategory->delete();

        return redirect()->route('admin.course-categories.index')
            ->with('success', 'Chuyên khoa đã được xóa thành công.');
    }
}

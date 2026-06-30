<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseModuleController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý chương trình học.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Store a newly created module in storage.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $maxSort = $course->modules()->max('sort_order') ?? 0;

        $module = $course->modules()->create([
            'title' => $validated['title'],
            'sort_order' => $maxSort + 1,
        ]);

        return response()->json([
            'success' => true,
            'module' => $module,
        ]);
    }

    /**
     * Update the specified module in storage.
     */
    public function update(Request $request, CourseModule $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $module->update([
            'title' => $validated['title'],
        ]);

        return response()->json([
            'success' => true,
            'module' => $module,
        ]);
    }

    /**
     * Reorder modules in the specified course.
     */
    public function reorder(Request $request, Course $course)
    {
        $validated = $request->validate([
            'module_ids' => 'required|array',
            'module_ids.*' => 'required|integer|exists:course_modules,id',
        ]);

        foreach ($validated['module_ids'] as $index => $id) {
            \App\Models\CourseModule::where('id', $id)
                ->where('course_id', $course->id)
                ->update(['sort_order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy(CourseModule $module)
    {
        $module->delete();

        return response()->json([
            'success' => true,
        ]);
    }
}

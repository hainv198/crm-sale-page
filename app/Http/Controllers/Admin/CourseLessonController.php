<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseModule;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseLessonController extends Controller implements HasMiddleware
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
     * Store a newly created lesson in storage.
     */
    public function store(Request $request, CourseModule $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'homework_requirement' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip,png,jpg,jpeg',
        ]);

        $maxSort = $module->lessons()->max('sort_order') ?? 0;

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('lessons/attachments', 'public');
        }

        $lesson = $module->lessons()->create([
            'title' => $validated['title'],
            'video_url' => $validated['video_url'] ?? null,
            'content' => $validated['content'] ?? null,
            'homework_requirement' => $validated['homework_requirement'] ?? null,
            'attachment_path' => $attachmentPath,
            'sort_order' => $maxSort + 1,
        ]);

        return response()->json([
            'success' => true,
            'lesson' => $lesson,
        ]);
    }

    /**
     * Update the specified lesson in storage.
     */
    public function update(Request $request, CourseLesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'homework_requirement' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip,png,jpg,jpeg',
        ]);

        $data = [
            'title' => $validated['title'],
            'video_url' => $validated['video_url'] ?? null,
            'content' => $validated['content'] ?? null,
            'homework_requirement' => $validated['homework_requirement'] ?? null,
        ];

        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($lesson->attachment_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($lesson->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('lessons/attachments', 'public');
        }

        $lesson->update($data);

        return response()->json([
            'success' => true,
            'lesson' => $lesson,
        ]);
    }

    /**
     * Reorder lessons across modules for the course.
     */
    public function reorder(Request $request, \App\Models\Course $course)
    {
        $validated = $request->validate([
            'structure' => 'required|array',
            'structure.*.module_id' => 'required|integer|exists:course_modules,id',
            'structure.*.lesson_ids' => 'present|array',
            'structure.*.lesson_ids.*' => 'required|integer|exists:course_lessons,id',
        ]);

        $validModuleIds = $course->modules()->pluck('id')->toArray();

        foreach ($validated['structure'] as $moduleData) {
            $moduleId = $moduleData['module_id'];
            
            if (!in_array($moduleId, $validModuleIds)) {
                continue;
            }

            foreach ($moduleData['lesson_ids'] as $index => $lessonId) {
                CourseLesson::where('id', $lessonId)
                    ->update([
                        'module_id' => $moduleId,
                        'sort_order' => $index + 1
                    ]);
            }
        }

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Remove the specified lesson from storage.
     */
    public function destroy(CourseLesson $lesson)
    {
        if ($lesson->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($lesson->attachment_path);
        }
        $lesson->delete();

        return response()->json([
            'success' => true,
        ]);
    }
}

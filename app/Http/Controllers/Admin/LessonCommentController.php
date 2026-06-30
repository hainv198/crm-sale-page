<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLesson;
use App\Models\LessonComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LessonCommentController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý chương trình học & bình luận.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Store a reply to a lesson comment from Admin.
     */
    public function store(Request $request, CourseLesson $lesson)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'required|exists:lesson_comments,id',
        ]);

        LessonComment::create([
            'lesson_id' => $lesson->id,
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id'],
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Trả lời bình luận thành công.');
    }

    /**
     * Delete a comment (Admin only).
     */
    public function destroy(LessonComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Xóa bình luận thành công.');
    }
}

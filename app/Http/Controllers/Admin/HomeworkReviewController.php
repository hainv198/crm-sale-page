<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeworkSubmission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class HomeworkReviewController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý chương trình học & bài tập.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Display a listing of homework submissions.
     */
    public function index(Request $request)
    {
        $status = $request->input('status');
        $courseId = $request->input('course_id');
        $search = $request->input('q');

        $query = HomeworkSubmission::with(['customer', 'lesson.module.course', 'grader']);

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($courseId)) {
            $query->whereHas('lesson.module', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            });
        }

        if (!empty($search)) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);
        $courses = Course::orderBy('name', 'asc')->get();

        return view('admin.homework.index', compact('submissions', 'courses'));
    }

    /**
     * Display the detail of a homework submission.
     */
    public function show(HomeworkSubmission $submission)
    {
        $submission->load(['customer', 'lesson.module.course', 'grader']);
        return view('admin.homework.show', compact('submission'));
    }

    /**
     * Grade a homework submission (approve or reject with feedback).
     */
    public function grade(Request $request, HomeworkSubmission $submission)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:approved,rejected',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'status' => $validated['status'],
            'feedback' => $validated['feedback'] ?? null,
            'graded_by' => Auth::id(),
            'graded_at' => now(),
        ]);

        // Gửi email thông báo cho học viên
        $submission->load(['customer', 'lesson.module.course']);
        $customer = $submission->customer;
        if ($customer && $customer->email) {
            try {
                $statusText = $validated['status'] === 'approved' ? 'ĐẠT YÊU CẦU' : 'CẦN HOÀN THIỆN LẠI';
                $subject = $validated['status'] === 'approved' 
                    ? '[Kết quả bài tập] Chúc mừng! Bài tập bài "' . $submission->lesson->title . '" đã đạt yêu cầu'
                    : '[Kết quả bài tập] Phản hồi bài tập bài "' . $submission->lesson->title . '" - Cần hoàn thiện lại';
                
                $feedbackText = nl2br(e($validated['feedback'] ?? ($validated['status'] === 'approved' ? 'Không có nhận xét thêm.' : 'Vui lòng đọc kỹ yêu cầu bài tập và gửi lại bài làm.')));
                
                $htmlContent = "
                    <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;'>
                        <h2 style='color: " . ($validated['status'] === 'approved' ? '#059669' : '#e11d48') . "; margin-top: 0;'>Thông Báo Kết Quả Bài Tập</h2>
                        <p>Chào <strong>{$customer->name}</strong>,</p>
                        <p>Bài tập của bạn cho bài học <strong>\"{$submission->lesson->title}\"</strong> thuộc khóa học <strong>\"{$submission->lesson->module->course->name}\"</strong> đã được kiểm duyệt và đánh giá là: <strong style='color: " . ($validated['status'] === 'approved' ? '#059669' : '#e11d48') . ";'>{$statusText}</strong>.</p>
                        
                        <div style='background-color: #f8fafc; border-left: 4px solid #6366f1; padding: 16px; margin: 20px 0; border-radius: 4px;'>
                            <h4 style='margin: 0 0 8px 0; color: #1e293b;'>Nhận xét từ giảng viên:</h4>
                            <p style='margin: 0; font-style: italic; color: #475569;'>{$feedbackText}</p>
                        </div>
                        
                        <p>" . ($validated['status'] === 'approved' ? 'Chúc mừng bạn đã hoàn thành bài giảng này! Hãy tiếp tục hành trình học tập với bài tiếp theo nhé.' : 'Bạn vui lòng xem lại yêu cầu bài giảng và gửi lại lời giải/tài liệu bài tập nhé.') . "</p>
                        
                        <div style='margin-top: 28px; text-align: center;'>
                            <a href='" . route('student.lessons.classroom', $submission->lesson_id) . "' style='background-color: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>Vào Phòng Học</a>
                        </div>
                    </div>
                ";

                \App\Jobs\SendCampaignEmailJob::dispatch(
                    $customer->email,
                    $customer->name,
                    $subject,
                    $htmlContent,
                    ['homework_feedback', "Course-{$submission->lesson->module->course_id}"],
                    $customer->id,
                    null,
                    null,
                    'homework_feedback'
                );
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send homework feedback email: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.homework.show', $submission)
            ->with('success', 'Chấm điểm bài tập thành công.');
    }
}

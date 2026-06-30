<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\HomeworkSubmission;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentDashboardController extends Controller
{
    /**
     * Display student dashboard (list of enrolled courses).
     */
    public function index()
    {
        $customerId = session('customer_id');
        
        $enrollments = Enrollment::with('course')
            ->where('customer_id', $customerId)
            ->where('status', 'active')
            ->whereHas('course')
            ->get();

        foreach ($enrollments as $enrollment) {
            $enrollment->progress_percent = $this->calculateProgressPercent($customerId, $enrollment->course);
        }

        return view('student.dashboard', compact('enrollments'));
    }

    /**
     * Display classroom for a course.
     */
    public function classroomCourse(Request $request, Course $course)
    {
        return $this->showClassroom($request, $course, null);
    }

    /**
     * Display classroom for a specific lesson.
     */
    public function classroomLesson(Request $request, CourseLesson $lesson)
    {
        $course = $lesson->module->course;
        return $this->showClassroom($request, $course, $lesson);
    }

    /**
     * Shared logic to display the classroom.
     */
    protected function showClassroom(Request $request, Course $course, CourseLesson $lesson = null)
    {
        $customerId = session('customer_id');

        // Verify enrollment
        $enrollment = Enrollment::where('customer_id', $customerId)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.dashboard')->with('error', 'Bạn không được ghi danh vào khóa học này.');
        }

        $course->load(['modules.lessons']);

        // If no lesson specified, find the first lesson
        if (!$lesson) {
            $firstModule = $course->modules->first();
            if ($firstModule) {
                $lesson = $firstModule->lessons->first();
            }
        }

        // Get completed lessons IDs to highlight in sidebar
        $completedLessonIds = LessonProgress::where('customer_id', $customerId)
            ->whereIn('lesson_id', function($q) use ($course) {
                $q->select('id')->from('course_lessons')->whereIn('module_id', $course->modules->pluck('id'));
            })
            ->pluck('lesson_id')
            ->toArray();

        // Check progress of current lesson
        $isCurrentLessonCompleted = false;
        $currentHomeworkSubmission = null;

        if ($lesson) {
            $isCurrentLessonCompleted = in_array($lesson->id, $completedLessonIds);
            
            // Get homework submission
            $currentHomeworkSubmission = HomeworkSubmission::where('customer_id', $customerId)
                ->where('lesson_id', $lesson->id)
                ->first();
        }

        $progressPercent = $this->calculateProgressPercent($customerId, $course);

        // Check if certificate can be issued
        $hasCertificate = Certificate::where('customer_id', $customerId)
            ->where('course_id', $course->id)
            ->exists();

        // Fetch comments for current lesson
        $comments = [];
        if ($lesson) {
            $comments = \App\Models\LessonComment::with(['customer', 'user', 'replies.customer', 'replies.user'])
                ->where('lesson_id', $lesson->id)
                ->whereNull('parent_id')
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('student.classroom', compact(
            'course', 
            'lesson', 
            'completedLessonIds', 
            'isCurrentLessonCompleted',
            'currentHomeworkSubmission',
            'progressPercent',
            'hasCertificate',
            'comments'
        ));
    }

    /**
     * Mark lesson as completed.
     */
    public function completeLesson(Request $request, CourseLesson $lesson)
    {
        $customerId = session('customer_id');
        $course = $lesson->module->course;

        // Verify enrollment
        $enrolled = Enrollment::where('customer_id', $customerId)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();

        if (!$enrolled) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Create or update progress
        LessonProgress::firstOrCreate([
            'customer_id' => $customerId,
            'lesson_id' => $lesson->id,
        ], [
            'completed_at' => now(),
        ]);

        $progressPercent = $this->calculateProgressPercent($customerId, $course);

        // If progress is 100%, generate certificate
        if ($progressPercent === 100) {
            Certificate::firstOrCreate([
                'customer_id' => $customerId,
                'course_id' => $course->id,
            ], [
                'issued_at' => now(),
            ]);
        }

        // If progress is >= 50%, send halfway congrats email
        if ($progressPercent >= 50) {
            $enrollment = Enrollment::where('customer_id', $customerId)
                ->where('course_id', $course->id)
                ->where('status', 'active')
                ->first();
                
            $orderId = $enrollment ? $enrollment->crm_order_id : null;
            
            $alreadySent = \App\Models\EmailLog::where('customer_id', $customerId)
                ->where('template_key', 'halfway_congrats')
                ->where(function($q) use ($orderId, $course) {
                    if ($orderId) {
                        $q->where('order_id', $orderId);
                    } else {
                        $q->where('subject', 'like', "%{$course->name}%");
                    }
                })
                ->exists();

            if (!$alreadySent) {
                $customer = \App\Models\Customer::find($customerId);
                if ($customer && $customer->email) {
                    try {
                        $subject = "[Chúc Mừng] Tuyệt vời! Bạn đã hoàn thành 50% khóa học \"{$course->name}\"!";
                        $htmlContent = "
                            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;'>
                                <div style='text-align: center; margin-bottom: 20px;'>
                                    <span style='font-size: 48px;'>🎉</span>
                                </div>
                                <h2 style='color: #4f46e5; margin-top: 0; text-align: center;'>Chúc Mừng Bạn Đã Đi Được 1/2 Chặng Đường!</h2>
                                <p>Chào <strong>{$customer->name}</strong>,</p>
                                <p>Hệ thống học tập ghi nhận bạn đã hoàn thành <strong>50% tiến độ</strong> khóa học <strong>\"{$course->name}\"</strong>.</p>
                                
                                <p style='background-color: #f0fdf4; border-left: 4px solid #10b981; padding: 16px; margin: 20px 0; border-radius: 8px; color: #14532d; font-weight: bold;'>
                                    Kiên trì chính là chìa khóa của sự chuyển hóa! Bạn đã đi được một nửa chặng đường rất xuất sắc. Chỉ còn 50% nữa thôi là bạn sẽ hoàn thành khóa học và nhận được Chứng nhận tốt nghiệp chính thức từ học viện.
                                </p>
                                
                                <p>Hãy giữ vững phong độ này và tiếp tục học tập nhé!</p>
                                
                                <div style='margin-top: 28px; text-align: center;'>
                                    <a href='" . route('student.courses.classroom', $course->id) . "' style='background-color: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>Tiếp Tục Học Ngay</a>
                                </div>
                            </div>
                        ";

                        \App\Jobs\SendCampaignEmailJob::dispatch(
                            $customer->email,
                            $customer->name,
                            $subject,
                            $htmlContent,
                            ['halfway_congrats', "Course-{$course->id}"],
                            $customer->id,
                            $orderId,
                            null,
                            'halfway_congrats'
                        );
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send halfway congrats email: ' . $e->getMessage());
                    }
                }
            }
        }

        // Create Timeline Log or standard log for CRM Support Team
        \Illuminate\Support\Facades\Log::info("Student completed lesson: Customer {$customerId} completed lesson {$lesson->id} in course {$course->id}. Progress is now {$progressPercent}%");

        return response()->json([
            'success' => true,
            'progress_percent' => $progressPercent,
            'completed' => true,
        ]);
    }

    /**
     * Submit homework for a lesson.
     */
    public function submitHomework(Request $request, CourseLesson $lesson)
    {
        $customerId = session('customer_id');
        $course = $lesson->module->course;

        $request->validate([
            'solution_text' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,zip,png,jpg,jpeg',
        ]);

        // Verify enrollment
        $enrolled = Enrollment::where('customer_id', $customerId)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();

        if (!$enrolled) {
            abort(403, 'Unauthorized');
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('homework_submissions', 'public');
        }

        HomeworkSubmission::updateOrCreate([
            'customer_id' => $customerId,
            'lesson_id' => $lesson->id,
        ], [
            'solution_text' => $request->input('solution_text'),
            'attachment_path' => $attachmentPath ?: HomeworkSubmission::where('customer_id', $customerId)->where('lesson_id', $lesson->id)->value('attachment_path'),
            'status' => 'pending',
            'feedback' => null,
            'graded_by' => null,
            'graded_at' => null,
        ]);

        return back()->with('success', 'Nộp bài tập thành công! Trạng thái đang chờ chấm điểm.');
    }

    /**
     * Download or view certificate.
     */
    public function downloadCertificate(Course $course)
    {
        $customerId = session('customer_id');

        $certificate = Certificate::where('customer_id', $customerId)
            ->where('course_id', $course->id)
            ->first();

        if (!$certificate) {
            abort(404, 'Chứng chỉ chưa được cấp. Bạn cần hoàn thành 100% khóa học.');
        }

        return view('student.certificate', compact('certificate'));
    }

    /**
     * Store a new comment/question for a lesson.
     */
    public function storeComment(Request $request, CourseLesson $lesson)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:lesson_comments,id',
        ]);

        $customerId = session('customer_id');

        \App\Models\LessonComment::create([
            'lesson_id' => $lesson->id,
            'customer_id' => $customerId,
            'parent_id' => $request->input('parent_id'),
            'content' => $request->input('content'),
        ]);

        return back()->with('success', 'Đăng thảo luận thành công!');
    }

    /**
     * Helper to calculate course completion progress.
     */
    protected function calculateProgressPercent(int $customerId, Course $course): int
    {
        $lessonIds = CourseLesson::whereIn('module_id', function ($query) use ($course) {
            $query->select('id')->from('course_modules')->where('course_id', $course->id);
        })->pluck('id')->toArray();

        $totalLessons = count($lessonIds);
        if ($totalLessons === 0) {
            return 0;
        }

        $completedCount = LessonProgress::where('customer_id', $customerId)
            ->whereIn('lesson_id', $lessonIds)
            ->count();

        return (int) round(($completedCount / $totalLessons) * 100);
    }

    /**
     * Display student profile edit page.
     */
    public function showProfile()
    {
        $customerId = session('customer_id');
        $customer = \App\Models\Customer::findOrFail($customerId);

        // Fetch enrolled courses to show stats
        $enrollments = Enrollment::with('course')
            ->where('customer_id', $customerId)
            ->where('status', 'active')
            ->whereHas('course')
            ->get();

        foreach ($enrollments as $enrollment) {
            $enrollment->progress_percent = $this->calculateProgressPercent($customerId, $enrollment->course);
        }

        return view('student.profile', compact('customer', 'enrollments'));
    }

    /**
     * Update student profile (info & password).
     */
    public function updateProfile(Request $request)
    {
        $customerId = session('customer_id');
        $customer = \App\Models\Customer::findOrFail($customerId);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email,' . $customerId,
            'phone' => 'required|string|max:20|unique:customers,phone,' . $customerId,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Họ và tên không được để trống.',
            'email.required' => 'Email không được để trống.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'phone.required' => 'Số điện thoại không được để trống.',
            'phone.unique' => 'Số điện thoại này đã được sử dụng bởi tài khoản khác.',
            'current_password.required_with' => 'Vui lòng nhập mật khẩu hiện tại nếu muốn đổi mật khẩu mới.',
            'new_password.min' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        // If trying to change password
        if ($request->filled('new_password')) {
            // Check if customer current password is set, verify it. 
            // If current password in DB is null, check against phone or cleanPhone.
            $isCurrentPasswordCorrect = false;
            $currentPasswordInput = $request->input('current_password');

            if ($customer->password) {
                if (\Illuminate\Support\Facades\Hash::check($currentPasswordInput, $customer->password)) {
                    $isCurrentPasswordCorrect = true;
                }
            } else {
                $cleanPhone = preg_replace('/[^0-9]/', '', $customer->phone);
                if ($currentPasswordInput === $customer->phone || $currentPasswordInput === $cleanPhone) {
                    $isCurrentPasswordCorrect = true;
                }
            }

            if (!$isCurrentPasswordCorrect) {
                return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.'])->withInput();
            }

            $customer->password = \Illuminate\Support\Facades\Hash::make($request->input('new_password'));
        }

        $customer->name = $request->input('name');
        $customer->email = $request->input('email');
        $customer->phone = $request->input('phone');
        $customer->save();

        return back()->with('success', 'Cập nhật thông tin hồ sơ thành công!');
    }
}

# 📘 Tài liệu Đặc tả Kỹ thuật Hệ thống Web Learning & LMS Classroom Portal
> **Áp dụng để nhân bản hệ thống học tập trực tuyến (LMS) tích hợp hoặc decoupled với CRM**

Tài liệu này cung cấp đầy đủ sơ đồ cơ sở dữ liệu (Database Schema), luồng nghiệp vụ (Business Flows), cấu trúc code mẫu quan trọng, và các thành phần cốt lõi để tái triển khai hệ thống học tập LMS tương tự Reset Academy trên bất kỳ nền tảng PHP/Laravel nào khác.

---

## 1. Thiết kế Cơ sở Dữ liệu (Database Schema)

Để xây dựng hệ thống LMS, bạn cần tạo các bảng cơ sở dữ liệu sau. Dưới đây là đặc tả chi tiết các trường dữ liệu và ràng buộc:

```mermaid
erDiagram
    customers ||--o{ enrollments : "has"
    courses ||--o{ enrollments : "has"
    courses ||--o{ course_modules : "contains"
    course_modules ||--o{ course_lessons : "contains"
    customers ||--o{ lesson_progress : "tracks"
    course_lessons ||--o{ lesson_progress : "tracks"
    customers ||--o{ homework_submissions : "submits"
    course_lessons ||--o{ homework_submissions : "relates_to"
    customers ||--o{ certificates : "earns"
    courses ||--o{ certificates : "certifies"

    customers {
        string id PK
        string ho_ten
        string email
        string so_dien_thoai
        string sso_token "nullable, unique"
        timestamp sso_token_expires_at "nullable"
    }

    enrollments {
        bigint id PK
        string customer_id FK
        string course_id FK
        string course_code
        string crm_order_id
        timestamp access_starts_at
        timestamp access_ends_at
        string status "active | revoked"
    }

    course_modules {
        bigint id PK
        string course_id FK
        string title
        integer sort_order
    }

    course_lessons {
        bigint id PK
        bigint module_id FK
        string title
        string video_url
        text content
        string attachment_path
        text homework_requirement
        integer sort_order
    }

    lesson_progress {
        bigint id PK
        string customer_id FK
        bigint lesson_id FK
        timestamp completed_at
    }

    homework_submissions {
        bigint id PK
        string customer_id FK
        bigint lesson_id FK
        text solution_text
        string attachment_path
        string status "pending | approved | rejected"
        text feedback
        bigint graded_by FK
        timestamp graded_at
    }

    certificates {
        string id PK "RST-CERT-XXXXXXXXXX"
        string customer_id FK
        string course_id FK
        timestamp issued_at
    }
```

### 1.1. Bổ sung cho bảng Học viên (`customers`)
*   `sso_token` (String, Nullable, Unique): Dùng đăng nhập một chạm từ email/Zalo.
*   `sso_token_expires_at` (Timestamp, Nullable): Hạn dùng của token đăng nhập.

### 1.2. Bảng Ghi danh học tập (`enrollments`)
Ràng buộc Unique: `['customer_id', 'course_id']` để tránh học viên bị đăng ký lặp cho cùng một khóa học.

### 1.3. Bảng Chương mục học (`course_modules`) và Bài học (`course_lessons`)
*   `course_lessons` có trường `homework_requirement` (Text, Nullable) chứa yêu cầu bài tập của bài học đó nếu có.
*   Cả hai bảng đều có `sort_order` để sắp xếp thứ tự hiển thị nội dung khóa học.

### 1.4. Bảng Tiến độ (`lesson_progress`)
Ràng buộc Unique: `['customer_id', 'lesson_id']` đảm bảo ghi nhận duy nhất trạng thái hoàn thành một bài học của một học viên.

### 1.5. Bảng Nộp bài tập (`homework_submissions`)
*   `status` (Enum/String): `pending` (chờ duyệt), `approved` (đạt), `rejected` (cần làm lại).
*   `graded_by` (Foreign Key - tham chiếu bảng admin/users).

### 1.6. Bảng Chứng nhận (`certificates`)
Khóa chính là kiểu chuỗi ngẫu nhiên định dạng đặc biệt (VD: `RST-CERT-1234567890`) để tránh bị đoán bừa mã chứng chỉ khi hiển thị xác minh công khai.

---

## 2. Luồng Đăng nhập & Xác thực Học viên (Student Auth)

Hệ thống LMS được tách biệt bảo mật bằng một Middleware riêng gọi là `StudentAuth`.

### 2.1. Middleware kiểm tra Session Học viên
Lớp Middleware này kiểm tra session `customer_id` để phân tách với session quản trị.

```php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Customer;

class StudentAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('customer_id')) {
            return redirect()->route('student.login')->with('error', 'Vui lòng đăng nhập để tiếp tục học tập!');
        }

        $customer = Customer::find(session('customer_id'));
        if (!$customer) {
            return redirect()->route('student.login')->with('error', 'Tài khoản không tồn tại.');
        }

        // Chia sẻ dữ liệu học viên với tất cả view thuộc Student Portal
        view()->share('currentStudent', $customer);

        return $next($request);
    }
}
```

### 2.2. Đăng nhập 1 chạm (SSO Login - One-Time Token)
Học viên click vào link dạng `/sso/login?token=XXXXXX` từ Email hoặc Zalo chăm sóc khách hàng:
*   Mã Token chỉ được dùng **một lần duy nhất** (Hủy ngay sau khi đăng nhập thành công) để đảm bảo an toàn.
*   Token có thời hạn hết hạn cụ thể (ví dụ: 15 phút hoặc 7 ngày tùy chính sách).

```php
public function login(Request $request)
{
    $token = $request->query('token');

    if (empty($token)) {
        return redirect()->route('student.login')->with('error', 'Mã token không hợp lệ.');
    }

    $customer = Customer::where('sso_token', $token)
        ->where('sso_token_expires_at', '>', now())
        ->first();

    if (!$customer) {
        return redirect()->route('student.login')->with('error', 'Liên kết đã hết hạn hoặc không tồn tại.');
    }

    // Thiết lập session học viên
    session(['customer_id' => $customer->id]);

    // Hủy token ngay sau khi dùng (One-time use)
    $customer->update([
        'sso_token' => null,
        'sso_token_expires_at' => null
    ]);

    return redirect()->route('student.dashboard')->with('success', 'Đăng nhập thành công!');
}
```

### 2.3. Đăng nhập OTP qua Email
Khi người dùng nhập email tại giao diện login học viên:
1.  **Tạo OTP**: Hệ thống sinh số ngẫu nhiên 6 chữ số: `rand(100000, 999999)`.
2.  **Lưu vào Session**: Lưu email, mã OTP và thời gian hết hạn (10 phút) vào session.
3.  **Gửi Email**: Gửi email định dạng HTML chuyên nghiệp chứa mã OTP này.
4.  **Xác thực**: Học viên nhập đúng OTP sẽ được đăng nhập bằng cách đưa `customer_id` vào session.

---

## 3. Logic Vận hành Học tập & Tiến độ (LMS Logic)

### 3.1. Tính phần trăm tiến độ khóa học
Tiến độ của học viên trên khóa học được tính toán động dựa vào tỷ lệ giữa số bài học đã hoàn thành (`lesson_progress`) trên tổng số bài học của khóa học:

```php
protected function calculateProgressPercent(string $customerId, Course $course): int
{
    // Lấy ID tất cả các bài học trong khóa học
    $lessonIds = CourseLesson::whereIn('module_id', function ($query) use ($course) {
        $query->select('id')->from('course_modules')->where('course_id', $course->id);
    })->pluck('id')->toArray();

    $totalLessons = count($lessonIds);
    if ($totalLessons === 0) {
        return 0;
    }

    // Đếm số lượng bài giảng học viên đã bấm hoàn thành
    $completedCount = LessonProgress::where('customer_id', $customerId)
        ->whereIn('lesson_id', $lessonIds)
        ->count();

    return (int) round(($completedCount / $totalLessons) * 100);
}
```

### 3.2. Hoàn thành bài học và Đồng bộ tiến độ về CRM Timeline
Khi học viên bấm **"Hoàn thành bài học"** trong giao diện:
1.  Lưu trạng thái hoàn thành bài học vào bảng `lesson_progress`.
2.  Tính lại tổng tiến độ (%) của khóa học.
3.  Tạo bản ghi log hoạt động (Timeline) trên CRM để đội ngũ Support nhìn thấy tiến độ thực tế của học viên ngay lập tức.

---

## 4. Mô-đun Bài tập & Chứng nhận (Homework & Certificates)

### 4.1. Nộp bài tập (Homework Submission)
*   Học viên có thể nhập lời giải dạng văn bản, dán link Google Drive hoặc tải tệp trực tiếp lên hệ thống (dung lượng tối đa 10MB, định dạng: pdf, doc, zip, png, jpg...).
*   Bài tập sau khi nộp sẽ ở trạng thái `pending` cho đến khi Admin/Trainer duyệt qua màn hình Review.

### 4.2. Cấp chứng nhận tự động
Khi tiến độ học tập khóa học của học viên đạt **100%**, học viên có quyền xem và tải Chứng nhận hoàn thành:
*   Mã chứng chỉ được sinh ngẫu nhiên ở sự kiện `creating` của Eloquent Model:

```php
protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        if (empty($model->id)) {
            $model->id = 'RST-CERT-' . strtoupper(Str::random(10));
        }
    });
}
```

### 4.3. Xác thực chứng chỉ công khai (Public Verification)
Bất kỳ ai (nhà tuyển dụng, bạn bè) cũng có thể truy cập `/certificate/verify/{cert_id}` để kiểm tra chứng chỉ thật/giả. Endpoint này không yêu cầu đăng nhập.

---

## 5. Tích hợp Trình phát Video qua YouTube (YouTube Embed Integration)

Để tối ưu chi phí lưu trữ server, video bài giảng được upload lên YouTube dưới chế độ **Không công khai (Unlisted)**. Trên giao diện LMS, lập trình viên bóc tách URL YouTube động thành iframe nhúng:

```javascript
/**
 * Hàm JavaScript để trích xuất Video ID từ liên kết YouTube bất kỳ
 */
function getYouTubeId(url) {
    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
    const match = url.match(regExp);
    return (match && match[2].length === 11) ? match[2] : null;
}

// Định dạng URL nhúng an toàn, ẩn quảng cáo và gợi ý video khác:
// const embedUrl = `https://www.youtube.com/embed/${videoId}?rel=0&modestbranding=1`;
```

---

## 6. Hướng dẫn các bước áp dụng sang Dự án mới (Action Plan)

1.  **Chạy migrations**: Tạo các bảng liên kết theo cấu trúc ở Phần 1.
2.  **Copy các Models & Relationships**:
    *   `Customer.php` (Thêm SSO fields, relationship với `Enrollment`, `LessonProgress`, `HomeworkSubmission`, `Certificate`).
    *   `Course.php`, `CourseModule.php`, `CourseLesson.php`.
    *   `Enrollment.php`, `LessonProgress.php`, `HomeworkSubmission.php`, `Certificate.php`.
3.  **Tạo Middleware `StudentAuth`**: Đăng ký middleware trong `bootstrap/app.php` (Laravel 11) hoặc `Kernel.php` (Laravel 10 trở xuống).
4.  **Cài đặt các Controller**:
    *   `SsoController` để xử lý đăng nhập 1 chạm.
    *   `HomeController` (Hoặc AuthController mới) xử lý Login và gửi OTP.
    *   `StudentDashboardController` để xử lý giao diện Dashboard, Classroom học tập, bài tập, chứng chỉ.
5.  **Thiết kế View**: Tạo thư mục `resources/views/student/` gồm các file:
    *   `login.blade.php`: Giao diện đăng nhập nhận mã OTP.
    *   `dashboard.blade.php`: Trang tổng quan khóa học của học viên.
    *   `classroom.blade.php`: Giao diện học tập (Sidebar bên trái, Trình phát video & Bài tập bên phải).
    *   `certificate.blade.php`: Giao diện hiển thị Chứng nhận hoàn thành.

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Customer;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EnrollmentController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('courses')) {
                    abort(403, 'Bạn không có quyền quản lý Quyền học.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Display a listing of the enrollments.
     */
    public function index(Request $request)
    {
        $query = Enrollment::with(['customer', 'course'])->orderBy('created_at', 'desc');

        // Search filters
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->input('course_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $enrollments = $query->paginate(15)->withQueryString();
        $courses = Course::orderBy('name', 'asc')->get();

        return view('admin.enrollments.index', compact('enrollments', 'courses'));
    }

    /**
     * Show the form for creating a new enrollment.
     */
    public function create()
    {
        $courses = Course::where('status', 'active')->orderBy('name', 'asc')->get();
        return view('admin.enrollments.create', compact('courses'));
    }

    /**
     * Search customer by query (phone/name/email) for lookup.
     */
    public function searchCustomer(Request $request)
    {
        $q = $request->query('q');
        if (empty($q)) {
            return response()->json([]);
        }

        $cleanPhone = preg_replace('/[^0-9+]/', '', $q);
        if (str_starts_with($cleanPhone, '84') && strlen($cleanPhone) > 9) {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        }

        $query = Customer::query();
        if (preg_match('/^[0-9+\s().-]+$/', $q) && !empty($cleanPhone)) {
            $query->where('phone', 'like', "%{$cleanPhone}%");
        } else {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
        }

        $customers = $query->limit(10)->get(['id', 'name', 'phone', 'email']);

        return response()->json($customers);
    }

    /**
     * Store a newly created enrollment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'import_mode' => 'required|string|in:single,bulk',
            
            // Single mode fields
            'customer_ids' => 'nullable|array',
            'customer_ids.*' => 'exists:customers,id',
            'new_customers' => 'nullable|string', // JSON string containing array of new customer info
            
            // Bulk mode fields
            'pasted_data' => 'required_if:import_mode,bulk|nullable|string',
            
            // Common fields
            'course_id' => 'required|exists:courses,id',
            'access_starts_at' => 'nullable|date',
            'duration' => 'required|string|in:unlimited,1_month,3_months,6_months,12_months,custom',
            'access_ends_at' => 'nullable|required_if:duration,custom|date|after_or_equal:access_starts_at',
            'status' => 'required|string|in:active,revoked',
            'send_welcome_email' => 'nullable|string',
        ]);

        $newCustomersData = [];
        if ($request->filled('new_customers')) {
            $decoded = json_decode($request->input('new_customers'), true);
            if (is_array($decoded)) {
                $newCustomersData = $decoded;
            }
        }

        if ($validated['import_mode'] === 'single') {
            $customerIds = $request->input('customer_ids', []);
            if (empty($customerIds) && empty($newCustomersData)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['customer_ids' => 'Vui lòng chọn ít nhất một học viên hoặc thêm học viên mới.']);
            }
        }

        $startsAt = $request->filled('access_starts_at')
            ? \Carbon\Carbon::parse($request->input('access_starts_at'))
            : now();

        $endsAt = null;
        $duration = $request->input('duration', 'unlimited');
        switch ($duration) {
            case '1_month':
                $endsAt = (clone $startsAt)->addMonth();
                break;
            case '3_months':
                $endsAt = (clone $startsAt)->addMonths(3);
                break;
            case '6_months':
                $endsAt = (clone $startsAt)->addMonths(6);
                break;
            case '12_months':
                $endsAt = (clone $startsAt)->addMonths(12);
                break;
            case 'custom':
                $endsAt = $request->filled('access_ends_at')
                    ? \Carbon\Carbon::parse($request->input('access_ends_at'))
                    : null;
                break;
            case 'unlimited':
            default:
                $endsAt = null;
                break;
        }

        $course = Course::findOrFail($validated['course_id']);
        $status = $validated['status'];
        $sendWelcomeEmail = $request->has('send_welcome_email') && ($request->input('send_welcome_email') === '1' || $request->input('send_welcome_email') === 'on' || $request->input('send_welcome_email') === 'true');

        $sendWelcome = function (Customer $customer) use ($course, $sendWelcomeEmail) {
            if ($sendWelcomeEmail && !empty($customer->email)) {
                $subject = "[Lớp học trực tuyến] Thông tin tài khoản học tập của bạn";
                $htmlContent = "
                    <p>Chào <strong>{$customer->name}</strong>,</p>
                    <p>Bạn đã được cấp quyền học khóa học <strong>{$course->name}</strong> trên hệ thống LMS của chúng tôi.</p>
                    <p>Để bắt đầu học tập ngay lập tức mà không cần nhập mật khẩu, vui lòng bấm vào liên kết đăng nhập một chạm (SSO) dưới đây:</p>
                    <div style='text-align:center; margin: 25px 0;'>
                        <a href='[link_sso]' style='display:inline-block; padding: 12px 24px; background-color: #465fff; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;'>Đăng nhập học ngay</a>
                     </div>
                    <p>Liên kết này có hiệu lực trong vòng 7 ngày. Sau khi đăng nhập, bạn có thể tham gia lớp học và cập nhật thông tin cá nhân của mình.</p>
                    <p>Trân trọng,<br>Ban quản trị hệ thống.</p>
                ";

                try {
                    \App\Jobs\SendCampaignEmailJob::dispatch(
                        $customer->email,
                        $customer->name,
                        $subject,
                        $htmlContent,
                        ['welcome_manual'],
                        $customer->id,
                        null,
                        null,
                        'welcome'
                    );
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to dispatch welcome email: ' . $e->getMessage());
                }
            }
        };

        if ($validated['import_mode'] === 'bulk') {
            $pastedData = $validated['pasted_data'] ?? '';
            $rows = explode("\n", $pastedData);
            $importedCount = 0;

            foreach ($rows as $index => $rowStr) {
                if (empty(trim($rowStr))) {
                    continue;
                }

                // Split columns by tab, comma, or pipe
                $cols = [];
                if (strpos($rowStr, "\t") !== false) {
                    $cols = explode("\t", $rowStr);
                } elseif (strpos($rowStr, ",") !== false) {
                    $cols = explode(",", $rowStr);
                } elseif (strpos($rowStr, "|") !== false) {
                    $cols = explode("|", $rowStr);
                } else {
                    $cols = [trim($rowStr)];
                }

                // Skip header row if pasted
                if ($index === 0) {
                    $firstVal = strtolower(trim($cols[0] ?? ''));
                    if (in_array($firstVal, ['name', 'họ tên', 'hoten', 'ho ten', 'fullname', 'tên'])) {
                        continue;
                    }
                }

                $name = trim($cols[0] ?? '');
                $phoneStr = isset($cols[1]) ? trim($cols[1]) : '';
                $emailStr = isset($cols[2]) ? trim($cols[2]) : '';

                // Clean phone number
                $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneStr);
                if (str_starts_with($cleanPhone, '84') && strlen($cleanPhone) > 9) {
                    $cleanPhone = '0' . substr($cleanPhone, 2);
                }

                if (empty($cleanPhone)) {
                    continue;
                }

                if (empty($name)) {
                    $name = 'Học viên ' . $cleanPhone;
                }

                // Find or create customer
                $customer = Customer::where('phone', $cleanPhone)->first();
                if ($customer) {
                    $customer->update([
                        'name' => $name,
                        'email' => (!empty($emailStr) && filter_var($emailStr, FILTER_VALIDATE_EMAIL)) ? $emailStr : $customer->email,
                    ]);
                } else {
                    $customer = Customer::create([
                        'name' => $name,
                        'phone' => $cleanPhone,
                        'email' => (!empty($emailStr) && filter_var($emailStr, FILTER_VALIDATE_EMAIL)) ? $emailStr : null,
                        'source' => 'manual_enrollment',
                        'status' => 'active',
                    ]);
                }

                // Create or update enrollment
                Enrollment::updateOrCreate([
                    'customer_id' => $customer->id,
                    'course_id' => $course->id,
                ], [
                    'course_code' => $course->code,
                    'access_starts_at' => $startsAt,
                    'access_ends_at' => $endsAt,
                    'status' => $status,
                ]);

                // Send welcome email
                $sendWelcome($customer);

                $importedCount++;
            }

            return redirect()->route('admin.enrollments.index')
                ->with('success', "Đã ghi danh thành công {$importedCount} học viên vào khóa học {$course->name}.");
        } else {
            $customerIds = $request->input('customer_ids', []);
            $enrolledCount = 0;

            // 1. Process existing customers
            foreach ($customerIds as $id) {
                $customer = Customer::find($id);
                if ($customer) {
                    Enrollment::updateOrCreate([
                        'customer_id' => $customer->id,
                        'course_id' => $course->id,
                    ], [
                        'course_code' => $course->code,
                        'access_starts_at' => $startsAt,
                        'access_ends_at' => $endsAt,
                        'status' => $status,
                    ]);

                    $sendWelcome($customer);
                    $enrolledCount++;
                }
            }

            // 2. Process new customers created inline
            foreach ($newCustomersData as $newCust) {
                $phoneStr = trim($newCust['phone'] ?? '');
                $name = trim($newCust['name'] ?? '');
                $emailStr = trim($newCust['email'] ?? '');

                $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneStr);
                if (str_starts_with($cleanPhone, '84') && strlen($cleanPhone) > 9) {
                    $cleanPhone = '0' . substr($cleanPhone, 2);
                }

                if (empty($cleanPhone)) {
                    continue;
                }

                if (empty($name)) {
                    $name = 'Học viên ' . $cleanPhone;
                }

                // Find or create customer
                $customer = Customer::where('phone', $cleanPhone)->first();
                if ($customer) {
                    $customer->update([
                        'name' => $name,
                        'email' => (!empty($emailStr) && filter_var($emailStr, FILTER_VALIDATE_EMAIL)) ? $emailStr : $customer->email,
                    ]);
                } else {
                    $customer = Customer::create([
                        'name' => $name,
                        'phone' => $cleanPhone,
                        'email' => (!empty($emailStr) && filter_var($emailStr, FILTER_VALIDATE_EMAIL)) ? $emailStr : null,
                        'source' => 'manual_enrollment',
                        'status' => 'active',
                    ]);
                }

                Enrollment::updateOrCreate([
                    'customer_id' => $customer->id,
                    'course_id' => $course->id,
                ], [
                    'course_code' => $course->code,
                    'access_starts_at' => $startsAt,
                    'access_ends_at' => $endsAt,
                    'status' => $status,
                ]);

                $sendWelcome($customer);
                $enrolledCount++;
            }

            return redirect()->route('admin.enrollments.index')
                ->with('success', "Đã ghi danh thành công {$enrolledCount} học viên vào khóa học {$course->name}.");
        }
    }

    /**
     * Remove the specified enrollment from storage (Revoke permission).
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Đã thu hồi quyền học tập thành công.');
    }
}

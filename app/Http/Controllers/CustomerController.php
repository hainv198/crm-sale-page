<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CustomerController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('customers')) {
                    abort(403, 'Bạn không có quyền quản lý Khách hàng.');
                }
                return $next($request);
            }),
        ];
    }
    /**
     * Display a listing of the customers.
     */
    public function index(Request $request)
    {
        $query = Customer::orderBy('created_at', 'desc');

        // Search filters
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        // Submenu type filters
        if ($request->input('type') === 'course') {
            $query->has('enrollments');
        } elseif ($request->input('type') === 'landing') {
            $query->whereNotNull('first_landing_page_id');
        }

        $customers = $query->with([
            'enrollments.course.modules.lessons',
            'lessonProgress'
        ])->paginate(15)->withQueryString();

        foreach ($customers as $customer) {
            foreach ($customer->enrollments as $enrollment) {
                if (!$enrollment->course) {
                    $enrollment->progress_percent = 0;
                    continue;
                }

                $lessonIds = $enrollment->course->modules->flatMap(function ($module) {
                    return $module->lessons;
                })->pluck('id')->toArray();

                $total = count($lessonIds);
                if ($total === 0) {
                    $enrollment->progress_percent = 0;
                } else {
                    $completed = $customer->lessonProgress->whereIn('lesson_id', $lessonIds)->count();
                    $enrollment->progress_percent = (int) round(($completed / $total) * 100);
                }
            }
        }

        $sources = Customer::select('source')->distinct()->whereNotNull('source')->pluck('source');
        $courses = \App\Models\Course::orderBy('name', 'asc')->get();

        return view('admin.customers.index', compact('customers', 'sources', 'courses'));
    }

    /**
     * Search customer by query (phone/name) for lookup.
     */
    public function search(Request $request)
    {
        $q = $request->query('q');
        if (empty($q)) {
            $phone = $request->query('phone');
            if (!empty($phone)) {
                $q = $phone;
            } else {
                return response()->json([]);
            }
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
     * Export customers to Excel (CSV format).
     */
    public function export(Request $request)
    {
        $query = Customer::orderBy('created_at', 'desc');

        // Filter by course
        if ($request->filled('course_id')) {
            $courseId = $request->input('course_id');
            $query->whereHas('orders', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            });
        }

        // Filter by source
        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        $customers = $query->get();

        $fileName = 'danh-sach-khach-hang-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Họ tên', 'Số điện thoại', 'Email', 'Nguồn', 'Tổng chi tiêu (VND)', 'Trạng thái', 'Ngày tạo', 'Ghi chú'];

        $callback = function() use($customers, $columns) {
            $file = fopen('php://output', 'w');
            
            // Write UTF-8 BOM so Excel opens it with correct encoding
            fwrite($file, "\xEF\xBB\xBF");
            
            fputcsv($file, $columns);

            foreach ($customers as $customer) {
                $statusText = '';
                if ($customer->status === 'vip') {
                    $statusText = 'VIP';
                } elseif ($customer->status === 'active') {
                    $statusText = 'Hoạt động';
                } else {
                    $statusText = 'Blacklist';
                }

                fputcsv($file, [
                    $customer->name,
                    $customer->phone,
                    $customer->email ?: '',
                    $customer->source ?: 'Trực tiếp',
                    $customer->total_spent,
                    $statusText,
                    $customer->created_at->format('d/m/Y H:i:s'),
                    $customer->note ?: ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display the specified customer details.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'orders.course', 
            'orders.landingPage',
            'enrollments.course.modules.lessons',
            'certificates.course',
            'homeworkSubmissions.lesson.module.course',
            'lessonProgress'
        ]);

        foreach ($customer->enrollments as $enrollment) {
            if (!$enrollment->course) {
                $enrollment->progress_percent = 0;
                continue;
            }

            $lessonIds = $enrollment->course->modules->flatMap(function ($module) {
                return $module->lessons;
            })->pluck('id')->toArray();

            $total = count($lessonIds);
            if ($total === 0) {
                $enrollment->progress_percent = 0;
            } else {
                $completed = $customer->lessonProgress->whereIn('lesson_id', $lessonIds)->count();
                $enrollment->progress_percent = (int) round(($completed / $total) * 100);
            }
            
            // Map completed lessons for quick lookup
            $completedLessons = $customer->lessonProgress->keyBy('lesson_id');
            
            // Pre-calculate status for each lesson in the course
            foreach ($enrollment->course->modules as $module) {
                foreach ($module->lessons as $lesson) {
                    $progress = $completedLessons->get($lesson->id);
                    $lesson->is_completed = !is_null($progress);
                    $lesson->completed_at_formatted = $progress ? $progress->completed_at->format('d/m/Y H:i') : null;
                    
                    // Match homework submission
                    $homework = $customer->homeworkSubmissions->where('lesson_id', $lesson->id)->first();
                    $lesson->homework_status = $homework ? $homework->status : null;
                }
            }
        }

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Helper to calculate course completion progress.
     */
    protected function calculateProgressPercent($customerId, Course $course): int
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
     * Show the form for editing the customer details.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the customer in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|string|in:active,blacklisted,vip',
            'note' => 'nullable|string',
            'password' => 'nullable|string|min:4',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Thông tin khách hàng đã được cập nhật.');
    }

    /**
     * Remove the customer from storage.
     */
    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists() || $customer->enrollments()->exists()) {
            return redirect()->route('admin.customers.index')
                ->with('error', 'Không thể xóa khách hàng này vì đã có dữ liệu đơn hàng hoặc ghi danh khóa học liên quan.');
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Xóa khách hàng thành công.');
    }

    /**
     * Show the customer import page.
     */
    public function showImport()
    {
        return view('admin.customers.import');
    }

    /**
     * Handle customer import from CSV or pasted Excel text.
     */
    public function handleImport(Request $request)
    {
        $request->validate([
            'import_type' => 'required|string|in:csv,paste',
            'csv_file' => 'nullable|required_if:import_type,csv|file|mimes:csv,txt,xlsx,xls', // Allow standard text formats
            'pasted_data' => 'nullable|required_if:import_type,paste|string',
        ]);

        $importedCount = 0;
        $importType = $request->input('import_type');

        try {
            if ($importType === 'csv') {
                $file = $request->file('csv_file');
                $path = $file->getRealPath();
                
                if (($handle = fopen($path, 'r')) !== false) {
                    $isHeader = true;
                    
                    while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                        // Sometime CSV is separated by semicolon
                        if (count($row) === 1 && strpos($row[0], ';') !== false) {
                            $row = explode(';', $row[0]);
                        }

                        // Skip header row if it contains column labels (check if first col is name-like)
                        if ($isHeader) {
                            $isHeader = false;
                            $firstVal = strtolower(trim($row[0] ?? ''));
                            if (in_array($firstVal, ['name', 'họ tên', 'hoten', 'ho ten', 'fullname', 'tên'])) {
                                continue;
                            }
                        }

                        // Parse columns
                        $name = $row[0] ?? '';
                        $phone = $row[1] ?? '';
                        $email = $row[2] ?? '';
                        $source = $row[3] ?? 'excel_import';
                        $note = $row[4] ?? '';

                        if ($this->processCustomerImport($name, $phone, $email, $source, $note)) {
                            $importedCount++;
                        }
                    }
                    fclose($handle);
                }
            } else {
                // Paste option: Rows split by newline, cols split by Tab (\t)
                $pastedData = $request->input('pasted_data');
                $rows = explode("\n", $pastedData);
                
                foreach ($rows as $index => $rowStr) {
                    if (empty(trim($rowStr))) {
                        continue;
                    }
                    
                    $cols = explode("\t", $rowStr);
                    
                    // Skip header row if pasted
                    if ($index === 0) {
                        $firstVal = strtolower(trim($cols[0] ?? ''));
                        if (in_array($firstVal, ['name', 'họ tên', 'hoten', 'ho ten', 'fullname', 'tên'])) {
                            continue;
                        }
                    }

                    $name = $cols[0] ?? '';
                    $phone = $cols[1] ?? '';
                    $email = $cols[2] ?? '';
                    $source = $cols[3] ?? 'excel_import';
                    $note = $cols[4] ?? '';

                    if ($this->processCustomerImport($name, $phone, $email, $source, $note)) {
                        $importedCount++;
                    }
                }
            }

            return redirect()->route('admin.customers.index')
                ->with('success', "Đã nhập thành công {$importedCount} khách hàng vào hệ thống.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Đã có lỗi xảy ra khi xử lý file: ' . $e->getMessage()]);
        }
    }

    /**
     * Process and save imported customer data.
     */
    protected function processCustomerImport($name, $phone, $email, $source, $note): bool
    {
        // Clean phone number (keep only digits and optionally +)
        $phone = preg_replace('/[^0-9+]/', '', trim($phone));

        if (empty($phone)) {
            return false;
        }

        // Standardize format (+84 or 0...)
        if (str_starts_with($phone, '84') && strlen($phone) > 9) {
            $phone = '0' . substr($phone, 2);
        }

        $customer = Customer::firstOrNew(['phone' => $phone]);
        
        $customer->name = trim($name) ?: ($customer->name ?: 'Học viên nhập tay');
        
        if (!empty($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $customer->email = trim($email);
        }
        
        $customer->source = trim($source) ?: ($customer->source ?: 'excel_import');
        
        if (!empty(trim($note))) {
            $customer->note = trim(($customer->note ? $customer->note . "\n" : "") . "[Import] " . trim($note));
        }

        $customer->save();
        return true;
    }

    /**
     * Bulk delete customers.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một khách hàng để xóa.');
        }

        $deletedCount = 0;
        $skippedCount = 0;

        $customers = Customer::whereIn('id', $ids)->get();

        foreach ($customers as $customer) {
            if ($customer->orders()->exists() || $customer->enrollments()->exists()) {
                $skippedCount++;
                continue;
            }
            $customer->delete();
            $deletedCount++;
        }

        $message = "Đã xóa thành công {$deletedCount} khách hàng.";
        if ($skippedCount > 0) {
            $message .= " Bỏ qua {$skippedCount} khách hàng vì đã có đơn hàng hoặc học viên đăng ký học.";
            return redirect()->route('admin.customers.index')->with('error', $message);
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }
}

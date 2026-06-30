@extends('layouts.app', ['title' => 'Chi tiết Khách hàng: ' . $customer->name])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại danh sách
        </a>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
                Khách hàng: {{ $customer->name }}
            </h1>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.orders.index', ['customer_id' => $customer->id]) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tạo đơn hàng mới
                </a>
                <a href="{{ route('admin.customers.edit', $customer) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-lg transition dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 dark:hover:bg-gray-700">
                    Sửa thông tin
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <!-- Profile Card -->
        <div class="lg:col-span-4 bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
            <div class="flex flex-col items-center text-center pb-6 border-b border-gray-100 dark:border-gray-800/60">
                <div class="flex items-center justify-center w-20 h-20 overflow-hidden rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-extrabold text-2xl mb-4">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $customer->name }}</h3>
                <span class="text-xs text-gray-500 mt-1">Nguồn: {{ ucfirst($customer->source ?: 'Trực tiếp') }}</span>
            </div>

            <div class="py-6 space-y-4 text-sm">
                <div>
                    <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider">Số điện thoại</span>
                    <span class="block text-gray-800 dark:text-white mt-1 font-medium">{{ $customer->phone }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider">Email</span>
                    <span class="block text-gray-800 dark:text-white mt-1 font-medium">{{ $customer->email ?: 'Chưa cập nhật' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider">Trạng thái</span>
                    <div class="mt-1">
                        @if($customer->status === 'vip')
                            <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">VIP</span>
                        @elseif($customer->status === 'active')
                            <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Hoạt động</span>
                        @else
                            <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">Blacklisted</span>
                        @endif
                    </div>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider">Tổng chi tiêu</span>
                    <span class="block text-brand-500 font-bold text-lg mt-1">{{ number_format($customer->total_spent, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>

        <!-- Notes / Interaction Log -->
        <div class="lg:col-span-8 bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6 flex flex-col justify-between">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800/60 pb-3">Ghi chú & CSKH</h3>
            
            <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="flex-1 flex flex-col justify-between">
                @csrf
                @method('PUT')
                <!-- Hidden inputs for validation requirements of update method -->
                <input type="hidden" name="name" value="{{ $customer->name }}">
                <input type="hidden" name="phone" value="{{ $customer->phone }}">
                <input type="hidden" name="email" value="{{ $customer->email }}">
                <input type="hidden" name="status" value="{{ $customer->status }}">

                <div class="mb-4">
                    <label for="note" class="block mb-2 text-xs text-gray-400 font-semibold uppercase">Nội dung ghi chú</label>
                    <textarea name="note" id="note" rows="8" placeholder="Ghi chú lịch sử chăm sóc khách hàng, yêu cầu hỗ trợ..."
                        class="w-full px-4 py-3 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">{{ $customer->note }}</textarea>
                </div>
                
                <div class="text-right">
                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition">
                        Lưu ghi chú
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Purchase History Section -->
    <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
        <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-100 dark:border-gray-800/60 pb-3">
            Lịch sử mua hàng ({{ $customer->orders->count() }} đơn hàng)
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800">
                        <th class="py-3">Mã đơn hàng</th>
                        <th class="py-3">Sản phẩm / Khóa học</th>
                        <th class="py-3">Landing Page nguồn</th>
                        <th class="py-3">Số tiền</th>
                        <th class="py-3">Trạng thái</th>
                        <th class="py-3 text-right">Ngày mua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm font-medium">
                    @forelse($customer->orders as $order)
                        <tr>
                            <td class="py-4 font-mono">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-500 hover:underline">
                                    {{ $order->order_code }}
                                </a>
                            </td>
                            <td class="py-4 text-gray-800 dark:text-gray-200">
                                {{ $order->course?->name ?? 'Khóa học đã bị xóa' }}
                            </td>
                            <td class="py-4 text-gray-500">
                                @if($order->landingPage)
                                    <a href="{{ route('admin.landing-pages.report', $order->landingPage) }}" class="hover:text-brand-500 underline">
                                        {{ $order->landingPage->title }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-4 text-gray-800 dark:text-gray-200 font-bold">
                                {{ number_format($order->final_amount, 0, ',', '.') }}đ
                            </td>
                            <td class="py-4">
                                @if($order->status === 'paid' || $order->status === 'success')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400 border border-green-200/50">Đã thanh toán</span>
                                @elseif($order->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200/50">Chờ thanh toán</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-50 text-gray-650 dark:bg-gray-800 dark:text-gray-400 border border-gray-200/50">Đã hủy</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-error-50 text-error-700 dark:bg-error-500/10 dark:text-error-400 border border-error-200/50">{{ $order->status }}</span>
                                @endif
                            </td>
                            <td class="py-4 text-right text-gray-500">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                Khách hàng chưa có lịch sử mua hàng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LMS Learning Information Section -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Progress and Certificates (Left Side - 4 Columns) -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Learning Progress Card -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800/60 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Tiến độ học tập
                </h3>
                
                <div class="space-y-4">
                    @forelse($customer->enrollments as $enrollment)
                        <div class="p-4 rounded-lg bg-gray-50 dark:bg-white/[0.02] border border-gray-100 dark:border-gray-800/40 hover:border-brand-500/30 transition-all duration-300">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-bold text-gray-800 dark:text-gray-200 truncate max-w-[180px]">{{ $enrollment->course?->name ?? 'Khóa học đã bị xóa' }}</span>
                                <span class="text-xs font-semibold text-brand-500 bg-brand-500/10 px-2 py-0.5 rounded-full">{{ $enrollment->progress_percent }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mb-3">
                                <div class="bg-brand-500 h-2 rounded-full transition-all duration-500" style="width: {{ $enrollment->progress_percent }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-gray-550 dark:text-gray-400">
                                <span>Hạn học: {{ $enrollment->access_ends_at ? $enrollment->access_ends_at->format('d/m/Y') : 'Vĩnh viễn' }}</span>
                                @if($enrollment->status === 'active')
                                    <span class="text-[10px] font-bold text-success-700 bg-success-50 dark:bg-success-500/15 dark:text-success-400 px-1.5 py-0.5 rounded">Đang học</span>
                                @else
                                    <span class="text-[10px] font-bold text-gray-700 bg-gray-50 dark:bg-gray-500/15 dark:text-gray-400 px-1.5 py-0.5 rounded">Bị thu hồi</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Khách hàng chưa đăng ký khóa học nào.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Certificates Card -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800/60 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                    Chứng chỉ tốt nghiệp
                </h3>
                
                <div class="space-y-3">
                    @forelse($customer->certificates as $cert)
                        <div class="p-3.5 rounded-lg bg-amber-500/5 border border-amber-500/10 flex items-center justify-between hover:border-amber-500/30 transition-all duration-300">
                            <div class="min-w-0">
                                <span class="block font-bold text-gray-800 dark:text-gray-200 text-xs truncate">{{ $cert->course?->name ?? 'Khóa học đã bị xóa' }}</span>
                                <span class="block text-[10px] text-gray-500 mt-0.5 font-mono">Mã: {{ $cert->id }}</span>
                            </div>
                            <a href="{{ route('certificate.verify', $cert->id) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 hover:text-amber-700 transition dark:text-amber-400 dark:hover:text-amber-300 cursor-pointer">
                                Xem
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    @empty
                        <div class="py-6 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Học viên chưa được cấp chứng chỉ nào.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Homework Submissions (Right Side - 8 Columns) -->
        <div class="lg:col-span-8 bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-100 dark:border-gray-800/60 pb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Lịch sử bài tập
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800">
                            <th class="py-3">Bài học / Khóa học</th>
                            <th class="py-3">Ngày nộp</th>
                            <th class="py-3">Trạng thái</th>
                            <th class="py-3">Phản hồi của GV</th>
                            <th class="py-3 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm font-medium">
                        @forelse($customer->homeworkSubmissions as $submission)
                            <tr>
                                <td class="py-4">
                                    <span class="block text-gray-800 dark:text-gray-200">{{ $submission->lesson?->title ?? 'Bài học đã bị xóa' }}</span>
                                    <span class="block text-[11px] text-gray-400 mt-0.5">{{ $submission->lesson?->module?->course?->name ?? 'Khóa học đã bị xóa' }}</span>
                                    @if($submission->solution_text)
                                        <span class="block text-[11px] text-gray-500 mt-1 italic truncate max-w-[250px]" title="{{ $submission->solution_text }}">Bài làm: "{{ $submission->solution_text }}"</span>
                                    @endif
                                </td>
                                <td class="py-4 text-gray-550 dark:text-gray-400 text-xs">
                                    {{ $submission->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-4">
                                    @if($submission->status === 'approved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400 border border-green-200/50">Đã duyệt</span>
                                    @elseif($submission->status === 'rejected')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200/50">Từ chối</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200/50">Chờ duyệt</span>
                                    @endif
                                </td>
                                <td class="py-4 text-xs max-w-[200px] truncate text-gray-650 dark:text-gray-400 font-normal" title="{{ $submission->feedback }}">
                                    {{ $submission->feedback ?: '-' }}
                                </td>
                                <td class="py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($submission->attachment_path)
                                            <a href="{{ Storage::url($submission->attachment_path) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:underline cursor-pointer" title="Tải file bài làm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.homework.show', $submission) }}" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:underline cursor-pointer">
                                            Chi tiết
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">
                                    Học viên chưa nộp bài tập nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detailed Learning Pathway Section -->
    @if($customer->enrollments->count() > 0)
        <div class="mt-6 bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-100 dark:border-gray-800/60 pb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A2 2 0 013 15.487V7.072a2 2 0 011.238-1.84l5-2a2 2 0 011.524 0l5 2A2 2 0 0117 7.072v8.415a2 2 0 01-1.238 1.84L10 20a2 2 0 01-1 0z" />
                </svg>
                Lộ trình và Tiến trình bài học chi tiết
            </h3>

            <div class="space-y-8">
                @foreach($customer->enrollments as $enrollment)
                    @if($enrollment->course)
                        <div class="p-5 bg-gray-50 dark:bg-white/[0.02] border border-gray-150 dark:border-gray-850 rounded-xl">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 dark:border-gray-800 pb-4 mb-4 gap-4">
                                <div>
                                    <h4 class="font-extrabold text-base text-gray-800 dark:text-white">{{ $enrollment->course->name }}</h4>
                                    <p class="text-xs text-gray-400 mt-1">Mã khóa học: <span class="font-mono">{{ $enrollment->course->code }}</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-brand-500 bg-brand-500/10 px-3 py-1 rounded-full">Đã học: {{ $enrollment->progress_percent }}%</span>
                                </div>
                            </div>

                            <!-- Modules Accordion -->
                            <div class="space-y-4">
                                @forelse($enrollment->course->modules as $modIndex => $module)
                                    <div class="border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden bg-white dark:bg-slate-900/20">
                                        <div class="px-4 py-3 bg-gray-100 dark:bg-white/[0.02] border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                                            <h5 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                                Mô-đun {{ $modIndex + 1 }}: {{ $module->title }}
                                            </h5>
                                        </div>
                                        <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                            @forelse($module->lessons as $lesson)
                                                <div class="px-4 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between text-sm gap-2">
                                                    <div class="flex items-start gap-3">
                                                        <!-- Status Icon -->
                                                        <div class="mt-0.5">
                                                            @if($lesson->is_completed)
                                                                <span class="text-green-500" title="Đã hoàn thành">
                                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                    </svg>
                                                                </span>
                                                            @else
                                                                <span class="text-gray-300 dark:text-gray-700" title="Chưa học">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <circle cx="12" cy="12" r="10" stroke-width="2.5"></circle>
                                                                    </svg>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $lesson->title }}</span>
                                                            @if($lesson->is_completed && $lesson->completed_at_formatted)
                                                                <span class="block text-[10px] text-gray-400 mt-0.5">Ngày hoàn thành: {{ $lesson->completed_at_formatted }}</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Homework status badge -->
                                                    @if($lesson->homework_requirement)
                                                        <div class="flex items-center gap-2 self-start sm:self-center pl-7 sm:pl-0">
                                                            <span class="text-[10px] text-gray-400 font-medium">Bài tập:</span>
                                                            @if($lesson->homework_status === 'approved')
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-green-50 text-green-700 border border-green-200/50 dark:bg-green-500/10 dark:text-green-400">Đạt</span>
                                                            @elseif($lesson->homework_status === 'rejected')
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-red-50 text-red-700 border border-red-200/50 dark:bg-red-500/10 dark:text-red-400">Cần sửa</span>
                                                            @elseif($lesson->homework_status === 'pending')
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200/50 dark:bg-amber-500/10 dark:text-amber-400">Chờ duyệt</span>
                                                            @else
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-gray-50 text-gray-500 border border-gray-200/50 dark:bg-gray-800 dark:text-gray-400">Chưa nộp</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @empty
                                                <div class="px-4 py-3 text-center text-xs text-gray-400">Không có bài giảng nào.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-6 text-gray-450 text-xs">Chưa có đề cương bài giảng nào được cấu hình cho khóa học này.</div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

@endsection

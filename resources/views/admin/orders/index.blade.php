@extends('layouts.app', ['title' => 'Quản lý Đơn hàng'])

@section('content')
<div x-data="{ 
    showCreateModal: {{ ($errors->any() && old('order_modal_open')) || $prefilledCustomer ? 'true' : 'false' }},
    courses: {{ $activeCourses->toJson() }},
    selectedCourseId: '{{ old('course_id') }}',
    selectedOptionId: '{{ old('course_option_id') }}',
    amount: {{ old('amount', 0) }},
    discountAmount: {{ old('discount_amount', 0) }},
    finalAmount: {{ old('final_amount', 0) }},
    selectedIds: [],
    allChecked: false,
    toggleAll() {
        if (this.allChecked) {
            this.selectedIds = [@foreach($orders as $order) '{{ $order->id }}', @endforeach];
        } else {
            this.selectedIds = [];
        }
    },
    updateSelectAll() {
        const total = {{ $orders->count() }};
        this.allChecked = this.selectedIds.length === total && total > 0;
    },
    
    onCourseChange() {
        this.selectedOptionId = '';
        const course = this.courses.find(c => c.id == this.selectedCourseId);
        if (course) {
            this.amount = parseFloat(course.price);
            this.finalAmount = course.sale_price ? parseFloat(course.sale_price) : parseFloat(course.price);
            this.discountAmount = this.amount - this.finalAmount;
        } else {
            this.amount = 0;
            this.finalAmount = 0;
            this.discountAmount = 0;
        }
    },
    
    onOptionChange() {
        const course = this.courses.find(c => c.id == this.selectedCourseId);
        if (course) {
            const option = course.options.find(o => o.id == this.selectedOptionId);
            if (option) {
                this.amount = parseFloat(option.price);
                this.finalAmount = option.sale_price ? parseFloat(option.sale_price) : parseFloat(option.price);
                this.discountAmount = this.amount - this.finalAmount;
            } else {
                this.onCourseChange();
            }
        }
    },
    
    recalculateDiscount() {
        this.discountAmount = this.amount - this.finalAmount;
    }
}" x-init="if(selectedCourseId) { onCourseChange(); if(selectedOptionId) { onOptionChange(); } }">
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Đơn hàng" />
        <div>
            <button type="button" @click="showCreateModal = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Tạo đơn hàng mới
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters Section -->
    <div class="p-4 mb-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <!-- Search -->
            <div class="flex-1 min-w-[280px] relative">
                <input type="text" name="search" id="search" placeholder="Tìm kiếm mã đơn, khách hàng, số điện thoại..." value="{{ request('search') }}"
                    class="w-full h-10 pl-10 pr-4 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Order Status -->
            <div class="w-full sm:w-44">
                <select name="status" id="status" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                    <option value="">-- Trạng thái đơn --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Đã thanh toán (Paid)</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Thành công</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Lỗi (Failed)</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Quá hạn</option>
                </select>
            </div>

            <!-- Course / Product -->
            <div class="w-full sm:w-56">
                <select name="course_id" id="course_id" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                    <option value="">-- Chọn Khóa học / SP --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial h-10 px-5 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition duration-200 whitespace-nowrap">
                    Lọc
                </button>
                @if(request()->anyFilled(['search', 'status', 'course_id']))
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-center h-10 px-3 text-xs font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <!-- Bulk Actions Bar -->
        <div x-show="selectedIds.length > 0" class="m-4 p-4 rounded-xl bg-brand-50 border border-brand-200 dark:bg-brand-500/10 dark:border-brand-500/20 flex flex-wrap items-center justify-between gap-4 transition-all shadow-sm" style="display: none;">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span class="text-sm font-semibold text-brand-800 dark:text-brand-400">
                    Đã chọn <span x-text="selectedIds.length" class="underline font-bold"></span> đơn hàng
                </span>
            </div>
            <div class="flex items-center gap-3">
                <!-- Bulk Approve Form -->
                <form action="{{ route('admin.orders.bulk-approve') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn duyệt thanh toán thủ công cho các đơn hàng đã chọn?')" class="m-0">
                    @csrf
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-success-500 hover:bg-success-600 rounded-lg shadow-md transition cursor-pointer inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Duyệt thanh toán
                    </button>
                </form>

                <!-- Bulk Delete Form -->
                <form action="{{ route('admin.orders.bulk-delete') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa các đơn hàng đã chọn?')" class="m-0">
                    @csrf
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition cursor-pointer inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Xóa đã chọn
                    </button>
                </form>
            </div>
        </div>

        <div class="max-w-full overflow-x-auto custom-scrollbar pb-40">
            <table class="w-full min-w-[1000px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6 w-10">
                            <input type="checkbox" x-model="allChecked" @change="toggleAll()" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 h-4 w-4">
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Mã đơn hàng</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Khách hàng</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Khóa học / Sản phẩm</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Số tiền</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Trạng thái</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thanh toán</p>
                        </th>
                        <th class="px-5 py-3 text-right sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Hành động</p>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($orders as $order)
                        <tr class="transition duration-150" :class="selectedIds.includes('{{ $order->id }}') ? 'bg-brand-50/30 dark:bg-brand-500/5' : ''">
                            <td class="px-5 py-4 sm:px-6 w-10">
                                <input type="checkbox" :value="'{{ $order->id }}'" x-model="selectedIds" @change="updateSelectAll()" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 h-4 w-4">
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-brand-500 hover:underline">
                                    {{ $order->order_code }}
                                </a>
                                <span class="block text-gray-550 text-[11px] dark:text-gray-400 mt-1">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($order->customer)
                                    <a href="{{ route('admin.customers.show', $order->customer) }}" class="block font-semibold text-gray-850 hover:text-brand-500 text-theme-sm dark:text-white/90">
                                        {{ $order->customer->name }}
                                    </a>
                                    <span class="block text-gray-500 text-theme-xs dark:text-gray-400">{{ $order->customer->phone }}</span>
                                @else
                                    <span class="block text-red-500 text-theme-sm font-semibold">Khách hàng đã bị xóa</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <span class="block text-gray-850 font-medium text-theme-sm dark:text-white/90">{{ $order->course?->name ?? 'Khóa học đã bị xóa' }}</span>
                                <span class="block text-gray-500 text-theme-xs dark:text-gray-400">Loại: {{ ucfirst($order->product_type) }}</span>
                            </td>
                            <td class="px-5 py-4 sm:px-6 font-semibold text-gray-800 text-theme-sm dark:text-white/90">
                                {{ number_format($order->final_amount, 0, ',', '.') }}đ
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @switch($order->status)
                                    @case('paid')
                                    @case('success')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Thành công</span>
                                        @break
                                    @case('pending')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">Chờ duyệt</span>
                                        @break
                                    @case('cancelled')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-gray-100 text-gray-650 dark:bg-gray-800 dark:text-gray-400">Đã hủy</span>
                                        @break
                                    @default
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">{{ ucfirst($order->status) }}</span>
                                @endswitch
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($order->payment_status === 'paid')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-green-50 text-green-700 dark:bg-green-500/15 dark:text-green-400">Đã thu</span>
                                @elseif($order->payment_status === 'partial')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-blue-50 text-blue-755 dark:bg-blue-500/15 dark:text-blue-400">Thu một phần</span>
                                @else
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">Chưa thu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <div class="relative inline-block text-left" x-data="{ open: false }">
                                    <!-- Trigger button -->
                                    <button @click="open = !open" @click.outside="open = false" class="text-gray-500 hover:text-gray-750 dark:text-gray-400 dark:hover:text-gray-300 p-1.5 rounded-lg bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM18 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </button>

                                    <!-- Dropdown body -->
                                    <div x-show="open" 
                                         x-transition:enter="transition ease-out duration-100" 
                                         x-transition:enter-start="transform opacity-0 scale-95" 
                                         x-transition:enter-end="transform opacity-100 scale-100" 
                                         x-transition:leave="transition ease-in duration-75" 
                                         x-transition:leave-start="transform opacity-100 scale-100" 
                                         x-transition:leave-end="transform opacity-0 scale-95" 
                                         class="absolute right-0 mt-2 w-52 origin-top-right rounded-xl bg-white dark:bg-gray-900 border border-gray-150 dark:border-gray-800 shadow-lg z-50 divide-y divide-gray-100 dark:divide-gray-800" 
                                         style="display: none;">
                                        
                                        <div class="py-1">
                                            <!-- Show -->
                                            <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left font-normal">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Xem chi tiết
                                            </a>
                                            
                                            <!-- Edit -->
                                            <a href="{{ route('admin.orders.edit', $order) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left font-normal">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Chỉnh sửa
                                            </a>
                                        </div>

                                        @if($order->status === 'pending')
                                            <div class="py-1">
                                                <!-- Approve -->
                                                <button type="button" @click="open = false; $dispatch('open-approve-modal', { url: '{{ route('admin.orders.approve', $order) }}', code: '{{ $order->order_code }}' })" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-green-600 hover:bg-green-50/50 dark:text-green-400 dark:hover:bg-green-950/20 text-left bg-transparent border-0 cursor-pointer font-normal">
                                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Duyệt thanh toán
                                                </button>
                                            </div>
                                        @endif

                                        <div class="py-1">
                                            <!-- Delete -->
                                            <button type="button" @click="open = false; $dispatch('open-delete-modal', { url: '{{ route('admin.orders.destroy', $order) }}', code: '{{ $order->order_code }}' })" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50/50 dark:text-red-400 dark:hover:bg-red-950/20 text-left bg-transparent border-0 cursor-pointer font-normal">
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Xóa đơn hàng
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Không tìm thấy đơn hàng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Reusable Delete Confirm Modal -->
    <div x-data="{ 
        open: false, 
        actionUrl: '', 
        orderCode: '',
        confirmDelete(url, code) {
            this.actionUrl = url;
            this.orderCode = code;
            this.open = true;
        }
    }" 
    @open-delete-modal.window="confirmDelete($event.detail.url, $event.detail.code)"
    class="relative z-[99999]" x-show="open" style="display: none;">
        <!-- Background overlay -->
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal panel -->
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 border border-gray-100 dark:border-gray-800">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white" id="modal-title">Xác nhận xóa</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Bạn có chắc chắn muốn xóa đơn hàng <strong class="text-gray-950 dark:text-white" x-text="orderCode"></strong> không? Hành động này không thể hoàn tác.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse gap-3">
                        <form :action="actionUrl" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition duration-200">
                                Xóa ngay
                            </button>
                        </form>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition duration-200">
                            Hủy bỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Approve Confirm Modal -->
    <div x-data="{ 
        open: false, 
        actionUrl: '', 
        orderCode: '',
        confirmApprove(url, code) {
            this.actionUrl = url;
            this.orderCode = code;
            this.open = true;
        }
    }" 
    @open-approve-modal.window="confirmApprove($event.detail.url, $event.detail.code)"
    class="relative z-[99999]" x-show="open" style="display: none;">
        <!-- Background overlay -->
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal panel -->
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 border border-gray-100 dark:border-gray-800">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-50 dark:bg-green-500/10 text-green-600 dark:text-green-400 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white" id="modal-title">Duyệt thanh toán đơn hàng</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Bạn xác nhận chuyển khoản cho đơn hàng <strong class="text-gray-950 dark:text-white" x-text="orderCode"></strong> đã thực nhận thành công?
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse gap-3">
                        <form :action="actionUrl" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 transition duration-200">
                                Xác nhận
                            </button>
                        </form>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition duration-200">
                            Hủy bỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Order Modal (Popup) -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-[99999] flex items-center justify-center p-4 overflow-y-auto" 
         style="display: none;">
        
        <!-- Backdrop -->
        <div x-show="showCreateModal" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showCreateModal = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
             style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>

        <!-- Modal Content Wrapper -->
        <div x-show="showCreateModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-[24px] bg-white dark:bg-gray-950 shadow-2xl transition-all w-full max-w-4xl border border-gray-150 dark:border-gray-800 flex flex-col p-6 text-left">
            
            <!-- Header -->
            <div class="flex items-center justify-between mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tạo đơn hàng thủ công
                </h3>
                <button type="button" @click="showCreateModal = false" class="text-gray-400 hover:text-gray-550 dark:hover:text-gray-300 transition p-1 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-4 overflow-y-auto max-h-[75vh] pr-2">
                @csrf
                <input type="hidden" name="order_modal_open" value="1">
                
                @if ($errors->any())
                    <div class="p-3 text-xs text-error-750 bg-error-50 border border-error-200 rounded-lg dark:bg-error-500/15 dark:text-error-450 dark:border-error-500/20">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Block: Customer Information -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-1 uppercase tracking-wider">
                            Thông tin khách hàng
                        </h4>

                        <!-- Quick search customer -->
                        <div class="relative pb-1" x-data="{
                            searchQuery: '',
                            searchResults: [],
                            showDropdown: false,
                            loading: false,
                            
                            searchCustomers() {
                                if (this.searchQuery.trim().length < 2) {
                                    this.searchResults = [];
                                    return;
                                }
                                this.loading = true;
                                fetch(`/admin/customers/search?q=${encodeURIComponent(this.searchQuery)}`)
                                    .then(res => res.json())
                                    .then(data => {
                                        this.searchResults = data;
                                        this.showDropdown = true;
                                        this.loading = false;
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        this.loading = false;
                                    });
                            },
                            
                            selectCustomer(cust) {
                                document.getElementById('modal_customer_name').value = cust.name;
                                document.getElementById('modal_customer_phone').value = cust.phone;
                                document.getElementById('modal_customer_email').value = cust.email || '';
                                
                                this.searchQuery = '';
                                this.searchResults = [];
                                this.showDropdown = false;
                            }
                        }">
                            <label class="block mb-1 text-[11px] font-semibold text-brand-500 dark:text-brand-400">Tìm kiếm nhanh khách hàng cũ</label>
                            <div class="relative">
                                <input type="text" x-model="searchQuery" @input.debounce.300ms="searchCustomers()" @focus="if(searchResults.length > 0) showDropdown = true" @click.outside="showDropdown = false" placeholder="Nhập tên hoặc số điện thoại..."
                                    class="w-full h-9 px-3 pr-8 text-xs bg-transparent border border-brand-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-brand-500">
                                    <template x-if="loading">
                                        <svg class="animate-spin h-3.5 w-3.5 text-brand-500" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                    </template>
                                    <template x-if="!loading">
                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </template>
                                </div>
                            </div>
                            
                            <div x-show="showDropdown && searchResults.length > 0" class="absolute left-0 right-0 mt-1 bg-white dark:bg-gray-900 border border-gray-150 dark:border-gray-800 rounded-lg shadow-lg z-50 max-h-48 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800" style="display: none;">
                                <template x-for="cust in searchResults" :key="cust.id">
                                    <button type="button" @click="selectCustomer(cust)" class="w-full px-3 py-2 text-left text-xs hover:bg-gray-50 dark:hover:bg-gray-800 transition flex flex-col gap-0.5 border-0 bg-transparent cursor-pointer">
                                        <span class="font-bold text-gray-800 dark:text-white" x-text="cust.name"></span>
                                        <span class="text-gray-500 dark:text-gray-400 font-mono text-[10px]" x-text="cust.phone"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label for="modal_customer_name" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Họ và tên khách hàng *</label>
                            <input type="text" name="customer_name" id="modal_customer_name" value="{{ old('customer_name', $prefilledCustomer?->name) }}" required placeholder="Ví dụ: Nguyễn Văn A"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                        </div>

                        <div>
                            <label for="modal_customer_phone" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Số điện thoại *</label>
                            <input type="text" name="customer_phone" id="modal_customer_phone" value="{{ old('customer_phone', $prefilledCustomer?->phone) }}" required placeholder="Ví dụ: 0987654321"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                        </div>

                        <div>
                            <label for="modal_customer_email" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Địa chỉ Email (Tùy chọn)</label>
                            <input type="email" name="customer_email" id="modal_customer_email" value="{{ old('customer_email', $prefilledCustomer?->email) }}" placeholder="Ví dụ: email@gmail.com"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                        </div>
                    </div>

                    <!-- Right Block: Course / Product Selection -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-1 uppercase tracking-wider">
                            Sản phẩm đăng ký
                        </h4>

                        <div>
                            <label for="modal_course_id" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Chọn Khóa học / Sản phẩm *</label>
                            <select name="course_id" id="modal_course_id" required x-model="selectedCourseId" @change="onCourseChange()"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="">-- Chọn khóa học --</option>
                                <template x-for="c in courses" :key="c.id">
                                    <option :value="c.id" x-text="c.name"></option>
                                </template>
                            </select>
                        </div>

                        <div x-show="selectedCourseId && courses.find(c => c.id == selectedCourseId)?.options?.length > 0">
                            <label for="modal_course_option_id" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Gói tùy chọn / Option</label>
                            <select name="course_option_id" id="modal_course_option_id" x-model="selectedOptionId" @change="onOptionChange()"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="">-- Mặc định --</option>
                                <template x-for="o in (courses.find(c => c.id == selectedCourseId)?.options || [])" :key="o.id">
                                    <option :value="o.id" x-text="o.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Payment -->
                <div class="space-y-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <h4 class="text-xs font-bold text-gray-800 dark:text-white">Thanh toán & Giá trị đơn</h4>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="modal_amount" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Giá gốc đơn hàng *</label>
                            <input type="number" name="amount" id="modal_amount" x-model.number="amount" @input="recalculateDiscount()" required min="0" step="any"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                        </div>

                        <div>
                            <label for="modal_discount_amount" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Giảm giá (Tự tính)</label>
                            <input type="number" name="discount_amount" id="modal_discount_amount" x-model.number="discountAmount" readonly
                                class="w-full h-10 px-3 text-xs bg-gray-50 border border-gray-200 rounded-lg dark:border-gray-800 dark:text-gray-400 dark:bg-gray-900 focus:outline-none">
                        </div>

                        <div>
                            <label for="modal_final_amount" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Thực thu từ khách *</label>
                            <input type="number" name="final_amount" id="modal_final_amount" x-model.number="finalAmount" @input="recalculateDiscount()" required min="0" step="any"
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-bold text-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="modal_status" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Trạng thái đơn hàng *</label>
                            <select name="status" id="modal_status" required
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="paid">Đã thanh toán (Paid)</option>
                                <option value="pending">Chờ thanh toán (Pending)</option>
                                <option value="success">Thành công (Success)</option>
                                <option value="cancelled">Đã hủy (Cancelled)</option>
                            </select>
                        </div>

                        <div>
                            <label for="modal_payment_status" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Trạng thái thu tiền *</label>
                            <select name="payment_status" id="modal_payment_status" required
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="paid">Đã thu đủ (Paid)</option>
                                <option value="pending">Chưa thu tiền (Pending)</option>
                                <option value="partial">Thu một phần (Partial)</option>
                            </select>
                        </div>

                        <div>
                            <label for="modal_payment_method" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Phương thức thanh toán *</label>
                            <select name="payment_method" id="modal_payment_method" required
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="direct_sale">Tiền mặt / Trực tiếp</option>
                                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                <option value="free">Miễn phí (0đ)</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="modal_payment_content" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Nội dung chuyển khoản (Nếu có)</label>
                            <input type="text" name="payment_content" id="modal_payment_content" placeholder="Ví dụ: TUDPHCN..."
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono">
                        </div>

                        <div>
                            <label for="modal_transaction_id" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Mã giao dịch / Transaction Code (Nếu có)</label>
                            <input type="text" name="transaction_id" id="modal_transaction_id" placeholder="Ví dụ: FT2616..."
                                class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="modal_note" class="block mb-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Ghi chú nội bộ</label>
                        <textarea name="note" id="modal_note" rows="2" placeholder="Lý do tạo đơn, thông tin thêm của học viên..."
                            class="w-full px-3 py-2 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">{{ old('note') }}</textarea>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex justify-end gap-3 border-t border-gray-100 dark:border-gray-800 pt-3">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-850 rounded-lg transition">
                        Hủy bỏ
                    </button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-md shadow-brand-500/10 cursor-pointer">
                        Tạo đơn hàng
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

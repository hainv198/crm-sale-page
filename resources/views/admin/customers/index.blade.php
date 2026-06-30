@php
    $type = request('type');
    $pageTitle = 'Quản lý Khách hàng';
    if ($type === 'course') {
        $pageTitle = 'Khách hàng khóa học';
    } elseif ($type === 'landing') {
        $pageTitle = 'Khách hàng landing';
    }
@endphp

@extends('layouts.app', ['title' => $pageTitle])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between" x-data="{ showExportModal: false }">
        <x-common.page-breadcrumb pageTitle="{{ $pageTitle }}" />
        <div class="flex items-center gap-3">
            <button type="button" @click="showExportModal = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200 shadow-sm cursor-pointer">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Xuất Excel
            </button>
            <a href="{{ route('admin.customers.import.show') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
                Nhập Excel/CSV
            </a>
        </div>

        <!-- Export Filter Modal (Popup) -->
        <div x-show="showExportModal" 
             class="fixed inset-0 z-[99999] flex items-center justify-center p-4 overflow-y-auto" 
             style="display: none;">
            
            <!-- Backdrop -->
            <div x-show="showExportModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showExportModal = false"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                 style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>

            <!-- Modal Content Wrapper -->
            <div x-show="showExportModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-[24px] bg-white dark:bg-gray-950 shadow-2xl transition-all w-full max-w-md border border-gray-150 dark:border-gray-800 flex flex-col p-6 text-left">
                
                <!-- Header -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Xuất danh sách khách hàng
                    </h3>
                    <button type="button" @click="showExportModal = false" class="text-gray-400 hover:text-gray-550 dark:hover:text-gray-300 transition p-1 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.customers.export') }}" method="GET" @submit="showExportModal = false">
                    <div class="space-y-4 mb-6">
                        <!-- Select Course -->
                        <div>
                            <label for="export_course_id" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Lọc theo khóa học / sản phẩm</label>
                            <select name="course_id" id="export_course_id" class="w-full px-3 py-2 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                                <option value="">-- Tất cả khóa học --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select Source -->
                        <div>
                            <label for="export_source" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Lọc theo nguồn traffic</label>
                            <select name="source" id="export_source" class="w-full px-3 py-2 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                                <option value="">-- Tất cả nguồn --</option>
                                @foreach($sources as $src)
                                    <option value="{{ $src }}">{{ ucfirst($src) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                        <button type="button" @click="showExportModal = false" class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-850 rounded-lg transition">
                            Hủy bỏ
                        </button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-md shadow-brand-500/10 cursor-pointer">
                            Tải xuống Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-500 dark:border-red-500/20">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filters Section -->
    <div class="p-4 mb-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            @if(request()->filled('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif
            <!-- Search -->
            <div class="flex-1 min-w-[280px] relative">
                <input type="text" name="search" id="search" placeholder="Tìm kiếm họ tên, số điện thoại, email..." value="{{ request('search') }}"
                    class="w-full h-10 pl-10 pr-4 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Customer Status -->
            <div class="w-full sm:w-44">
                <select name="status" id="status" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="vip" {{ request('status') === 'vip' ? 'selected' : '' }}>VIP</option>
                    <option value="blacklisted" {{ request('status') === 'blacklisted' ? 'selected' : '' }}>Blacklist</option>
                </select>
            </div>

            <!-- Source -->
            <div class="w-full sm:w-48">
                <select name="source" id="source" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                    <option value="">-- Nguồn Traffic --</option>
                    @foreach($sources as $src)
                        <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ ucfirst($src) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial h-10 px-5 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition duration-200 whitespace-nowrap">
                    Lọc
                </button>
                @if(request()->anyFilled(['search', 'status', 'source']))
                    <a href="{{ route('admin.customers.index', request()->filled('type') ? ['type' => request('type')] : []) }}" class="flex items-center justify-center h-10 px-3 text-xs font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]" x-data="{
        selectedIds: [],
        allChecked: false,
        toggleAll() {
            if (this.allChecked) {
                this.selectedIds = [@foreach($customers as $customer) '{{ $customer->id }}', @endforeach];
            } else {
                this.selectedIds = [];
            }
        },
        updateSelectAll() {
            const total = {{ $customers->count() }};
            this.allChecked = this.selectedIds.length === total && total > 0;
        }
    }">
        <!-- Bulk Actions Bar -->
        <div x-show="selectedIds.length > 0" class="m-4 p-4 rounded-xl bg-red-50 border border-red-200 dark:bg-red-500/10 dark:border-red-500/20 flex items-center justify-between transition-all shadow-sm" style="display: none;">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span class="text-sm font-semibold text-red-800 dark:text-red-400">
                    Đã chọn <span x-text="selectedIds.length" class="underline font-bold"></span> khách hàng
                </span>
            </div>
            <form action="{{ route('admin.customers.bulk-delete') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa các khách hàng đã chọn? Lưu ý: Hệ thống sẽ tự động bỏ qua các khách hàng có đơn hàng hoặc học viên đang học.')" class="m-0">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition cursor-pointer">
                    Xóa các khách hàng đã chọn
                </button>
            </form>
        </div>

        <div class="max-w-full overflow-x-auto custom-scrollbar pb-40">
            <table class="w-full min-w-[1000px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6 w-10">
                            <input type="checkbox" x-model="allChecked" @change="toggleAll()" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 h-4 w-4">
                        </th>
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Khách hàng</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thông tin liên hệ</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Nguồn traffic</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Tiến độ học tập</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Tổng chi tiêu</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Trạng thái</p>
                        </th>
                        <th class="px-5 py-3 text-right sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Hành động</p>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <input type="checkbox" :value="'{{ $customer->id }}'" x-model="selectedIds" @change="updateSelectAll()" class="rounded border-gray-350 dark:border-gray-700 text-brand-500 focus:ring-brand-500 h-4 w-4">
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-10 h-10 overflow-hidden rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                                        {{ substr($customer->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="block font-semibold text-gray-800 hover:text-brand-500 text-theme-sm dark:text-white/90 dark:hover:text-brand-400">
                                            {{ $customer->name }}
                                        </a>
                                        <span class="block text-gray-500 text-theme-xs dark:text-gray-400">Ngày tạo: {{ $customer->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <span class="block text-gray-800 text-theme-sm dark:text-white/90">{{ $customer->phone }}</span>
                                <span class="block text-gray-500 text-theme-xs dark:text-gray-400">{{ $customer->email ?: 'N/A' }}</span>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-gray-100 text-gray-850 dark:bg-gray-800 dark:text-gray-300">
                                    {{ ucfirst($customer->source ?: 'Trực tiếp') }}
                                </span>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="space-y-2">
                                    @forelse($customer->enrollments as $enrollment)
                                        <div class="flex flex-col gap-1 max-w-[200px]">
                                            <span class="text-[11px] font-bold text-gray-800 dark:text-gray-200 truncate" title="{{ $enrollment->course?->name ?? 'Khóa học đã bị xóa' }}">
                                                {{ $enrollment->course?->name ?? 'Khóa học đã bị xóa' }}
                                            </span>
                                            <div class="flex items-center gap-2">
                                                <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-brand-500 h-1.5 rounded-full" style="width: {{ $enrollment->progress_percent }}%"></div>
                                                </div>
                                                <span class="text-[10px] font-bold text-brand-500">{{ $enrollment->progress_percent }}%</span>
                                            </div>
                                        </div>
                                    @empty
                                        <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6 font-semibold text-gray-800 text-theme-sm dark:text-white/90">
                                {{ number_format($customer->total_spent, 0, ',', '.') }}đ
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($customer->status === 'vip')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                                        VIP
                                    </span>
                                @elseif($customer->status === 'active')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">
                                        Hoạt động
                                    </span>
                                @else
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">
                                        Blacklisted
                                    </span>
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
                                            <a href="{{ route('admin.customers.show', $customer) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Xem chi tiết
                                            </a>
                                            
                                            <!-- Edit -->
                                            <a href="{{ route('admin.customers.edit', $customer) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Chỉnh sửa
                                            </a>

                                            <!-- Create Order -->
                                            <a href="{{ route('admin.orders.index', ['customer_id' => $customer->id]) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Tạo đơn hàng mới
                                            </a>
                                        </div>

                                        <div class="py-1">
                                            <!-- Delete -->
                                            <button type="button" @click="open = false; $dispatch('open-delete-modal', { url: '{{ route('admin.customers.destroy', $customer) }}', title: '{{ $customer->name }}' })" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50/50 dark:text-red-400 dark:hover:bg-red-950/20 text-left bg-transparent border-0 cursor-pointer">
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Xóa khách hàng
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Không tìm thấy khách hàng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($customers->hasPages())
            <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

    <!-- Reusable Delete Confirm Modal -->
    <div x-data="{ 
        open: false, 
        actionUrl: '', 
        customerName: '',
        confirmDelete(url, title) {
            this.actionUrl = url;
            this.customerName = title;
            this.open = true;
        }
    }" 
    @open-delete-modal.window="confirmDelete($event.detail.url, $event.detail.title)"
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
                                    Bạn có chắc chắn muốn xóa khách hàng <strong class="text-gray-950 dark:text-white" x-text="customerName"></strong> không? Mọi thông tin đơn hàng liên quan sẽ bị ảnh hưởng và hành động này không thể hoàn tác.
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
@endsection

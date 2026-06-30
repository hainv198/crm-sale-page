@extends('layouts.app', ['title' => 'Quản lý Quyền học / Ghi danh'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Cấp tài khoản / Quyền học" />
        <div>
            <a href="{{ route('admin.enrollments.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Cấp quyền học tập mới
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters Section -->
    <div class="p-4 mb-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.enrollments.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <!-- Search -->
            <div class="flex-1 min-w-[280px] relative">
                <input type="text" name="search" id="search" placeholder="Tìm tên học viên, số điện thoại, email..." value="{{ request('search') }}"
                    class="w-full h-10 pl-10 pr-4 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Course Filter -->
            <div class="w-full sm:w-56">
                <select name="course_id" id="course_id" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                    <option value="">-- Tất cả khóa học --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="w-full sm:w-44">
                <select name="status" id="status" class="w-full h-10 px-3 text-xs bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Đã thu hồi</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial h-10 px-5 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition duration-200 whitespace-nowrap">
                    Lọc
                </button>
                @if(request()->anyFilled(['search', 'course_id', 'status']))
                    <a href="{{ route('admin.enrollments.index') }}" class="flex items-center justify-center h-10 px-3 text-xs font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto custom-scrollbar pb-20">
            <table class="w-full min-w-[1000px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Học viên</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Khóa học</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thời hạn học</p>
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
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-10 h-10 overflow-hidden rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                                        {{ substr($enrollment->customer->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        @if($enrollment->customer)
                                            <a href="{{ route('admin.customers.show', $enrollment->customer) }}" class="block font-semibold text-gray-800 hover:text-brand-500 text-theme-sm dark:text-white/90 dark:hover:text-brand-400">
                                                {{ $enrollment->customer->name }}
                                            </a>
                                            <span class="block text-gray-500 text-theme-xs dark:text-gray-400">{{ $enrollment->customer->phone }} • {{ $enrollment->customer->email ?: 'N/A' }}</span>
                                        @else
                                            <span class="block font-semibold text-red-500 text-theme-sm">Học viên đã bị xóa</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div>
                                    <span class="block font-semibold text-gray-800 text-theme-sm dark:text-white/90">
                                        {{ $enrollment->course?->name ?? 'N/A' }}
                                    </span>
                                    <span class="block text-gray-500 text-theme-xs dark:text-gray-400 font-mono mt-0.5">
                                        Mã: {{ $enrollment->course_code ?: ($enrollment->course?->code ?? 'N/A') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6 text-theme-sm text-gray-800 dark:text-white/90">
                                <div>
                                    @if($enrollment->access_starts_at)
                                        <span class="block text-theme-xs text-gray-500 dark:text-gray-400">Từ: {{ $enrollment->access_starts_at->format('d/m/Y H:i') }}</span>
                                    @endif
                                    @if($enrollment->access_ends_at)
                                        <span class="block text-theme-xs text-gray-500 dark:text-gray-400">Đến: {{ $enrollment->access_ends_at->format('d/m/Y H:i') }}</span>
                                    @else
                                        <span class="block text-theme-xs text-green-600 dark:text-green-400 font-medium">Không giới hạn</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($enrollment->status === 'active')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">
                                        Hoạt động
                                    </span>
                                @else
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">
                                        Đã thu hồi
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
                                            <!-- Revoke / Delete -->
                                            <button type="button" @click="open = false; $dispatch('open-delete-modal', { url: '{{ route('admin.enrollments.destroy', $enrollment) }}', student: '{{ $enrollment->customer->name ?? 'Học viên' }}', course: '{{ $enrollment->course?->name ?? 'Khóa học' }}' })" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50/50 dark:text-red-400 dark:hover:bg-red-950/20 text-left bg-transparent border-0 cursor-pointer">
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Thu hồi quyền học
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Chưa có học viên nào được cấp quyền học tập.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($enrollments->hasPages())
            <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>

    <!-- Reusable Revoke Confirm Modal -->
    <div x-data="{ 
        open: false, 
        actionUrl: '', 
        studentName: '',
        courseName: '',
        confirmRevoke(url, student, course) {
            this.actionUrl = url;
            this.studentName = student;
            this.courseName = course;
            this.open = true;
        }
    }" 
    @open-delete-modal.window="confirmRevoke($event.detail.url, $event.detail.student, $event.detail.course)"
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
                            <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white" id="modal-title">Xác nhận thu hồi quyền học</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Bạn có chắc chắn muốn thu hồi quyền học khóa <strong class="text-gray-900 dark:text-white" x-text="courseName"></strong> của học viên <strong class="text-gray-900 dark:text-white" x-text="studentName"></strong>? Học viên này sẽ không thể tiếp tục truy cập lớp học này nữa.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse gap-3">
                        <form :action="actionUrl" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition duration-200">
                                Thu hồi ngay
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

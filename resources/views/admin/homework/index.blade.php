@extends('layouts.app', ['title' => 'Duyệt bài tập học viên'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Duyệt bài tập học viên" />
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filter Card -->
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
        <form action="{{ route('admin.homework.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-4 items-end">
            <div>
                <label for="q" class="block mb-1.5 text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Tìm học viên</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Tên, số điện thoại, email..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            </div>
            <div>
                <label for="course_id" class="block mb-1.5 text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Khóa học</label>
                <select name="course_id" id="course_id" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90 outline-none">
                    <option value="">-- Tất cả khóa học --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block mb-1.5 text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Trạng thái duyệt</label>
                <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90 outline-none">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ duyệt (Pending)</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đạt yêu cầu (Approved)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Cần làm lại (Rejected)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition">
                    Lọc kết quả
                </button>
                <a href="{{ route('admin.homework.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition">
                    Xóa bộ lọc
                </a>
            </div>
        </form>
    </div>

    <!-- List Submissions Table -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto custom-scrollbar">
            <table class="w-full min-w-[1000px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Học viên</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Bài học & Khóa học</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Ngày nộp</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Trạng thái</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Người chấm</p>
                        </th>
                        <th class="px-5 py-3 text-right sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thao tác</p>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($submissions as $submission)
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <div>
                                    <span class="block font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $submission->customer->name }}</span>
                                    <span class="block text-gray-500 text-theme-xs dark:text-gray-400">{{ $submission->customer->phone }} | {{ $submission->customer->email }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div>
                                    <span class="block font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $submission->lesson->title }}</span>
                                    <span class="block text-indigo-600 text-theme-xs dark:text-indigo-400 font-semibold">{{ $submission->lesson->module->course->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <span class="text-gray-850 dark:text-gray-300 text-theme-sm font-mono">{{ $submission->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($submission->status === 'approved')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-bold bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">
                                        Đạt yêu cầu
                                    </span>
                                @elseif($submission->status === 'rejected')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-bold bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">
                                        Cần làm lại
                                    </span>
                                @else
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-bold bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400">
                                        Chờ duyệt
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if($submission->grader)
                                    <div>
                                        <span class="block text-gray-800 text-theme-sm dark:text-white/90">{{ $submission->grader->name }}</span>
                                        <span class="block text-gray-500 text-[10px]">{{ $submission->graded_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-gray-600 text-theme-xs italic">Chưa chấm</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <a href="{{ route('admin.homework.show', $submission) }}" class="inline-flex items-center justify-center px-3.5 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-650 hover:text-white rounded-lg dark:bg-indigo-500/10 dark:text-indigo-400 dark:hover:bg-indigo-500 transition duration-150">
                                    Xem chi tiết & Chấm
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Không tìm thấy bài tập nộp nào phù hợp với bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $submissions->links() }}
    </div>
@endsection

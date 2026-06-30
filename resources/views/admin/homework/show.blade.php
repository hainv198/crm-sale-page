@extends('layouts.app', ['title' => 'Chấm điểm bài tập: ' . $submission->customer->name])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Chấm điểm bài tập học viên" />
        <div>
            <a href="{{ route('admin.homework.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200 shadow-sm">
                Quay lại danh sách
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Left area: Submission detail -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Lesson & Requirement Card -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $submission->lesson->module->title }}</span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $submission->lesson->title }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Khóa học: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $submission->lesson->module->course->name }}</span></p>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-bold text-gray-800 dark:text-white/90 mb-2">Đề bài yêu cầu bài tập:</h4>
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 text-sm text-gray-600 dark:text-gray-300 leading-relaxed border border-gray-150 dark:border-gray-800">
                        {!! nl2br(e($submission->lesson->homework_requirement)) !!}
                    </div>
                </div>
            </div>

            <!-- Solution Card -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Lời giải / Nội dung nộp bài</h3>
                    <span class="text-xs text-gray-500 font-mono">Nộp vào: {{ $submission->created_at->format('d/m/Y H:i:s') }}</span>
                </div>
                
                <div class="space-y-4">
                    <div class="p-5 rounded-xl bg-indigo-50/20 dark:bg-indigo-950/10 border border-indigo-100/30 text-sm text-gray-800 dark:text-gray-200 leading-relaxed">
                        @if($submission->solution_text)
                            {!! nl2br(e($submission->solution_text)) !!}
                        @else
                            <span class="italic text-gray-400">Không có văn bản trả lời.</span>
                        @endif
                    </div>

                    @if($submission->attachment_path)
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-150 dark:border-gray-800 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <div>
                                    <span class="block text-xs font-semibold text-gray-800 dark:text-white">File bài nộp của học viên</span>
                                    <span class="block text-[10px] text-gray-400 font-mono">storage/{{ $submission->attachment_path }}</span>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $submission->attachment_path) }}" download class="px-4 py-1.5 bg-brand-500 hover:bg-brand-600 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                Tải tệp tin
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right area: Grading, Student Info -->
        <div class="space-y-6">
            <!-- Student Details Box -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">THÔNG TIN HỌC VIÊN</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="block text-xs text-gray-400">Họ và tên:</span>
                        <span class="font-bold text-gray-850 dark:text-gray-200">{{ $submission->customer->name }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-400">Số điện thoại:</span>
                        <span class="font-semibold text-gray-800 dark:text-gray-300">{{ $submission->customer->phone }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-400">Email:</span>
                        <span class="font-semibold text-gray-800 dark:text-gray-300">{{ $submission->customer->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Grading Box -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">CHẤM ĐIỂM / PHÊ DUYỆT</h3>
                
                <form action="{{ route('admin.homework.grade', $submission) }}" method="POST" class="space-y-4" x-data="{ gradeStatus: '{{ old('status', $submission->status === 'pending' ? 'approved' : $submission->status) }}' }">
                    @csrf
                    
                    <!-- Status Selection Buttons -->
                    <div>
                        <label class="block mb-2 text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Kết quả đánh giá</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label :class="gradeStatus === 'approved' ? 'bg-emerald-50 border-emerald-500 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400' : 'bg-gray-50 border-gray-200 dark:bg-gray-900 text-gray-500 dark:border-gray-800'" 
                                   class="border rounded-xl p-3 flex flex-col items-center justify-center cursor-pointer transition text-center select-none font-semibold">
                                <input type="radio" name="status" value="approved" x-model="gradeStatus" class="sr-only">
                                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Đạt yêu cầu
                            </label>
                            
                            <label :class="gradeStatus === 'rejected' ? 'bg-rose-50 border-rose-500 dark:bg-rose-950/20 text-rose-700 dark:text-rose-400' : 'bg-gray-50 border-gray-200 dark:bg-gray-900 text-gray-500 dark:border-gray-800'" 
                                   class="border rounded-xl p-3 flex flex-col items-center justify-center cursor-pointer transition text-center select-none font-semibold">
                                <input type="radio" name="status" value="rejected" x-model="gradeStatus" class="sr-only">
                                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Cần làm lại
                            </label>
                        </div>
                    </div>

                    <!-- Feedback textarea -->
                    <div>
                        <label for="feedback" class="block mb-1.5 text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Phản hồi của huấn luyện viên</label>
                        <textarea name="feedback" id="feedback" rows="5" placeholder="Nhập hướng dẫn, nhận xét hoặc lý do cần làm lại bài tập..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('feedback', $submission->feedback) }}</textarea>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-655 transition shadow-md shadow-brand-500/10">
                        Xác nhận chấm điểm
                    </button>
                </form>

                @if($submission->grader)
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800 text-xs text-gray-400 space-y-1">
                        <span class="block">Người chấm gần nhất: <strong class="text-gray-600 dark:text-gray-300">{{ $submission->grader->name }}</strong></span>
                        <span class="block">Thời gian: {{ $submission->graded_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

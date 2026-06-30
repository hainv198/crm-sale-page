@extends('layouts.student', ['title' => 'Khóa học của tôi'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
    
    <!-- Header banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-3xl p-8 sm:p-12 text-white shadow-xl shadow-indigo-100 dark:shadow-none mb-10 relative overflow-hidden transition-all duration-200">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -left-10 -top-10 w-48 h-48 bg-indigo-500/30 rounded-full blur-2xl"></div>
        
        <div class="max-w-2xl relative z-10 space-y-3">
            <span class="inline-flex px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider">Học viên</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Chào mừng quay lại, {{ $currentStudent->name }}!</h1>
            <p class="text-indigo-100 text-sm sm:text-base leading-relaxed">Hãy tiếp tục hành trình chuyển hóa bản thân và tích lũy tri thức ngày hôm nay.</p>
        </div>
    </div>

    <!-- Main Section -->
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Khóa học của tôi</h2>
            <span class="text-sm text-slate-500 dark:text-slate-400 font-medium">Đã ghi danh: <strong class="text-slate-800 dark:text-slate-200 font-semibold">{{ $enrollments->count() }}</strong></span>
        </div>

        @if($enrollments->isEmpty())
            <!-- Empty State -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-12 text-center max-w-xl mx-auto space-y-4 transition">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-400 dark:text-slate-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Chưa ghi danh khóa học nào</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Bạn chưa được kích hoạt khóa học nào trên cổng học tập. Vui lòng hoàn tất đăng ký thanh toán hoặc liên hệ đội ngũ CSKH.</p>
            </div>
        @else
            <!-- Course Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($enrollments as $enrollment)
                    @php
                        $course = $enrollment->course;
                    @endphp
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg dark:hover:shadow-none hover:-translate-y-1 transition duration-350 flex flex-col overflow-hidden">
                        
                        <!-- Thumbnail fallback -->
                        <div class="h-48 bg-slate-100 dark:bg-slate-700 relative overflow-hidden flex items-center justify-center text-slate-300 dark:text-slate-600">
                            @if($course->thumbnail)
                                <img src="{{ \Illuminate\Support\Str::startsWith($course->thumbnail, ['http', '/']) ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-16 h-16 text-slate-200 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            @endif
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4">
                                <span class="px-2.5 py-1 bg-indigo-600/95 text-white text-[10px] font-bold rounded-lg uppercase tracking-wide shadow-md">
                                    {{ $course->product_type }}
                                </span>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <h3 class="text-lg font-bold text-slate-950 dark:text-white leading-snug line-clamp-2">{{ $course->name }}</h3>
                                <p class="text-xs text-slate-400 dark:text-slate-500 font-medium">Mã lớp: <strong class="text-slate-700 dark:text-slate-300 font-semibold">{{ $course->code }}</strong></p>
                                <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">{{ $course->description }}</p>
                            </div>

                            <!-- Progress -->
                            <div class="space-y-1.5 pt-2">
                                <div class="flex justify-between items-center text-xs font-semibold">
                                    <span class="text-slate-400 dark:text-slate-500">Tiến độ hoàn thành</span>
                                    <span class="text-indigo-600 dark:text-indigo-400">{{ $enrollment->progress_percent }}%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 dark:bg-indigo-500 rounded-full transition-all duration-350" style="width: {{ $enrollment->progress_percent }}%"></div>
                                </div>
                            </div>

                            <!-- CTA -->
                            <div class="pt-2">
                                <a href="{{ route('student.courses.classroom', $course->id) }}" 
                                    class="w-full py-2.5 px-4 bg-slate-900 dark:bg-indigo-600 hover:bg-indigo-600 dark:hover:bg-indigo-700 text-white rounded-xl text-center text-sm font-bold shadow-md hover:shadow-lg dark:shadow-none hover:-translate-y-0.5 transition duration-200 block">
                                    Vào học ngay
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
    </div>
</div>
@endsection

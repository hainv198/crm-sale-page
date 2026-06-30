@extends('layouts.fullscreen-layout', ['title' => $course->name . ' - CRM Hainv'])

@section('content')
@php
    $student = session('customer_id') ? \App\Models\Customer::find(session('customer_id')) : null;
    $levelMap = ['beginner' => 'Cơ bản', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
    $levelLabel = $levelMap[$course->difficulty_level] ?? 'Mọi cấp độ';
    $benefits = collect(explode(',', (string) $course->benefits))->map(fn ($b) => trim($b))->filter()->values();
    $displayPrice = $course->sale_price ?: $course->price;
    $totalLessons = $course->lessons_count;

    // Convert intro_video_url to embed format if needed
    $embedVideoUrl = $course->intro_video_url;
    if ($embedVideoUrl) {
        if (preg_match('/(youtube\.com|youtu\.be)/', $embedVideoUrl)) {
            $videoId = null;
            if (preg_match('/embed\/([a-zA-Z0-9_-]{11})/', $embedVideoUrl, $matches)) {
                $videoId = $matches[1];
            } elseif (preg_match('/v=([a-zA-Z0-9_-]{11})/', $embedVideoUrl, $matches)) {
                $videoId = $matches[1];
            } elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/', $embedVideoUrl, $matches)) {
                $videoId = $matches[1];
            }
            if ($videoId) {
                $embedVideoUrl = "https://www.youtube-nocookie.com/embed/{$videoId}?rel=0&modestbranding=1";
            }
        } elseif (preg_match('/vimeo\.com/', $embedVideoUrl)) {
            if (preg_match('/vimeo\.com\/(\d+)/', $embedVideoUrl, $matches)) {
                $videoId = $matches[1];
                $embedVideoUrl = "https://player.vimeo.com/video/{$videoId}";
            }
        }
    }
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Inter', sans-serif; }
    [x-cloak] { display: none !important; }
    .btn-primary {
        background: #1063e9; color: #fff;
        box-shadow: 0 10px 20px rgba(16, 99, 233, 0.15);
        transition: all 0.3s ease;
    }
    .btn-primary:hover { background: #0d54c8; transform: translateY(-2px); box-shadow: 0 12px 24px rgba(16, 99, 233, 0.25); }
</style>

<div class="min-h-screen bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-300">
    <!-- Navbar -->
    <header x-data="{ mobileOpen: false }" class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800/80 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center group">
                <img src="/images/logo/logo.svg" alt="CRM Hainv" class="h-11 w-auto block dark:hidden group-hover:scale-105 transition duration-300">
                <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-11 w-auto hidden dark:block group-hover:scale-105 transition duration-300">
            </a>
            <nav class="hidden md:flex items-center gap-8 font-semibold text-sm">
                <a href="/" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Trang chủ</a>
                <a href="{{ route('courses.index') }}" class="text-gray-600 dark:text-gray-350 hover:text-[#1063e9] transition">Khóa học</a>
                <a href="/danh-gia" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Đánh giá trẻ</a>
                <a href="/#categories" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Chuyên khoa</a>
                <a href="/#about" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Giới thiệu</a>
                <a href="/#faq" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Hỏi đáp</a>
            </nav>
            <div class="flex items-center gap-4">
                <!-- Mobile hamburger toggle -->
                <button @click="mobileOpen = !mobileOpen" class="md:hidden w-9 h-9 rounded-full bg-gray-150 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300 cursor-pointer" aria-label="Mở menu">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <button @click="$store.theme.toggle()" class="w-9 h-9 rounded-full bg-gray-150 dark:bg-gray-800 flex items-center justify-center text-gray-500 dark:text-gray-400 cursor-pointer">
                    <svg x-show="!$store.theme.theme || $store.theme.theme === 'light'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="$store.theme.theme === 'dark'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707-.707m0-12.728l.707.707m12.728 12.728l-.707-.707M6.343 12a6 6 0 1112 0 6 6 0 01-12 0z"></path></svg>
                </button>
                @if($student)
                    <a href="{{ route('student.dashboard') }}" class="btn-primary px-5 py-2.5 text-xs font-bold rounded-full cursor-pointer">Vào lớp học</a>
                @else
                    <a href="{{ route('student.login') }}" class="btn-primary px-6 py-2.5 text-xs font-bold rounded-full cursor-pointer">Đăng ký / Đăng nhập</a>
                @endif
            </div>
        </div>

        <!-- Mobile menu panel -->
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col gap-1 font-semibold text-sm">
                <a href="/" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Trang chủ</a>
                <a href="{{ route('courses.index') }}" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Khóa học</a>
                <a href="/danh-gia" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Đánh giá trẻ</a>
                <a href="/#categories" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Chuyên khoa</a>
                <a href="/#about" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Giới thiệu</a>
                <a href="/#faq" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Hỏi đáp</a>
            </nav>
        </div>
    </header>

    <!-- Breadcrumb header banner -->
    <section class="relative overflow-hidden bg-gradient-to-r from-rose-500 via-fuchsia-500 to-[#1063e9]">
        <div class="absolute w-[400px] h-[400px] bg-white/10 rounded-full blur-3xl -top-40 -right-20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-white/80 mb-3">
                <a href="/" class="hover:text-white transition">Trang chủ</a>
                <span>/</span>
                <a href="{{ route('courses.index') }}" class="hover:text-white transition">Khóa học</a>
                <span>/</span>
                <span class="text-white truncate max-w-[200px]">{{ $course->name }}</span>
            </nav>
            <span class="inline-block bg-white/20 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
                {{ $course->product_type === 'course' ? 'Khóa học' : 'Tài liệu' }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white max-w-3xl leading-tight">{{ $course->name }}</h1>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-4 text-sm font-semibold text-white/90">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 fill-current text-amber-300" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    4.9 (đánh giá)
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    {{ $course->enrollments_count }} học viên
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    {{ $levelLabel }}
                </span>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="py-12 bg-gray-50 dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Left: course content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Intro video / thumbnail -->
                <div class="rounded-3xl overflow-hidden shadow-lg border border-gray-150 dark:border-gray-800 bg-white dark:bg-gray-900">
                    @if($course->intro_video_url)
                        <div class="relative w-full aspect-video bg-black">
                            <iframe class="absolute inset-0 w-full h-full" src="{{ $embedVideoUrl }}" title="{{ $course->name }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @elseif($course->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($course->thumbnail, ['http', '/']) ? $course->thumbnail : asset('storage/'.$course->thumbnail) }}" alt="{{ $course->name }}" class="w-full h-auto object-cover">
                    @else
                        <div class="w-full aspect-video bg-[#1063e9]/5 flex items-center justify-center text-[#1063e9]">
                            <svg class="w-16 h-16 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-150 dark:border-gray-800 p-8 space-y-4">
                    <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Giới thiệu khóa học</h2>
                    @if($course->short_description)
                        <p class="text-sm font-semibold text-gray-650 dark:text-gray-300 leading-relaxed">{{ $course->short_description }}</p>
                    @endif
                    <div class="prose prose-sm dark:prose-invert max-w-none text-gray-600 dark:text-gray-400 leading-relaxed">
                        {!! $course->description ? nl2br(e($course->description)) : '<p>Nội dung chi tiết khóa học đang được cập nhật.</p>' !!}
                    </div>
                </div>

                <!-- What you'll learn -->
                @if($benefits->isNotEmpty())
                    <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-150 dark:border-gray-800 p-8 space-y-4">
                        <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Bạn sẽ nhận được gì</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($benefits as $benefit)
                                <div class="flex items-start gap-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <span class="w-5 h-5 mt-0.5 shrink-0 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-600">✓</span>
                                    {{ $benefit }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Curriculum -->
                @if($course->modules->isNotEmpty())
                    <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-150 dark:border-gray-800 p-8 space-y-4" x-data="{ open: 0 }">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Chương trình học</h2>
                            <span class="text-xs font-semibold text-gray-450 dark:text-gray-500">
                                {{ $course->modules->count() }} chương · {{ $totalLessons }} bài học
                            </span>
                        </div>
                        <div class="space-y-3">
                            @foreach($course->modules as $i => $module)
                                <div class="border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
                                    <button type="button" @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="w-full px-5 py-4 flex items-center justify-between bg-gray-50/70 dark:bg-gray-800/40 hover:bg-gray-100 dark:hover:bg-gray-800 transition text-left cursor-pointer">
                                        <span class="font-bold text-sm text-gray-900 dark:text-white flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center text-xs font-extrabold">{{ $i + 1 }}</span>
                                            {{ $module->title }}
                                        </span>
                                        <span class="flex items-center gap-3">
                                            <span class="text-[11px] font-semibold text-gray-450">{{ $module->lessons->count() }} bài</span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open === {{ $i }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </span>
                                    </button>
                                    <div x-show="open === {{ $i }}" x-cloak class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @forelse($module->lessons as $lesson)
                                            <div class="px-5 py-3 flex items-center justify-between text-sm">
                                                <span class="flex items-center gap-2.5 text-gray-650 dark:text-gray-300">
                                                    <svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $lesson->title }}
                                                </span>
                                                <span class="text-[11px] font-semibold text-gray-400 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Video
                                                </span>
                                            </div>
                                        @empty
                                            <div class="px-5 py-3 text-xs text-gray-400">Chương này chưa có bài học.</div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Instructor -->
                <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-150 dark:border-gray-800 p-8">
                    <h2 class="text-xl font-extrabold text-gray-900 dark:text-white mb-5">Giảng viên</h2>
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center font-extrabold text-lg uppercase shrink-0">
                            {{ \App\Models\Setting::get('instructor_avatar_text', 'GV') }}
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-bold text-gray-900 dark:text-white">
                                {{ \App\Models\Setting::get('instructor_name', 'Đội ngũ chuyên gia & giảng viên') }}
                            </h3>
                            <p class="text-xs font-semibold text-[#1063e9]">
                                {{ \App\Models\Setting::get('instructor_title', 'Chuyên gia đào tạo thực chiến') }}
                            </p>
                            <p class="text-sm text-gray-550 dark:text-gray-400 leading-relaxed pt-1">
                                {{ \App\Models\Setting::get('instructor_bio', 'Đội ngũ giảng viên giàu kinh nghiệm thực chiến trong các lĩnh vực thiết kế, marketing, phát triển web và xây dựng hệ thống tự động hóa doanh nghiệp.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: sticky purchase sidebar -->
            <aside class="lg:col-span-1">
                <div class="lg:sticky lg:top-6 space-y-6">
                    <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-150 dark:border-gray-800 shadow-xl p-6 space-y-5">
                        <!-- Price -->
                        <div class="flex items-end gap-3">
                            @if($displayPrice > 0)
                                <span class="text-3xl font-extrabold text-[#1063e9]">{{ number_format($displayPrice, 0, ',', '.') }}đ</span>
                                @if($course->sale_price && $course->price > $course->sale_price)
                                    <span class="text-base text-gray-400 line-through mb-1">{{ number_format($course->price, 0, ',', '.') }}đ</span>
                                @endif
                            @else
                                <span class="text-3xl font-extrabold text-emerald-600">Miễn phí</span>
                            @endif
                        </div>

                        <!-- CTA -->
                        @if($isEnrolled)
                            <a href="{{ route('student.courses.classroom', $course) }}" class="w-full py-3.5 text-sm font-bold rounded-full text-center block cursor-pointer bg-emerald-600 hover:bg-emerald-700 text-white transition duration-200 shadow-lg shadow-emerald-500/20">
                                Vào học ngay
                            </a>
                        @elseif($checkoutSlug)
                            <a href="{{ route('checkout.show', $checkoutSlug) }}" class="btn-primary w-full py-3.5 text-sm font-bold rounded-full text-center block cursor-pointer">
                                Đăng ký / Mua ngay
                            </a>
                        @elseif($course->external_landing_page_url)
                            <a href="{{ $course->external_landing_page_url }}" target="_blank" class="btn-primary w-full py-3.5 text-sm font-bold rounded-full text-center block cursor-pointer">
                                Đăng ký / Mua ngay
                            </a>
                        @else
                            <a href="{{ route('checkout.show', $course->slug) }}" class="btn-primary w-full py-3.5 text-sm font-bold rounded-full text-center block cursor-pointer">
                                Đăng ký / Mua ngay
                            </a>
                        @endif

                        @if($course->support_phone)
                            <a href="tel:{{ $course->support_phone }}" class="w-full py-3 text-sm font-bold rounded-full text-center block border border-gray-200 dark:border-gray-700 hover:border-[#1063e9] hover:text-[#1063e9] transition cursor-pointer">
                                Tư vấn: {{ $course->support_phone }}
                            </a>
                        @endif

                        <!-- Includes -->
                        <div class="border-t border-gray-100 dark:border-gray-800 pt-5 space-y-3 text-sm">
                            <h4 class="font-bold text-gray-900 dark:text-white text-xs uppercase tracking-wide">Khóa học bao gồm</h4>
                            <div class="flex items-center justify-between text-gray-600 dark:text-gray-400">
                                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"></path></svg> Bài học</span>
                                <span class="font-bold text-gray-900 dark:text-white">{{ $totalLessons }}</span>
                            </div>
                            <div class="flex items-center justify-between text-gray-600 dark:text-gray-400">
                                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> Cấp độ</span>
                                <span class="font-bold text-gray-900 dark:text-white">{{ $levelLabel }}</span>
                            </div>
                            <div class="flex items-center justify-between text-gray-600 dark:text-gray-400">
                                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Chứng nhận</span>
                                <span class="font-bold text-gray-900 dark:text-white">Có</span>
                            </div>
                            <div class="flex items-center justify-between text-gray-600 dark:text-gray-400">
                                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 012-2h2.5"></path></svg> Truy cập</span>
                                <span class="font-bold text-gray-900 dark:text-white">Trọn đời</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- Related courses -->
    @if($related->isNotEmpty())
        <section class="py-12 bg-white dark:bg-gray-900 border-t border-gray-150 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-8">Khóa học liên quan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($related as $rel)
                        @php $relLevel = $levelMap[$rel->difficulty_level] ?? 'Mọi cấp độ'; @endphp
                        <a href="{{ route('courses.show', $rel->slug) }}" class="bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-150 dark:border-gray-800 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 block">
                            @if($rel->thumbnail)
                                <img src="{{ \Illuminate\Support\Str::startsWith($rel->thumbnail, ['http', '/']) ? $rel->thumbnail : asset('storage/'.$rel->thumbnail) }}" alt="{{ $rel->name }}" class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-[#1063e9]/5"></div>
                            @endif
                            <div class="p-5 space-y-2">
                                <h3 class="font-bold text-sm text-gray-900 dark:text-white line-clamp-2">{{ $rel->name }}</h3>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-[#1063e9] font-extrabold text-sm">
                                        @if($rel->sale_price){{ number_format($rel->sale_price, 0, ',', '.') }}đ
                                        @elseif($rel->price > 0){{ number_format($rel->price, 0, ',', '.') }}đ
                                        @else <span class="text-emerald-600">Miễn phí</span>@endif
                                    </span>
                                    <span class="text-xs font-semibold text-gray-450">{{ $relLevel }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 dark:bg-gray-950 border-t border-gray-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="space-y-4">
                <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-10 w-auto">
                <p class="text-xs leading-relaxed text-gray-500">
                    Học viện đào tạo trực tuyến Vật lý Trị liệu và Phục hồi Chức năng lâm sàng hàng đầu tại Việt Nam.
                </p>
            </div>
            <div class="space-y-3">
                <h4 class="font-bold text-white text-sm">Chương Trình Đào Tạo</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Tất cả khóa học</a></li>
                    <li><a href="/#categories" class="hover:text-white transition">Chuyên khoa</a></li>
                    <li><a href="/#about" class="hover:text-white transition">Giới thiệu</a></li>
                </ul>
            </div>
            <div class="space-y-3">
                <h4 class="font-bold text-white text-sm">Liên Kết Nhanh</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('student.login') }}" class="hover:text-white transition">Cổng thông tin học viên</a></li>
                    <li><a href="/#faq" class="hover:text-white transition">Các câu hỏi thường gặp</a></li>
                </ul>
            </div>
            <div class="space-y-4">
                <h4 class="font-bold text-white text-sm">Tải Ứng Dụng Học Tập</h4>
                <div class="flex flex-col gap-2.5 max-w-[140px]">
                    <a href="#" class="block bg-black hover:bg-gray-800 text-white rounded-lg px-4 py-2 border border-gray-800 shadow-md">
                        <span class="block text-[8px] uppercase tracking-wider text-gray-400">Tải về trên</span>
                        <span class="block text-xs font-bold -mt-0.5">App Store</span>
                    </a>
                    <a href="#" class="block bg-black hover:bg-gray-800 text-white rounded-lg px-4 py-2 border border-gray-800 shadow-md">
                        <span class="block text-[8px] uppercase tracking-wider text-gray-400">Tải về trên</span>
                        <span class="block text-xs font-bold -mt-0.5">Google Play</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-[10px] text-gray-650">
            © 2026 CRM CRM Hainv. Bảo lưu mọi quyền học liệu lâm sàng.
        </div>
    </footer>
</div>
@endsection

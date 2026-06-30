@extends('layouts.fullscreen-layout', ['title' => 'Danh sách khóa học - CRM Hainv'])

@section('content')
@php
    $student = session('customer_id') ? \App\Models\Customer::find(session('customer_id')) : null;
    $levelMap = ['beginner' => 'Cơ bản', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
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
                <a href="{{ route('courses.index') }}" class="text-[#1063e9] dark:text-blue-400 transition">Khóa học</a>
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
                    <svg x-show="!$store.theme.theme || $store.theme.theme === 'light'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                    <svg x-show="$store.theme.theme === 'dark'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707-.707m0-12.728l.707.707m12.728 12.728l-.707-.707M6.343 12a6 6 0 1112 0 6 6 0 01-12 0z"></path>
                    </svg>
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
                <a href="{{ route('courses.index') }}" class="px-3 py-2.5 rounded-lg text-[#1063e9] dark:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Khóa học</a>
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
                <span class="text-white">Khóa học</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Danh Sách Khóa Học</h1>
        </div>
    </section>

    <!-- Main: Sidebar + Grid -->
    <section class="py-12 bg-gray-50 dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('courses.index') }}" class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                <!-- Sidebar Filters -->
                <aside class="lg:col-span-1 space-y-6 lg:sticky lg:top-6">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm khóa học..." class="w-full pl-10 pr-4 py-3 text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <!-- Price -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 space-y-3">
                        <h4 class="text-sm font-extrabold text-[#1063e9] uppercase tracking-wide">Học phí</h4>
                        @php $priceOpts = ['' => 'Tất cả', 'free' => 'Miễn phí', 'premium' => 'Trả phí']; @endphp
                        @foreach($priceOpts as $val => $label)
                            <label class="flex items-center gap-2.5 text-sm font-semibold text-gray-650 dark:text-gray-300 cursor-pointer">
                                <input type="radio" name="price" value="{{ $val }}" onchange="this.form.submit()" @checked(request('price', '') === $val) class="w-4 h-4 text-[#1063e9] focus:ring-blue-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>

                    <!-- Difficulty level -->
                    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 space-y-3">
                        <h4 class="text-sm font-extrabold text-[#1063e9] uppercase tracking-wide">Cấp độ</h4>
                        @php $levelOpts = ['' => 'Mọi cấp độ'] + $levelMap; @endphp
                        @foreach($levelOpts as $val => $label)
                            <label class="flex items-center gap-2.5 text-sm font-semibold text-gray-650 dark:text-gray-300 cursor-pointer">
                                <input type="radio" name="level" value="{{ $val }}" onchange="this.form.submit()" @checked(request('level', '') === $val) class="w-4 h-4 text-[#1063e9] focus:ring-blue-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 text-sm font-bold rounded-xl cursor-pointer">Áp dụng bộ lọc</button>
                </aside>

                <!-- Course Grid -->
                <div class="lg:col-span-3">
                    <!-- Result count + sort -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <p class="text-sm text-gray-550 dark:text-gray-400">
                            Tìm thấy <span class="font-extrabold text-gray-900 dark:text-white">{{ $courses->total() }}</span> khóa học cho bạn
                        </p>
                        <select name="sort" onchange="this.form.submit()" class="text-sm font-semibold bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                            <option value="" @selected(request('sort') === '')>Mới nhất</option>
                            <option value="popular" @selected(request('sort') === 'popular')>Phổ biến nhất</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá: Thấp → Cao</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá: Cao → Thấp</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($courses as $course)
                            @php $levelLabel = $levelMap[$course->difficulty_level] ?? 'Mọi cấp độ'; @endphp
                            <div class="bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-150 dark:border-gray-800 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                                <!-- Image -->
                                <a href="{{ route('courses.show', $course->slug) }}" class="relative block overflow-hidden group">
                                    @if($course->thumbnail)
                                        <img src="{{ \Illuminate\Support\Str::startsWith($course->thumbnail, ['http', '/']) ? $course->thumbnail : asset('storage/'.$course->thumbnail) }}" alt="{{ $course->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-48 bg-[#1063e9]/5 flex items-center justify-center text-[#1063e9]">
                                            <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 9.172V5L8 4z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <span class="absolute top-3 left-3 bg-gray-900/70 text-white font-bold text-[10px] px-2.5 py-1 rounded-full flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $course->product_type === 'course' ? 'KHÓA HỌC' : 'TÀI LIỆU' }}
                                    </span>
                                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-[#1063e9] text-white flex items-center justify-center shadow">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    </span>
                                </a>

                                <!-- Body -->
                                <div class="p-5 flex flex-col flex-1">
                                    <h3 class="font-bold text-gray-900 dark:text-white text-sm leading-snug line-clamp-2 hover:text-[#1063e9] transition mb-3" title="{{ $course->name }}">
                                        {{ $course->name }}
                                    </h3>

                                    <div class="flex items-center gap-4 text-xs font-semibold text-gray-450 dark:text-gray-500 mb-3">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            {{ $course->lessons_count }} Bài học
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                            {{ $levelLabel }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between mt-auto">
                                        <div class="text-[#1063e9] font-extrabold text-base">
                                            @if($course->sale_price)
                                                {{ number_format($course->sale_price, 0, ',', '.') }}đ
                                            @elseif($course->price > 0)
                                                {{ number_format($course->price, 0, ',', '.') }}đ
                                            @else
                                                <span class="text-emerald-600">Miễn phí</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1 text-xs font-bold text-gray-700 dark:text-gray-300">
                                            <svg class="w-3.5 h-3.5 fill-current text-amber-500" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            4.9
                                        </div>
                                    </div>

                                    <a href="{{ route('courses.show', $course->slug) }}" class="mt-4 block text-center border border-gray-200 dark:border-gray-700 hover:border-[#1063e9] hover:text-[#1063e9] text-gray-650 dark:text-gray-300 text-xs font-extrabold py-2.5 rounded-full transition cursor-pointer">
                                        Đăng ký ngay →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="md:col-span-2 py-16 text-center text-gray-400">
                                Không tìm thấy khóa học nào phù hợp với bộ lọc.
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($courses->hasPages())
                        <div class="mt-10">
                            {{ $courses->links() }}
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="py-16 bg-[#1063e9] text-white relative overflow-hidden">
        <div class="absolute w-[300px] h-[300px] bg-white/5 rounded-full blur-3xl -top-20 -left-20"></div>
        <div class="max-w-4xl mx-auto px-4 text-center space-y-6 relative z-10">
            <h2 class="text-3xl font-extrabold uppercase tracking-wide">Đồng Hành Cùng Hàng Nghìn Kỹ Thuật Viên</h2>
            <p class="text-sm text-blue-100 max-w-md mx-auto leading-relaxed">
                Nhận ngay tài liệu lượng giá đột quỵ và các kỹ thuật Phục hồi chức năng lâm sàng mới nhất hoàn toàn miễn phí.
            </p>
            <div class="max-w-md mx-auto">
                <div class="relative flex items-center bg-white rounded-full p-1 border border-gray-250 shadow-lg">
                    <input type="email" placeholder="Nhập địa chỉ email của bạn..." class="w-full pl-6 pr-32 py-3.5 bg-transparent border-none focus:outline-none text-sm text-gray-900 placeholder:text-gray-400">
                    <button type="button" class="absolute right-1 px-6 py-3 bg-[#1063e9] hover:bg-blue-700 text-white font-extrabold text-sm rounded-full transition cursor-pointer">Đăng Ký</button>
                </div>
            </div>
        </div>
    </section>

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
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Phục hồi thần kinh đột quỵ</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Cơ xương khớp cột sống</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Nhi khoa & Bại não trẻ em</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Xoa bóp bấm huyệt YHCT</a></li>
                </ul>
            </div>
            <div class="space-y-3">
                <h4 class="font-bold text-white text-sm">Liên Kết Nhanh</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('student.login') }}" class="hover:text-white transition">Cổng thông tin học viên</a></li>
                    <li><a href="/#faq" class="hover:text-white transition">Các câu hỏi thường gặp</a></li>
                    <li><a href="#" class="hover:text-white transition">Chính sách học liệu lâm sàng</a></li>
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

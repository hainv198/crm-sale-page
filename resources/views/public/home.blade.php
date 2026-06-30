@extends('layouts.fullscreen-layout', ['title' => 'CRM Hainv - Nền Tảng Bán Hàng & Đào Tạo Trực Tuyến'])

@section('content')
@php
    $student = session('customer_id') ? \App\Models\Customer::find(session('customer_id')) : null;
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    [x-cloak] { display: none !important; }

    .text-gradient {
        background: linear-gradient(135deg, #1063e9 0%, #0d9488 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .btn-primary {
        background: #1063e9;
        color: #ffffff;
        box-shadow: 0 10px 20px rgba(16, 99, 233, 0.15);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: #0d54c8;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(16, 99, 233, 0.25);
    }
    .btn-secondary {
        background: #ffffff;
        color: #1f2937;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    .btn-secondary:hover {
        background: #f9fafb;
        transform: translateY(-2px);
    }
    .pulse-btn { position: relative; }
    .pulse-btn::after {
        content: '';
        position: absolute;
        width: 100%; height: 100%;
        top: 0; left: 0;
        background: rgba(244, 63, 94, 0.4);
        border-radius: 50%;
        z-index: -1;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%   { transform: scale(1); opacity: 1; }
        100% { transform: scale(1.6); opacity: 0; }
    }
    .category-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .category-card:hover {
        background: #1063e9;
        transform: translateY(-8px);
        box-shadow: 0 20px 30px rgba(16, 99, 233, 0.15);
    }
    .category-card:hover h4 { color: #ffffff !important; }
    .category-card:hover span { color: rgba(255,255,255,0.7) !important; }
    .category-card:hover .icon-box { background: rgba(255,255,255,0.15) !important; color: #ffffff !important; }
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
                <a href="/" class="text-[#1063e9] dark:text-blue-400 hover:text-blue-700 transition">Trang chủ</a>
                <a href="/courses" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Sản phẩm & Khóa học</a>
                <a href="#categories" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Danh mục</a>
                <a href="#about" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Giới thiệu</a>
                <a href="#faq" class="text-gray-600 dark:text-gray-300 hover:text-[#1063e9] transition">Hỏi đáp</a>
            </nav>

            <div class="flex items-center gap-4">
                <div class="hidden lg:relative lg:block">
                    <input type="text" placeholder="Tìm kiếm sản phẩm..." class="w-48 px-4 py-2 text-xs bg-gray-100 dark:bg-gray-800 border-none rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all focus:w-60">
                    <svg class="w-4 h-4 text-gray-400 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <button @click="mobileOpen = !mobileOpen" class="md:hidden w-9 h-9 rounded-full bg-gray-150 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300 cursor-pointer" aria-label="Mở menu">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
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
                    <div class="flex items-center gap-3">
                        <a href="{{ route('student.dashboard') }}" class="btn-primary px-5 py-2.5 text-xs font-bold rounded-full cursor-pointer">
                            Vào học ngay
                        </a>
                        <form action="{{ route('student.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-gray-555 hover:text-red-500 transition cursor-pointer">Đăng xuất</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('student.login') }}" class="btn-primary px-6 py-2.5 text-xs font-bold rounded-full cursor-pointer">
                        Đăng ký / Đăng nhập
                    </a>
                @endif
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col gap-1 font-semibold text-sm">
                <a href="/" class="px-3 py-2.5 rounded-lg text-[#1063e9] dark:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Trang chủ</a>
                <a href="/courses" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Sản phẩm & Khóa học</a>
                <a href="#categories" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Danh mục</a>
                <a href="#about" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Giới thiệu</a>
                <a href="#faq" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Hỏi đáp</a>
                <div class="relative mt-2">
                    <input type="text" placeholder="Tìm kiếm sản phẩm..." class="w-full px-4 py-2.5 text-sm bg-gray-100 dark:bg-gray-800 border-none rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 text-gray-400 absolute right-4 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-[#0b2c66] to-[#1063e9]"></div>
            <!-- Decorative blobs -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-44 text-center">
                <span class="inline-block bg-white/10 text-blue-100 text-xs font-bold px-4 py-1.5 rounded-full mb-6 border border-white/20 tracking-widest uppercase">
                    Nền tảng bán hàng & đào tạo
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-white leading-tight max-w-4xl mx-auto drop-shadow-sm">
                    Mua Sắm Thông Minh —<br class="hidden sm:block">
                    Học Tập Không Giới Hạn
                </h1>
                <p class="mt-6 text-base sm:text-lg text-blue-50/90 max-w-2xl mx-auto font-medium leading-relaxed">
                    Khám phá hàng trăm sản phẩm chất lượng, khóa học chuyên sâu và tài liệu số. Đặt hàng nhanh, học ngay sau khi thanh toán.
                </p>
                <div class="mt-9 flex flex-wrap items-center justify-center gap-5">
                    <a href="#courses" class="btn-primary px-8 py-3.5 text-sm font-bold rounded-full cursor-pointer">
                        Khám phá ngay
                    </a>
                    <a href="{{ route('student.login') }}" class="btn-secondary px-8 py-3.5 text-sm font-bold rounded-full cursor-pointer flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Khu vực học viên
                    </a>
                </div>

                <!-- Stats bar -->
                <div class="mt-14 flex flex-wrap items-center justify-center gap-8 text-white/80">
                    <div class="text-center">
                        <div class="text-2xl font-extrabold text-white">1,200+</div>
                        <div class="text-xs mt-0.5 text-blue-200">Khách hàng</div>
                    </div>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div class="text-center">
                        <div class="text-2xl font-extrabold text-white">50+</div>
                        <div class="text-xs mt-0.5 text-blue-200">Sản phẩm & Khóa học</div>
                    </div>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div class="text-center">
                        <div class="text-2xl font-extrabold text-white">4.9★</div>
                        <div class="text-xs mt-0.5 text-blue-200">Đánh giá trung bình</div>
                    </div>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div class="text-center">
                        <div class="text-2xl font-extrabold text-white">100%</div>
                        <div class="text-xs mt-0.5 text-blue-200">Truy cập ngay sau mua</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overlapping feature cards -->
        <div class="relative z-20 max-w-5xl mx-auto px-4 -mt-16">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-xl border border-white/60 dark:border-gray-700/60 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center text-[#1063e9] shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-gray-900 dark:text-white">Mua hàng dễ dàng</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Thanh toán an toàn, xác nhận tức thì</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-xl border border-white/60 dark:border-gray-700/60 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-500/10 flex items-center justify-center text-teal-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-gray-900 dark:text-white">Học không giới hạn</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Truy cập khóa học mọi lúc, mọi nơi</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-xl border border-white/60 dark:border-gray-700/60 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center text-amber-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-gray-900 dark:text-white">Chứng chỉ hoàn thành</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Cấp chứng nhận sau khi hoàn tất</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="pt-28 pb-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-xl mx-auto mb-16 space-y-2">
                <span class="text-xs font-bold text-[#1063e9] uppercase tracking-widest block">QUY TRÌNH ĐƠN GIẢN</span>
                <h2 class="text-3xl font-extrabold text-gray-950 dark:text-white leading-tight">Chỉ 3 Bước Để Bắt Đầu</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center space-y-4 group">
                    <div class="w-20 h-20 bg-[#1063e9]/5 dark:bg-blue-500/10 rounded-full flex items-center justify-center text-[#1063e9] mx-auto group-hover:bg-[#1063e9] group-hover:text-white transition-all duration-350 shadow-md">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">Chọn Sản Phẩm</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-450 leading-relaxed max-w-xs mx-auto">
                        Duyệt qua danh mục sản phẩm, khóa học và tài liệu số phù hợp với nhu cầu của bạn.
                    </p>
                </div>

                <div class="text-center space-y-4 group">
                    <div class="w-20 h-20 bg-[#1063e9]/5 dark:bg-blue-500/10 rounded-full flex items-center justify-center text-[#1063e9] mx-auto group-hover:bg-[#1063e9] group-hover:text-white transition-all duration-350 shadow-md">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">Thanh Toán An Toàn</h3>
                    <p class="text-sm text-gray-550 dark:text-gray-450 leading-relaxed max-w-xs mx-auto">
                        Thanh toán qua chuyển khoản ngân hàng. Đơn hàng xác nhận tự động ngay sau khi nhận tiền.
                    </p>
                </div>

                <div class="text-center space-y-4 group">
                    <div class="w-20 h-20 bg-[#1063e9]/5 dark:bg-blue-500/10 rounded-full flex items-center justify-center text-[#1063e9] mx-auto group-hover:bg-[#1063e9] group-hover:text-white transition-all duration-350 shadow-md">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">Nhận & Sử Dụng Ngay</h3>
                    <p class="text-sm text-gray-550 dark:text-gray-450 leading-relaxed max-w-xs mx-auto">
                        Truy cập ngay vào khóa học hoặc nhận sản phẩm số qua hệ thống tự động sau khi thanh toán.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products & Courses Section -->
    <section id="courses" class="py-20 bg-gray-50 dark:bg-gray-950/20 border-t border-gray-150 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="space-y-2">
                    <span class="text-xs font-bold text-[#1063e9] uppercase tracking-widest block">NỔI BẬT</span>
                    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Sản Phẩm & Khóa Học</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    @php
                        $priceText = number_format($course->price, 0, ',', '.') . 'đ';
                        $hasSale = !empty($course->sale_price) && $course->sale_price > 0;
                        $salePriceText = $hasSale ? number_format($course->sale_price, 0, ',', '.') . 'đ' : '';
                    @endphp
                    <div class="bg-white dark:bg-gray-900 rounded-3xl overflow-hidden border border-gray-200/80 dark:border-gray-800/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full group">
                        <!-- Image -->
                        <div class="relative overflow-hidden aspect-video bg-gray-100 dark:bg-gray-800">
                            @if($course->image_path)
                                <img src="{{ asset('storage/' . $course->image_path) }}" alt="{{ $course->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl text-gray-400 dark:text-gray-600 font-semibold select-none">📚</div>
                            @endif
                        </div>
                        <!-- Body -->
                        <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
                            <div class="space-y-2">
                                <h3 class="font-extrabold text-lg text-gray-900 dark:text-white hover:text-[#1063e9] transition-colors line-clamp-2">
                                    <a href="{{ route('courses.show', $course->slug) }}">{{ $course->name }}</a>
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-450 line-clamp-3 leading-relaxed">
                                    {{ $course->short_description ?? $course->description }}
                                </p>
                            </div>
                            <!-- Price & Button -->
                            <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                                <div class="price-box">
                                    @if($hasSale)
                                        <span class="text-xs line-through text-gray-400 font-medium block">{{ $priceText }}</span>
                                        <span class="text-base font-extrabold text-red-500">{{ $salePriceText }}</span>
                                    @else
                                        <span class="text-base font-extrabold text-gray-900 dark:text-white">{{ $priceText }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('courses.show', $course->slug) }}" class="btn-primary px-5 py-2.5 text-xs font-bold rounded-xl cursor-pointer">
                                    Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white dark:bg-gray-900 rounded-3xl border border-dashed border-gray-300 dark:border-gray-800">
                        <span class="text-4xl block mb-2">📥</span>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Chưa có khóa học nào.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 bg-white dark:bg-gray-900 border-t border-gray-150 dark:border-gray-800">
        <div class="max-w-3xl mx-auto px-4">
            <div class="text-center mb-12 space-y-2">
                <span class="text-xs font-bold text-[#1063e9] uppercase tracking-widest block">GIẢI ĐÁP</span>
                <h2 class="text-3xl font-extrabold text-gray-950 dark:text-white leading-tight">Câu Hỏi Thường Gặp</h2>
            </div>
            <div class="space-y-4" x-data="{ active: null }">
                <div class="bg-gray-50 dark:bg-gray-800/40 border border-gray-200 dark:border-gray-800/80 rounded-2xl overflow-hidden transition-colors">
                    <button @click="active = active === 1 ? null : 1" class="w-full px-6 py-5 text-left font-bold text-sm text-gray-900 dark:text-white flex justify-between items-center focus:outline-none">
                        <span>Sau khi thanh toán bao lâu thì tôi có thể bắt đầu học?</span>
                        <span x-text="active === 1 ? '−' : '+'" class="text-lg font-bold text-gray-500"></span>
                    </button>
                    <div x-show="active === 1" x-cloak class="px-6 pb-5 text-xs text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-200 dark:border-gray-850/80 pt-4">
                        Hệ thống sẽ tự động duyệt đơn hàng ngay khi nhận được giao dịch chuyển khoản khớp cú pháp. Bạn sẽ nhận được email tài khoản học chỉ sau 1 - 2 phút.
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800/40 border border-gray-200 dark:border-gray-800/80 rounded-2xl overflow-hidden transition-colors">
                    <button @click="active = active === 2 ? null : 2" class="w-full px-6 py-5 text-left font-bold text-sm text-gray-900 dark:text-white flex justify-between items-center focus:outline-none">
                        <span>Tôi có được hỗ trợ 1:1 trong quá trình học không?</span>
                        <span x-text="active === 2 ? '−' : '+'" class="text-lg font-bold text-gray-500"></span>
                    </button>
                    <div x-show="active === 2" x-cloak class="px-6 pb-5 text-xs text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-200 dark:border-gray-850/80 pt-4">
                        Có! Đối với các gói học tập chuyên sâu, học viên sẽ được hỗ trợ giải đáp trực tiếp 1:1 online từ đội ngũ giảng viên và chuyên gia hỗ trợ trong suốt quá trình tham gia.
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800/40 border border-gray-200 dark:border-gray-800/80 rounded-2xl overflow-hidden transition-colors">
                    <button @click="active = active === 3 ? null : 3" class="w-full px-6 py-5 text-left font-bold text-sm text-gray-900 dark:text-white flex justify-between items-center focus:outline-none">
                        <span>Trợ lý Chatbot AI của hệ thống hỗ trợ những gì?</span>
                        <span x-text="active === 3 ? '−' : '+'" class="text-lg font-bold text-gray-500"></span>
                    </button>
                    <div x-show="active === 3" x-cloak class="px-6 pb-5 text-xs text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-200 dark:border-gray-850/80 pt-4">
                        Trợ lý AI được tích hợp tài liệu đào tạo chuyên môn của các khóa học. Sẵn sàng hỗ trợ trả lời thắc mắc, hướng dẫn thực hành và cung cấp thông tin khóa học 24/7.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50 dark:bg-gray-950/20 border-t border-gray-150 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative rounded-3xl overflow-hidden shadow-lg aspect-video bg-gray-200 dark:bg-gray-800 flex items-center justify-center p-6">
                    <img src="/images/logo/logo.svg" alt="CRM Hainv" class="max-h-full max-w-full object-contain dark:hidden">
                    <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="max-h-full max-w-full object-contain hidden dark:block">
                </div>
                <div class="space-y-6">
                    <span class="text-xs font-bold text-[#1063e9] uppercase tracking-widest block">GIỚI THIỆU</span>
                    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white leading-tight">Về CRM Hainv</h2>
                    <p class="text-sm text-gray-655 dark:text-gray-400 leading-relaxed">
                        Chúng tôi không chỉ là nơi cung cấp các video hướng dẫn chung chung. CRM Hainv đem đến giải pháp học tập tối ưu, đồng hành sát sao qua các buổi thảo luận trực tiếp và có trợ lý AI thông minh sẵn sàng hỗ trợ bạn thực hành 24/7.
                    </p>
                    <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2">🟢 <strong>Giảng viên chuyên môn:</strong> Đội ngũ giàu kinh nghiệm thực tế.</li>
                        <li class="flex items-center gap-2">🟢 <strong>Hỗ trợ liên tục:</strong> Đảm bảo giải đáp thắc mắc của học viên nhanh chóng.</li>
                        <li class="flex items-center gap-2">🟢 <strong>Chương trình chuẩn hóa:</strong> Lộ trình học rõ ràng, thực hành bài bản.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800/80 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <div class="flex justify-center">
                <img src="/images/logo/logo.svg" alt="CRM Hainv" class="h-10 w-auto block dark:hidden">
                <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-10 w-auto hidden dark:block">
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 max-w-md mx-auto leading-relaxed">
                CRM Hainv - Nền tảng Đào tạo và Bán hàng trực tuyến thông minh.<br>
                Bản quyền © {{ date('Y') }} CRM Hainv. Bảo lưu mọi quyền.
            </p>
        </div>
    </footer>

</div>
@endsection
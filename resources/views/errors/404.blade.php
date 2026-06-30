@extends('layouts.fullscreen-layout', ['title' => 'Không tìm thấy trang'])

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

<div class="relative min-h-screen flex flex-col items-center justify-center px-6 overflow-hidden bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-100">
    <!-- Background blur effects -->
    <div class="absolute w-[500px] h-[500px] bg-blue-500/10 rounded-full blur-3xl -top-40 -left-40"></div>
    <div class="absolute w-[500px] h-[500px] bg-fuchsia-500/10 rounded-full blur-3xl -bottom-40 -right-40"></div>

    <!-- Top logo -->
    <a href="/" class="absolute top-8 left-1/2 -translate-x-1/2 z-10">
        <img src="/images/logo/logo.svg" alt="CRM Hainv" class="h-10 w-auto block dark:hidden">
        <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-10 w-auto hidden dark:block">
    </a>

    <div class="relative z-10 text-center max-w-lg">
        <h1 class="text-[7rem] sm:text-[9rem] font-extrabold leading-none bg-gradient-to-r from-[#1063e9] via-fuchsia-500 to-rose-500 bg-clip-text text-transparent">
            404
        </h1>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mt-2">Không tìm thấy trang</h2>
        <p class="text-sm sm:text-base text-gray-550 dark:text-gray-400 mt-4 leading-relaxed">
            Trang bạn tìm kiếm không tồn tại, đã bị di chuyển hoặc đường dẫn không chính xác.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
            <a href="/" class="px-7 py-3 bg-[#1063e9] hover:bg-[#0d54c8] text-white text-sm font-bold rounded-full shadow-lg shadow-blue-500/20 transition cursor-pointer">
                Về trang chủ
            </a>
            <a href="{{ route('courses.index') }}" class="px-7 py-3 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:border-[#1063e9] hover:text-[#1063e9] text-gray-700 dark:text-gray-300 text-sm font-bold rounded-full transition cursor-pointer">
                Xem khóa học
            </a>
        </div>
    </div>

    <p class="absolute bottom-6 left-1/2 -translate-x-1/2 text-[11px] text-gray-400 dark:text-gray-600">
        © {{ date('Y') }} CRM CRM Hainv
    </p>
</div>
@endsection

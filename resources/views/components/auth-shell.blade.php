@props(['heading' => '', 'sub' => '', 'showAlerts' => true])

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

<div class="min-h-screen flex bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-100 transition-colors">
    <!-- Left: Brand panel (desktop only) -->
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-[#0b2c66] via-[#1063e9] to-fuchsia-600 p-12 flex-col justify-between">
        <div class="absolute w-[420px] h-[420px] bg-white/10 rounded-full blur-3xl -top-32 -left-20"></div>
        <div class="absolute w-[320px] h-[320px] bg-rose-400/20 rounded-full blur-3xl -bottom-24 -right-10"></div>

        <a href="/" class="relative z-10 inline-block">
            <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-11 w-auto">
        </a>

        <div class="relative z-10 space-y-4 text-white">
            <h2 class="text-3xl font-extrabold leading-tight">Học Phục hồi Chức năng <br>chuẩn y khoa, mọi lúc mọi nơi</h2>
            <p class="text-blue-50/90 text-sm leading-relaxed max-w-md">
                Cổng học tập trực tuyến của Học viện CRM Hainv — nơi Bác sĩ, Kỹ thuật viên và học viên truy cập bài giảng, nộp bài thực hành và nhận chứng chỉ.
            </p>
            <div class="flex items-center gap-6 pt-4">
                <div><div class="text-2xl font-extrabold">5.000+</div><div class="text-xs text-blue-100">Học viên</div></div>
                <div><div class="text-2xl font-extrabold">120+</div><div class="text-xs text-blue-100">Bài giảng lâm sàng</div></div>
                <div><div class="text-2xl font-extrabold">4.9★</div><div class="text-xs text-blue-100">Đánh giá</div></div>
            </div>
        </div>

        <p class="relative z-10 text-[11px] text-blue-100/70">© 2026 CRM CRM Hainv.</p>
    </div>

    <!-- Right: Form area -->
    <div class="w-full lg:w-1/2 flex flex-col p-6 sm:p-10">
        <!-- Top bar: mobile logo + theme toggle -->
        <div class="flex items-center justify-between">
            <a href="/" class="lg:hidden flex items-center">
                <img src="/images/logo/logo.svg" alt="CRM Hainv" class="h-9 w-auto block dark:hidden">
                <img src="/images/logo/logo-dark.svg" alt="CRM Hainv" class="h-9 w-auto hidden dark:block">
            </a>
            <span class="hidden lg:block"></span>
            <button @click="$store.theme.toggle()" class="w-9 h-9 rounded-full bg-gray-150 dark:bg-gray-800 flex items-center justify-center text-gray-500 dark:text-gray-400 cursor-pointer">
                <svg x-show="!$store.theme.theme || $store.theme.theme === 'light'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                <svg x-show="$store.theme.theme === 'dark'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707-.707m0-12.728l.707.707m12.728 12.728l-.707-.707M6.343 12a6 6 0 1112 0 6 6 0 01-12 0z"></path></svg>
            </button>
        </div>

        <!-- Centered card -->
        <div class="flex-1 flex items-center justify-center">
            <div class="w-full max-w-md space-y-6 py-10">
                <div class="text-center space-y-2">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">{{ $heading }}</h1>
                    @if($sub)
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $sub }}</p>
                    @endif
                </div>

                @if($showAlerts)
                    @if($errors->any() || session('error'))
                        <div class="bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 p-4 rounded-xl text-sm space-y-1">
                            @if(session('error'))<p>{{ session('error') }}</p>@endif
                            @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/50 text-emerald-600 dark:text-emerald-400 p-4 rounded-xl text-sm">
                            {{ session('success') }}
                        </div>
                    @endif
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>
</div>

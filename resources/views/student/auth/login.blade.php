@extends('layouts.fullscreen-layout', ['title' => 'Đăng nhập Học viên'])

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<x-auth-shell heading="Đăng nhập học viên" sub="Chọn phương thức đăng nhập bên dưới">
    <div x-data="{ activeTab: '{{ old('password') || $errors->has('password') ? 'password' : 'otp' }}' }" class="space-y-6">
        <!-- Tab buttons -->
        <div class="flex border-b border-gray-200 dark:border-gray-700">
            <button @click="activeTab = 'otp'" :class="activeTab === 'otp' ? 'border-blue-500 text-blue-600 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="flex-1 py-3 text-center border-b-2 text-sm transition cursor-pointer">
                Đăng nhập OTP (Email)
            </button>
            <button @click="activeTab = 'password'" :class="activeTab === 'password' ? 'border-blue-500 text-blue-600 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="flex-1 py-3 text-center border-b-2 text-sm transition cursor-pointer">
                Đăng nhập Mật khẩu
            </button>
        </div>

        @if ($errors->any())
            <div class="p-4 text-sm text-red-750 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-400 dark:border-red-500/20">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tab 1: OTP Login Form -->
        <div x-show="activeTab === 'otp'">
            <form action="{{ route('student.login.send_otp') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Địa chỉ Email</label>
                    <input type="email" name="email" id="email" required placeholder="example@domain.com" value="{{ old('email') }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition placeholder:text-gray-400">
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-[#1063e9] hover:bg-[#0d54c8] text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition cursor-pointer">
                    Gửi mã OTP đăng nhập
                </button>
            </form>
        </div>

        <!-- Tab 2: Password Login Form -->
        <div x-show="activeTab === 'password'" x-cloak>
            <form action="{{ route('student.login.password') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email_pass" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Địa chỉ Email</label>
                    <input type="email" name="email" id="email_pass" required placeholder="example@domain.com" value="{{ old('email') }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition placeholder:text-gray-400">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Mật khẩu</label>
                        <span class="text-xs text-gray-400 dark:text-gray-500 italic">Mặc định là SĐT đã đăng ký</span>
                    </div>
                    <input type="password" name="password" id="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition placeholder:text-gray-400">
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-[#1063e9] hover:bg-[#0d54c8] text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition cursor-pointer">
                    Đăng nhập
                </button>
            </form>
        </div>
    </div>

    <div class="space-y-3 mt-6">
        <div class="text-center text-sm">
            <a href="{{ route('student.password.request') }}" class="text-[#1063e9] dark:text-blue-400 hover:underline font-semibold">Không đăng nhập được?</a>
        </div>
        <div class="text-center text-sm text-gray-500 dark:text-gray-400">
            Chưa có tài khoản?
            <a href="{{ route('student.register') }}" class="text-[#1063e9] dark:text-blue-400 hover:underline font-bold">Đăng ký học</a>
        </div>
        <p class="text-center text-xs text-gray-400 dark:text-gray-500">Chỉ dành cho học viên đã đăng ký và hoàn tất thanh toán.</p>
    </div>
</x-auth-shell>
@endsection

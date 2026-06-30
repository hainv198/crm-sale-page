@extends('layouts.fullscreen-layout', ['title' => 'Xác thực mã OTP'])

@section('content')
<x-auth-shell heading="Xác thực OTP">
    <p class="text-center text-sm text-gray-500 dark:text-gray-400 -mt-2">
        Nhập mã OTP 6 chữ số vừa gửi tới<br>
        <span class="font-semibold text-gray-700 dark:text-gray-200">{{ session('student_login_email') }}</span>
    </p>

    <form action="{{ route('student.login.verify_otp') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="otp" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2 text-center">Mã xác thực OTP</label>
            <input type="text" name="otp" id="otp" required maxlength="6" placeholder="••••••" pattern="[0-9]{6}" inputmode="numeric" autofocus
                class="w-full text-center tracking-[0.5em] text-2xl font-bold px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition placeholder:text-gray-300 dark:placeholder:text-gray-700">
        </div>

        <button type="submit" class="w-full py-3 px-4 bg-[#1063e9] hover:bg-[#0d54c8] text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition cursor-pointer">
            Đăng nhập hệ thống
        </button>
    </form>

    <div class="flex items-center justify-between text-sm">
        <a href="{{ route('student.login') }}" class="text-[#1063e9] dark:text-blue-400 hover:underline font-semibold">← Quay lại nhập Email</a>
        <form action="{{ route('student.login') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="email" value="{{ session('student_login_email') }}">
            <button type="submit" class="text-gray-500 hover:text-[#1063e9] dark:text-gray-400 dark:hover:text-blue-400 hover:underline transition cursor-pointer">Gửi lại mã</button>
        </form>
    </div>
</x-auth-shell>
@endsection

@extends('layouts.fullscreen-layout', ['title' => 'Đăng ký học viên'])

@section('content')
<x-auth-shell heading="Đăng ký học" sub="Tài khoản học viên được tạo tự động khi bạn đăng ký một khóa học">
    <div class="bg-blue-50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/40 rounded-2xl p-5 text-sm text-gray-650 dark:text-gray-300 leading-relaxed">
        <p class="font-bold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
            <svg class="w-5 h-5 text-[#1063e9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Đăng nhập bằng OTP, không cần mật khẩu
        </p>
        Hệ thống không yêu cầu tạo mật khẩu. Sau khi bạn đăng ký và hoàn tất thanh toán một khóa học, tài khoản học viên gắn với email của bạn sẽ được kích hoạt. Khi đó chỉ cần đăng nhập bằng mã OTP gửi về email.
    </div>

    <ol class="space-y-3 text-sm">
        <li class="flex items-start gap-3">
            <span class="w-6 h-6 shrink-0 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center font-extrabold text-xs">1</span>
            <span class="text-gray-650 dark:text-gray-300">Chọn khóa học bạn muốn theo học và hoàn tất đăng ký/thanh toán.</span>
        </li>
        <li class="flex items-start gap-3">
            <span class="w-6 h-6 shrink-0 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center font-extrabold text-xs">2</span>
            <span class="text-gray-650 dark:text-gray-300">Tài khoản học viên được tạo tự động theo email bạn đã dùng khi đăng ký.</span>
        </li>
        <li class="flex items-start gap-3">
            <span class="w-6 h-6 shrink-0 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center font-extrabold text-xs">3</span>
            <span class="text-gray-650 dark:text-gray-300">Quay lại đây, đăng nhập bằng OTP để vào lớp học.</span>
        </li>
    </ol>

    <a href="{{ route('courses.index') }}" class="w-full py-3 px-4 bg-[#1063e9] hover:bg-[#0d54c8] text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition text-center block cursor-pointer">
        Xem danh sách khóa học
    </a>

    <div class="text-center text-sm text-gray-500 dark:text-gray-400">
        Đã mua khóa học rồi?
        <a href="{{ route('student.login') }}" class="text-[#1063e9] dark:text-blue-400 hover:underline font-bold">Đăng nhập</a>
    </div>
</x-auth-shell>
@endsection

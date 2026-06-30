@extends('layouts.fullscreen-layout', ['title' => 'Không đăng nhập được?'])

@section('content')
<x-auth-shell heading="Không đăng nhập được?" sub="Hệ thống đăng nhập bằng OTP nên không có mật khẩu để khôi phục">
    <div class="bg-amber-50 dark:bg-amber-950/20 border border-amber-100 dark:border-amber-900/40 rounded-2xl p-5 text-sm text-gray-650 dark:text-gray-300 leading-relaxed">
        Bạn <span class="font-bold text-gray-900 dark:text-white">không cần mật khẩu</span>. Mỗi lần đăng nhập, hệ thống gửi một mã OTP mới về email đã dùng khi mua khóa học. Nếu chưa nhận được mã, hãy thử các bước dưới đây.
    </div>

    <ul class="space-y-3 text-sm">
        <li class="flex items-start gap-3">
            <span class="w-5 h-5 mt-0.5 shrink-0 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-600">✓</span>
            <span class="text-gray-650 dark:text-gray-300">Kiểm tra hộp thư <b>Spam / Quảng cáo</b> — email OTP có thể bị lọc vào đó.</span>
        </li>
        <li class="flex items-start gap-3">
            <span class="w-5 h-5 mt-0.5 shrink-0 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-600">✓</span>
            <span class="text-gray-650 dark:text-gray-300">Đảm bảo nhập đúng <b>email đã dùng khi đăng ký/thanh toán</b> khóa học.</span>
        </li>
        <li class="flex items-start gap-3">
            <span class="w-5 h-5 mt-0.5 shrink-0 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-600">✓</span>
            <span class="text-gray-650 dark:text-gray-300">Mã OTP có hiệu lực trong thời gian ngắn — nếu hết hạn, hãy bấm <b>gửi lại mã</b>.</span>
        </li>
    </ul>

    <a href="{{ route('student.login') }}" class="w-full py-3 px-4 bg-[#1063e9] hover:bg-[#0d54c8] text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition text-center block cursor-pointer">
        Thử đăng nhập lại
    </a>

    <div class="text-center text-sm text-gray-500 dark:text-gray-400">
        Vẫn cần hỗ trợ?
        <a href="/#faq" class="text-[#1063e9] dark:text-blue-400 hover:underline font-bold">Liên hệ tư vấn</a>
    </div>
</x-auth-shell>
@endsection

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $order->status === 'paid' || $order->status === 'success' ? ($course->thank_you_title ?? 'Đăng ký thành công!') : 'Đơn hàng đang chờ thanh toán' }}</title>
    
    <!-- Tailwind CSS v4 & Google Fonts Inter -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        @keyframes scaleIn {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes checkmark {
            0% { stroke-dashoffset: 50; }
            100% { stroke-dashoffset: 0; }
        }
        .animate-scale-in {
            animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .animate-draw {
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: checkmark 0.6s ease-in-out 0.2s forwards;
        }
    </style>
    @include('layouts.partials.tracking-scripts')
</head>
<body class="min-h-full flex flex-col">
    @include('layouts.partials.tracking-noscript')

    <!-- Progress Indicator Header -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <img src="/images/logo/logo-icon.svg" alt="Logo" class="h-8 w-8 object-contain">
                <span class="font-bold text-gray-900 text-lg">CRM Hainv CRM</span>
            </div>
            
            <!-- Steps -->
            <div class="flex items-center gap-2 text-sm font-medium">
                <div class="flex items-center gap-1.5 text-green-600">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-green-50 text-xs font-bold border border-green-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </span>
                    <span>Đăng ký</span>
                </div>
                <div class="w-8 h-px bg-green-200"></div>
                <div class="flex items-center gap-1.5 text-green-600">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-green-50 text-xs font-bold border border-green-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </span>
                    <span>Thanh toán</span>
                </div>
                <div class="w-8 h-px bg-green-200"></div>
                <div class="flex items-center gap-1.5 text-brand-500">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-brand-50 text-xs font-bold border border-brand-200">3</span>
                    <span>Hoàn thành</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Thank You Container -->
    <main class="flex-1 max-w-3xl w-full mx-auto px-4 py-12 sm:py-16 flex flex-col items-center">
        
        <div class="w-full bg-white rounded-3xl border border-gray-200 p-8 sm:p-12 shadow-md animate-scale-in text-center">
            
            @if($order->status === 'paid' || $order->status === 'success')
                <!-- Purchase Tracking -->
                @php
                    $fbPixelId = \App\Models\Setting::get('facebook_pixel_id');
                    $tiktokPixelId = \App\Models\Setting::get('tiktok_pixel_id');
                @endphp
                @if($fbPixelId)
                    <script>
                    fbq('track', 'Purchase', {
                        value: {{ $order->final_amount }},
                        currency: 'VND',
                        content_name: '{{ addslashes($order->course?->name) }}',
                        content_type: 'product',
                        content_ids: ['{{ $order->course_id }}']
                    });
                    </script>
                @endif
                @if($tiktokPixelId)
                    <script>
                    ttq.track('CompletePayment', {
                        content_name: '{{ addslashes($order->course?->name) }}',
                        content_id: '{{ $order->course_id }}',
                        content_type: 'product',
                        value: {{ $order->final_amount }},
                        currency: 'VND'
                    });
                    </script>
                @endif
                <!-- SUCCESS VIEW -->
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-green-50 text-green-500 mb-6 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-100 opacity-75"></span>
                    <svg class="w-10 h-10 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path class="animate-draw" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mb-3">
                    {{ $course->thank_you_title ?? 'Đăng ký thành công!' }}
                </h1>
                
                <div class="max-w-xl mx-auto text-sm sm:text-base text-gray-600 leading-relaxed mb-8">
                    {!! nl2br(e($course->thank_you_success_message ?? 'Cảm ơn bạn đã hoàn tất đăng ký khóa học. Chào mừng bạn gia nhập cộng đồng CRM Hainv!')) !!}
                </div>

                @if($course->zalo_group_url)
                    <!-- Join Zalo Button -->
                    <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100 max-w-lg mx-auto mb-8 shadow-xs">
                        <h4 class="font-bold text-blue-900 text-sm mb-2 flex items-center justify-center gap-1.5">
                            <span class="inline-block w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                            Bước tiếp theo: Tham gia nhóm học tập Zalo
                        </h4>
                        <p class="text-xs text-blue-700 leading-relaxed mb-4">Mọi thông báo về lịch học trực tiếp qua Zoom, bài tập tài liệu và hỗ trợ chuyên môn đều được gửi trong nhóm này.</p>
                        
                        <a href="{{ $course->zalo_group_url }}" id="btn-join-zalo" target="_blank" style="background-color: #0068ff;" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 text-base font-extrabold text-white rounded-xl hover:bg-blue-700 shadow-md shadow-blue-600/20 hover:shadow-blue-700/30 transition duration-200 cursor-pointer">
                            <svg class="w-5 h-5 shrink-0 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12c0 2.2.72 4.23 1.94 5.88l-1.44 4.3 4.4-1.4C8.42 21.43 10.15 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/>
                            </svg>
                            Tham gia Nhóm Zalo Học Tập
                        </a>
                    </div>
                @endif
                
            @else
                <!-- PENDING VIEW -->
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-amber-50 text-amber-500 mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mb-3">
                    Đăng ký đang được xử lý
                </h1>
                
                <div class="max-w-xl mx-auto text-sm sm:text-base text-gray-600 leading-relaxed mb-8">
                    {!! nl2br(e($course->thank_you_pending_message ?? 'Cảm ơn bạn đã đăng ký khóa học. Đơn hàng của bạn hiện đang ở trạng thái chờ thanh toán. Vui lòng thanh toán chuyển khoản để hệ thống kích hoạt tài khoản của bạn.')) !!}
                </div>

                <div class="max-w-lg mx-auto mb-8">
                    <a href="{{ route('checkout.payment', ['order_code' => $order->order_code]) }}" id="btn-go-to-payment" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 text-base font-extrabold text-white rounded-xl bg-brand-500 hover:bg-brand-600 shadow-md shadow-brand-500/20 hover:shadow-brand-600/30 transition duration-200 cursor-pointer">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                        </svg>
                        Đi tới trang quét mã QR thanh toán
                    </a>
                </div>
            @endif

            <!-- Order information summary -->
            <div class="border-t border-gray-150 pt-8 mt-4 text-left">
                <h3 class="font-bold text-gray-900 text-sm mb-4">Chi tiết thông tin đăng ký</h3>
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-xs text-gray-600">
                    <div>
                        <span class="block text-gray-400">Khóa học:</span>
                        <span class="font-bold text-gray-800">{{ $order->course?->name ?? 'Khóa học đã bị xóa' }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">Mã đơn hàng:</span>
                        <span class="font-bold text-gray-800 tracking-wider">{{ $order->order_code }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">Học viên:</span>
                        <span class="font-semibold text-gray-800">{{ $order->customer?->name ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">Số điện thoại:</span>
                        <span class="font-semibold text-gray-800">{{ $order->customer?->phone ?? 'N/A' }}</span>
                    </div>
                    @if($order->customer?->email)
                        <div>
                            <span class="block text-gray-400">Địa chỉ Email:</span>
                            <span class="font-semibold text-gray-800">{{ $order->customer->email }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="block text-gray-400">Giá trị thanh toán:</span>
                        <span class="font-bold text-brand-500 text-sm">{{ number_format($order->final_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">Hình thức thanh toán:</span>
                        <span class="font-semibold text-gray-800">Chuyển khoản QR (VietQR)</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">Trạng thái thanh toán:</span>
                        <span class="inline-flex items-center gap-1 font-bold {{ $order->status === 'paid' || $order->status === 'success' ? 'text-green-600' : 'text-amber-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $order->status === 'paid' || $order->status === 'success' ? 'bg-green-600 animate-pulse' : 'bg-amber-600 animate-pulse' }}"></span>
                            {{ $order->status === 'paid' || $order->status === 'success' ? 'Đã hoàn tất thanh toán' : 'Đang chờ giao dịch chuyển khoản' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Support Details -->
            @if($course->support_phone)
                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                    <span>Bạn cần hỗ trợ thêm? Liên hệ chúng tôi:</span>
                    <a href="tel:{{ $course->support_phone }}" class="inline-flex items-center gap-1.5 font-bold text-brand-600 hover:underline">
                        <svg class="w-4 h-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        Hotline: {{ $course->support_phone }}
                    </a>
                </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 mt-12">
        <div class="max-w-5xl mx-auto px-4 text-center text-xs text-gray-400">
            <p>© 2026 CRM Hainv. Bảo lưu mọi quyền.</p>
        </div>
    </footer>

</body>
</html>

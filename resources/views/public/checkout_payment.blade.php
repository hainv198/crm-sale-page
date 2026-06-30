<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán đơn hàng: {{ $order->order_code }}</title>
    
    <!-- Tailwind CSS v4 & Google Fonts Inter -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @include('layouts.partials.tracking-scripts')
</head>
<body class="min-h-screen flex flex-col justify-start md:justify-center items-center py-8 px-4 bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 relative overflow-x-hidden">
    @include('layouts.partials.tracking-noscript')

    <!-- Decorative Blur Orbs -->
    <div class="fixed -top-40 -left-40 w-96 h-96 rounded-full bg-brand-500/5 blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-40 -right-40 w-96 h-96 rounded-full bg-amber-500/5 blur-3xl pointer-events-none"></div>

    <!-- Payment Main Card Container -->
    <div class="max-w-4xl w-full bg-white rounded-[32px] p-6 sm:p-8 border border-gray-100 shadow-2xl shadow-gray-200/50 relative z-10">
        
        <!-- Two-column Grid for larger screens (md and above) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">
            
            <!-- Left Column: QR Code & Status Info (5/12 columns) -->
            <div class="md:col-span-5 flex flex-col items-center justify-between space-y-6 border-b md:border-b-0 md:border-r border-gray-100 pb-6 md:pb-0 md:pr-8">
                
                <div class="w-full flex flex-col items-center space-y-4">
                    <!-- Status Indicator Pill -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-amber-500/10 text-amber-700 border border-amber-500/20 rounded-full text-[11px] font-bold">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                        </span>
                        Chờ chuyển khoản thanh toán
                    </div>

                    <!-- Central VietQR Display Box with Scanner Frame -->
                    <div class="relative w-full p-6 border border-gray-150/40 rounded-3xl bg-gray-50/50 shadow-inner flex flex-col items-center group">
                        <!-- Target corners to simulate scanner -->
                        <div class="absolute top-4 left-4 w-4 h-4 border-t-2 border-l-2 border-brand-500 rounded-tl-md"></div>
                        <div class="absolute top-4 right-4 w-4 h-4 border-t-2 border-r-2 border-brand-500 rounded-tr-md"></div>
                        <div class="absolute bottom-4 left-4 w-4 h-4 border-b-2 border-l-2 border-brand-500 rounded-bl-md"></div>
                        <div class="absolute bottom-4 right-4 w-4 h-4 border-b-2 border-r-2 border-brand-500 rounded-br-md"></div>

                        <div class="p-3 bg-white rounded-2xl shadow-sm border border-gray-100 transition-transform duration-300 group-hover:scale-[1.03]">
                            <img src="{{ $vietQrUrl }}" alt="VietQR Code" class="w-full max-w-[200px] aspect-square object-contain rounded-lg">
                        </div>
                        
                        <p class="text-[10px] text-gray-400 font-medium mt-3 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-brand-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 20h2a2 2 0 002-2v-2m-2-8V4a2 2 0 00-2-2h-2m-2 2H8a2 2 0 00-2 2v2m2 8H6a2 2 0 01-2-2v-2"></path></svg>
                            Quét mã để thanh toán nhanh
                        </p>
                    </div>
                </div>

                <!-- Automated Status Checker Spinner -->
                <div class="flex items-center justify-center gap-2.5 text-xs text-gray-500 py-2 font-light">
                    <svg class="animate-spin h-4 w-4 text-brand-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Đang tự động kiểm tra...</span>
                </div>
            </div>

            <!-- Right Column: Details & Instructions (7/12 columns) -->
            <div class="md:col-span-7 flex flex-col justify-between space-y-5 text-left">
                
                <div class="space-y-4">
                    <!-- Title & Subtitle -->
                    <div class="space-y-2">
                        <h1 class="text-xl md:text-2xl font-extrabold text-gray-900 tracking-tight leading-tight">
                            Mã đơn: <span class="select-all">{{ $order->order_code }}</span>
                        </h1>
                        <p class="text-[11px] text-gray-500 leading-relaxed font-light">
                            Đơn hàng của bạn đã được khởi tạo. Vui lòng chuyển khoản ngân hàng theo thông tin chi tiết dưới đây.
                        </p>
                    </div>

                    <!-- Bank details Table -->
                    <div class="border border-gray-150/50 bg-gray-50/10 rounded-2xl p-4 text-xs space-y-3">
                        <!-- Beneficiary Bank -->
                        <div class="flex items-center justify-between py-1.5 border-b border-gray-100/50">
                            <span class="text-gray-400 font-medium">Ngân hàng thụ hưởng:</span>
                            <span class="font-bold text-gray-800 text-right">
                                @if($bankId === 'MB')
                                    Ngân hàng TMCP Quân Đội (MB Bank)
                                @elseif($bankId === 'TCB')
                                    Techcombank (TCB)
                                @else
                                    {{ $bankId }} Bank
                                @endif
                            </span>
                        </div>
                        
                        <!-- Account Holder -->
                        <div class="flex items-center justify-between py-1.5 border-b border-gray-100/50">
                            <span class="text-gray-400 font-medium">Chủ tài khoản:</span>
                            <span class="font-bold text-gray-800 text-right uppercase">{{ $bankAccountName }}</span>
                        </div>
                        
                        <!-- Account Number -->
                        <div class="flex items-center justify-between py-1.5 border-b border-gray-100/50">
                            <span class="text-gray-400 font-medium">Số tài khoản:</span>
                            <div class="flex items-center gap-2">
                                <span id="bank-account" class="font-bold text-gray-800 tracking-wider text-sm">{{ $bankAccount }}</span>
                                <button onclick="copyText('bank-account', this)" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-brand-600 bg-brand-50 hover:bg-brand-100 rounded-md border border-brand-200/20 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m-2 4h5m0 0l-2-2m2 2l-2 2"></path></svg>
                                    Copy
                                </button>
                            </div>
                        </div>
                        
                        <!-- Amount -->
                        <div class="flex items-center justify-between py-1.5 border-b border-gray-100/50">
                            <span class="text-gray-400 font-medium">Số tiền chuyển khoản:</span>
                            <div class="flex items-center gap-2">
                                <span id="payment-amount" class="font-extrabold text-[#ef4444] text-sm">{{ number_format($order->final_amount, 0, ',', '.') }} đ</span>
                                <span id="payment-amount-raw" class="hidden">{{ (int) $order->final_amount }}</span>
                                <button onclick="copyText('payment-amount-raw', this)" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-brand-600 bg-brand-50 hover:bg-brand-100 rounded-md border border-brand-200/20 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m-2 4h5m0 0l-2-2m2 2l-2 2"></path></svg>
                                    Copy
                                </button>
                            </div>
                        </div>
                        
                        <!-- Transfer Content / Memo -->
                        <div class="flex flex-col gap-1.5 p-3.5 bg-blue-50/50 border border-blue-200/50 rounded-2xl">
                            <span class="text-blue-800 font-extrabold text-[10px] uppercase tracking-wider">Nội dung chuyển khoản (BẮT BUỘC):</span>
                            <div class="flex items-center justify-between bg-white border border-blue-200/30 p-2.5 rounded-xl">
                                <span id="payment-memo" class="font-extrabold text-blue-900 tracking-wider text-sm select-all font-mono">{{ $order->payment_content }}</span>
                                <button onclick="copyText('payment-memo', this)" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[10px] font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m-2 4h5m0 0l-2-2m2 2l-2 2"></path></svg>
                                    Copy
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Alert Banner -->
                    <div class="bg-amber-50/70 border border-amber-200/40 rounded-2xl p-4 text-[11px] text-amber-800 space-y-1">
                        <h4 class="font-extrabold flex items-center gap-1 text-amber-900">
                            <svg class="w-4 h-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Lưu ý quan trọng:
                        </h4>
                        <p class="leading-relaxed text-amber-700 font-light">
                            Vui lòng ghi **chính xác** nội dung chuyển khoản là <span class="font-bold text-amber-900 font-mono bg-white px-1.5 py-0.5 rounded border border-amber-200/20 whitespace-nowrap">{{ $order->payment_content }}</span>. Hệ thống sẽ tự động duyệt đơn hàng sau 1-2 phút khi nhận được tiền. Ghi sai nội dung có thể làm đơn hàng bị duyệt trễ hoặc thất lạc.
                        </p>
                    </div>
                </div>

                <!-- Manual verification CTA button -->
                <div class="pt-2">
                    <button onclick="checkStatusManual()" id="btn-manual-verify" class="w-full inline-flex items-center justify-center px-6 py-4 text-xs font-bold text-white rounded-2xl bg-gradient-to-r from-gray-900 to-slate-800 hover:from-black hover:to-slate-900 shadow-md shadow-gray-900/10 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                        Tôi đã chuyển khoản xong, xem kết quả
                    </button>
                </div>
                
            </div>
            
        </div>

    </div>

    <!-- JS Helper and Polling scripts -->
    <script>
        // Copy text to clipboard
        function copyText(elementId, triggerButton) {
            const element = document.getElementById(elementId);
            const text = element.textContent || element.innerText;
            
            navigator.clipboard.writeText(text).then(() => {
                const originalContent = triggerButton.innerHTML;
                triggerButton.innerHTML = `<svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg> Đã chép`;
                
                setTimeout(() => {
                    triggerButton.innerHTML = originalContent;
                }, 2000);
            }).catch(err => {
                console.error('Không thể sao chép: ', err);
            });
        }

        const orderCode = "{{ $order->order_code }}";
        const checkStatusUrl = "{{ route('checkout.status', ['order_code' => $order->order_code]) }}";
        const thankYouUrl = "{{ route('thank-you', ['order_code' => $order->order_code]) }}";

        // Check status function
        function checkStatus(isManual = false) {
            if (isManual) {
                const btn = document.getElementById('btn-manual-verify');
                btn.disabled = true;
                btn.textContent = "Đang đối soát...";
            }

            fetch(checkStatusUrl)
                .then(response => {
                    if (!response.ok) throw new Error('Mạng lỗi');
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'paid') {
                        window.location.href = thankYouUrl;
                    } else if (isManual) {
                        alert("Hệ thống chưa nhận được thanh toán. Vui lòng đợi 1-2 phút hoặc kiểm tra lại thông tin chuyển khoản.");
                        const btn = document.getElementById('btn-manual-verify');
                        btn.disabled = false;
                        btn.textContent = "Tôi đã chuyển khoản xong, xem kết quả";
                    }
                })
                .catch(error => {
                    console.error('Lỗi check status: ', error);
                    if (isManual) {
                        alert("Có lỗi xảy ra khi kiểm tra trạng thái. Vui lòng thử lại.");
                        const btn = document.getElementById('btn-manual-verify');
                        btn.disabled = false;
                        btn.textContent = "Tôi đã chuyển khoản xong, xem kết quả";
                    }
                });
        }

        // Manual verify click
        function checkStatusManual() {
            checkStatus(true);
        }

        // Auto polling every 3 seconds
        let pollCount = 0;
        const maxPolls = 600; // 30 minutes
        const pollInterval = setInterval(() => {
            pollCount++;
            if (pollCount > maxPolls) {
                clearInterval(pollInterval);
                return;
            }
            checkStatus(false);
        }, 3000);
    </script>
</body>
</html>

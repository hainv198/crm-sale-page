@extends('layouts.app', ['title' => 'Cấu hình hệ thống'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Cấu hình hệ thống" />
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl dark:bg-emerald-500/15 dark:text-emerald-500 dark:border-emerald-500/20">
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-500 dark:border-red-500/20">
            <p class="font-bold">Đã xảy ra lỗi nhập liệu. Vui lòng kiểm tra lại:</p>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main settings container using Alpine.js for tab switching -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4" x-data="{ activeTab: '{{ request('tab', 'general') }}' }">
        
        <!-- Navigation Tabs Sidebar -->
        <div class="lg:col-span-1">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] space-y-1.5">
                <button type="button" @click="activeTab = 'general'" :class="activeTab === 'general' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Cấu hình chung
                </button>
                <button type="button" @click="activeTab = 'email'" :class="activeTab === 'email' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Email (Brevo API)
                </button>
                <button type="button" @click="activeTab = 'payment'" :class="activeTab === 'payment' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Cổng thanh toán & Tự động
                </button>
                <button type="button" @click="activeTab = 'bank'" :class="activeTab === 'bank' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Tài khoản ngân hàng
                </button>
                <button type="button" @click="activeTab = 'tracking'" :class="activeTab === 'tracking' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"></path></svg>
                    Ads Tracking & CAPI
                </button>
                <button type="button" @click="activeTab = 'zalo'" :class="activeTab === 'zalo' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    Zalo OA & ZNS
                </button>
                <button type="button" @click="activeTab = 'chatbot'" :class="activeTab === 'chatbot' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Chatbot AI & Trợ lý
                </button>
                <button type="button" @click="activeTab = 'instructor'" :class="activeTab === 'instructor' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Thông tin Giảng viên
                </button>
                <button type="button" @click="activeTab = 'account'" :class="activeTab === 'account' ? 'bg-brand-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800'" class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition-colors duration-200 flex items-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Tài khoản đăng nhập
                </button>
            </div>
        </div>

        <!-- Settings Content Cards -->
        <div class="lg:col-span-3">
            
            <!-- Tab 0: General Settings -->
            <div x-show="activeTab === 'general'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình chung hệ thống</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="general">
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="brand_name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên thương hiệu / Trung tâm *</label>
                            <input type="text" name="brand_name" id="brand_name" value="{{ $settings['brand_name'] }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                        <div>
                            <label for="support_phone" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Hotline hỗ trợ</label>
                            <input type="text" name="support_phone" id="support_phone" value="{{ $settings['support_phone'] }}" placeholder="Ví dụ: 0962386166" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>

                    <div>
                        <label for="monthly_revenue_target" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mục tiêu doanh thu tháng (VNĐ) *</label>
                        <input type="number" name="monthly_revenue_target" id="monthly_revenue_target" value="{{ $settings['monthly_revenue_target'] }}" placeholder="Ví dụ: 50000000" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required min="0">
                        <p class="text-xs text-gray-500 mt-1.5">Chỉ tiêu doanh thu tháng được sử dụng để vẽ biểu đồ tiến độ trên Dashboard chính.</p>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 1: Email (Brevo API) -->
            <div x-show="activeTab === 'email'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình gửi email qua Brevo API</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="email">
                    
                    <div>
                        <label for="brevo_api_key" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Brevo API Key *</label>
                        <input type="password" name="brevo_api_key" id="brevo_api_key" value="{{ $settings['brevo_api_key'] }}" placeholder="Nhập API Key của bạn (xsmtpsib-...)" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="brevo_sender_email" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Email người gửi *</label>
                            <input type="email" name="brevo_sender_email" id="brevo_sender_email" value="{{ $settings['brevo_sender_email'] }}" placeholder="sender@example.com" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                        <div>
                            <label for="brevo_sender_name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên người gửi *</label>
                            <input type="text" name="brevo_sender_name" id="brevo_sender_name" value="{{ $settings['brevo_sender_name'] }}" placeholder="Ví dụ: Reset Academy" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                    </div>

                    <!-- Help Guide -->
                    <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200 dark:bg-gray-900/50 dark:border-gray-800 text-xs text-gray-500 space-y-2 leading-relaxed font-light">
                        <p class="font-bold text-gray-700 dark:text-gray-300">💡 Hướng dẫn lấy thông tin Brevo:</p>
                        <ol class="list-decimal pl-4 space-y-1">
                            <li>Truy cập và đăng nhập vào tài khoản <a href="https://www.brevo.com" target="_blank" class="text-brand-500 hover:underline">Brevo.com</a>.</li>
                            <li>Bấm vào <strong>Tên tài khoản</strong> ở góc trên bên phải > Chọn <strong>SMTP & API</strong>.</li>
                            <li>Chọn tab <strong>API Keys</strong> > Bấm nút <strong>Generate a new API key</strong>.</li>
                            <li>Đặt tên key (Ví dụ: <em>CRM Hainv</em>) và bấm <strong>Generate</strong>. Copy và dán mã nhận được vào ô <strong>Brevo API Key</strong> ở trên.</li>
                        </ol>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình Email
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 2: Payment Gateway (SePay HMAC Secret) & Automation -->
            <div x-show="activeTab === 'payment'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình thanh toán & Tự động duyệt đơn</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="payment">
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="sepay_webhook_secret" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">SePay Webhook HMAC Secret *</label>
                            <input type="password" name="sepay_webhook_secret" id="sepay_webhook_secret" value="{{ $settings['sepay_webhook_secret'] }}" placeholder="Nhập HMAC Secret để xác thực webhook SePay" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            <p class="text-xs text-gray-500 mt-1.5 font-light">Bảo vệ webhook an toàn bằng chữ ký số HMAC-SHA256.</p>
                        </div>
                        <div>
                            <label for="auto_approve_orders" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tự động duyệt đơn hàng *</label>
                            <select name="auto_approve_orders" id="auto_approve_orders" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                <option value="1" {{ $settings['auto_approve_orders'] === '1' ? 'selected' : '' }}>Có - Tự động kích hoạt khi nhận được thanh toán</option>
                                <option value="0" {{ $settings['auto_approve_orders'] === '0' ? 'selected' : '' }}>Không - Chờ quản trị viên duyệt thủ công</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1.5 font-light">Cho phép tự động kích hoạt tài khoản học viên ngay khi nhận được webhook giao dịch chuyển khoản thành công.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 border-t border-gray-100 dark:border-gray-800 pt-4">
                        <div>
                            <label for="telegram_bot_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Telegram Bot Token (Thông báo khẩn cấp)</label>
                            <input type="password" name="telegram_bot_token" id="telegram_bot_token" value="{{ $settings['telegram_bot_token'] }}" placeholder="Ví dụ: 123456:ABC-def..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                        <div>
                            <label for="telegram_chat_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Telegram Chat ID (ID nhóm nhận tin báo)</label>
                            <input type="text" name="telegram_chat_id" id="telegram_chat_id" value="{{ $settings['telegram_chat_id'] }}" placeholder="Ví dụ: -100123456789" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 font-light">Sử dụng để cảnh báo ngay lập tức về Telegram của nhóm kế toán khi phát hiện giao dịch chuyển khoản sai số tiền hoặc sai nội dung cú pháp chuyển tiền.</p>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                        <label for="abandoned_cart_timeout" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Thời gian chờ Giỏ Hàng Bỏ Dở (phút) *</label>
                        <input type="number" name="abandoned_cart_timeout" id="abandoned_cart_timeout" value="{{ $settings['abandoned_cart_timeout'] }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required min="5">
                        <p class="text-xs text-gray-500 mt-1.5 font-light">Số phút tối thiểu từ lúc khách nhập thông tin ở trang Checkout nhưng thoát ra để hệ thống tính là "Giỏ hàng bỏ dở" và gửi email/Zalo nhắc nhở.</p>
                    </div>

                    <!-- Help Guide -->
                    <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200 dark:bg-gray-900/50 dark:border-gray-800 text-xs text-gray-500 space-y-2 leading-relaxed font-light">
                        <p class="font-bold text-gray-700 dark:text-gray-300">💡 Hướng dẫn cấu hình SePay & Telegram:</p>
                        <ul class="list-disc pl-4 space-y-1.5">
                            <li><strong>SePay HMAC Secret:</strong> Đăng nhập <a href="https://sepay.vn" target="_blank" class="text-brand-500 hover:underline">SePay.vn</a> > Chọn <strong>Tích hợp Webhook</strong> > Tạo Webhook mới trỏ về URL: <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">{{ url('/api/webhooks/sepay') }}</code> > Copy <strong>HMAC Secret Key</strong> được cấp dán vào đây.</li>
                            <li><strong>Telegram Bot Token & Chat ID:</strong> Mở Telegram chat với <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">@BotFather</code> > Gõ lệnh <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">/newbot</code> để tạo Bot mới và nhận **API Token**. Thêm Bot này vào Nhóm Telegram của bạn, gửi một tin nhắn bất kỳ, sau đó truy cập <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">https://api.telegram.org/bot[TOKEN_CUA_BAN]/getUpdates</code> để lấy **Chat ID** (có dấu trừ phía trước, ví dụ: <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">-100123456789</code>).</li>
                        </ul>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình thanh toán
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 3: Bank Account -->
            <div x-show="activeTab === 'bank'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình tài khoản ngân hàng thụ hưởng</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="bank">
                    
                    <div>
                        <label for="bank_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Ngân hàng *</label>
                        <select name="bank_id" id="bank_id" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            <option value="MB" {{ $settings['bank_id'] === 'MB' ? 'selected' : '' }}>Ngân hàng TMCP Quân Đội (MB Bank)</option>
                            <option value="TCB" {{ $settings['bank_id'] === 'TCB' ? 'selected' : '' }}>Techcombank (TCB)</option>
                            <option value="VCB" {{ $settings['bank_id'] === 'VCB' ? 'selected' : '' }}>Vietcombank (VCB)</option>
                            <option value="ACB" {{ $settings['bank_id'] === 'ACB' ? 'selected' : '' }}>Ngân hàng ACB (ACB)</option>
                            <option value="ICB" {{ $settings['bank_id'] === 'ICB' ? 'selected' : '' }}>VietinBank (ICB)</option>
                            <option value="BIDV" {{ $settings['bank_id'] === 'BIDV' ? 'selected' : '' }}>BIDV (BIDV)</option>
                            <option value="TPB" {{ $settings['bank_id'] === 'TPB' ? 'selected' : '' }}>TPBank (TPB)</option>
                            <option value="VIB" {{ $settings['bank_id'] === 'VIB' ? 'selected' : '' }}>VIB (VIB)</option>
                            <option value="VPB" {{ $settings['bank_id'] === 'VPB' ? 'selected' : '' }}>VPBank (VPB)</option>
                            <option value="SEAB" {{ $settings['bank_id'] === 'SEAB' ? 'selected' : '' }}>SeABank (SEAB)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="bank_account" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Số tài khoản *</label>
                            <input type="text" name="bank_account" id="bank_account" value="{{ $settings['bank_account'] }}" placeholder="Nhập số tài khoản ngân hàng" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                        <div>
                            <label for="bank_account_name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên chủ tài khoản *</label>
                            <input type="text" name="bank_account_name" id="bank_account_name" value="{{ $settings['bank_account_name'] }}" placeholder="Ví dụ: NGUYEN VAN A" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu tài khoản Ngân hàng
                        </button>
                    </div>
            </div>

            <!-- Tab Ads Tracking -->
            <div x-show="activeTab === 'tracking'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình Tracking quảng cáo & Conversion API</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="tracking">
                    
                    <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Facebook Pixel & Conversions API (CAPI)</h4>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="facebook_pixel_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Facebook Pixel ID</label>
                                <input type="text" name="facebook_pixel_id" id="facebook_pixel_id" value="{{ $settings['facebook_pixel_id'] }}" placeholder="Ví dụ: 123456789012345" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="facebook_capi_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Facebook CAPI Access Token</label>
                                <input type="password" name="facebook_capi_token" id="facebook_capi_token" value="{{ $settings['facebook_capi_token'] }}" placeholder="Nhập Token truy cập Facebook Conversions API" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                    </div>

                    <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">TikTok Pixel & Events API</h4>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="tiktok_pixel_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">TikTok Pixel ID</label>
                                <input type="text" name="tiktok_pixel_id" id="tiktok_pixel_id" value="{{ $settings['tiktok_pixel_id'] }}" placeholder="Ví dụ: C1234567890ABC" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="tiktok_capi_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">TikTok Events API Access Token</label>
                                <input type="password" name="tiktok_capi_token" id="tiktok_capi_token" value="{{ $settings['tiktok_capi_token'] }}" placeholder="Nhập Token truy cập TikTok Events API" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="gtm_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Google Tag Manager ID (GTM)</label>
                        <input type="text" name="gtm_id" id="gtm_id" value="{{ $settings['gtm_id'] }}" placeholder="Ví dụ: GTM-XXXXXX" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <p class="text-xs text-gray-500 mt-1.5 font-light">Tự động kích hoạt toàn bộ mã tiếp thị thông qua container Google Tag Manager trên tất cả các trang public.</p>
                    </div>

                    <!-- Help Guide -->
                    <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200 dark:bg-gray-900/50 dark:border-gray-800 text-xs text-gray-500 space-y-2 leading-relaxed font-light">
                        <p class="font-bold text-gray-700 dark:text-gray-300">💡 Hướng dẫn cấu hình mã Tracking quảng cáo:</p>
                        <ul class="list-disc pl-4 space-y-1.5">
                            <li><strong>Facebook Pixel ID:</strong> Truy cập Trình quản lý sự kiện Facebook (Events Manager) > Chọn nguồn dữ liệu Web > Copy dãy số ID Pixel.</li>
                            <li><strong>Facebook CAPI (Conversion API):</strong> Tại cài đặt nguồn dữ liệu trong Trình quản lý sự kiện > Cuộn xuống phần **Conversions API** > Bấm **Generate access token (Tạo mã truy cập)**.</li>
                            <li><strong>TikTok Pixel ID & CAPI:</strong> Truy cập TikTok Ads Manager > Assets > Events > Manage Web Event > Copy Pixel ID. Vào tab **Settings** của Pixel đó > Cuộn xuống phần **Events API** để tạo mã Access Token.</li>
                            <li><strong>Google Tag Manager ID:</strong> Truy cập Google Tag Manager > Tạo hoặc Chọn tài khoản > Copy mã định dạng <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">GTM-XXXXXX</code> ở thanh công cụ phía trên.</li>
                        </ul>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình Tracking
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab Zalo OA & ZNS -->
            <div x-show="activeTab === 'zalo'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình Zalo Official Account & Gửi tin ZNS</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="zalo">
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="zalo_app_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Zalo App ID</label>
                            <input type="text" name="zalo_app_id" id="zalo_app_id" value="{{ $settings['zalo_app_id'] }}" placeholder="Nhập App ID của ứng dụng Zalo" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                        <div>
                            <label for="zalo_secret_key" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Zalo Secret Key</label>
                            <input type="password" name="zalo_secret_key" id="zalo_secret_key" value="{{ $settings['zalo_secret_key'] }}" placeholder="Nhập Secret Key tương ứng" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="zalo_oa_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Zalo OA ID (Official Account ID)</label>
                            <input type="text" name="zalo_oa_id" id="zalo_oa_id" value="{{ $settings['zalo_oa_id'] }}" placeholder="Nhập ID kênh Zalo OA của bạn" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                        <div>
                            <label for="enable_zalo_zns" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái gửi tin Zalo ZNS</label>
                            <select name="enable_zalo_zns" id="enable_zalo_zns" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                <option value="1" {{ $settings['enable_zalo_zns'] === '1' ? 'selected' : '' }}>Bật - Tự động gửi ZNS khi có thay đổi trạng thái đơn</option>
                                <option value="0" {{ $settings['enable_zalo_zns'] === '0' ? 'selected' : '' }}>Tắt - Chỉ dùng kênh thông báo email</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="zalo_access_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Zalo OA Access Token</label>
                        <textarea name="zalo_access_token" id="zalo_access_token" rows="2" placeholder="Nhập Zalo Access Token..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ $settings['zalo_access_token'] }}</textarea>
                    </div>

                    <div>
                        <label for="zalo_refresh_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Zalo OA Refresh Token</label>
                        <input type="text" name="zalo_refresh_token" id="zalo_refresh_token" value="{{ $settings['zalo_refresh_token'] }}" placeholder="Nhập Refresh Token để gia hạn tự động" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>

                    <!-- Help Guide -->
                    <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200 dark:bg-gray-900/50 dark:border-gray-800 text-xs text-gray-500 space-y-2 leading-relaxed font-light">
                        <p class="font-bold text-gray-700 dark:text-gray-300">💡 Hướng dẫn lấy thông tin tích hợp Zalo:</p>
                        <ul class="list-disc pl-4 space-y-1.5">
                            <li><strong>Zalo App ID & Secret Key:</strong> Truy cập <a href="https://developers.zalo.me" target="_blank" class="text-brand-500 hover:underline">Zalo Developers</a> > Tạo ứng dụng mới liên kết với Zalo OA của bạn > Vào phần **Cài đặt** để lấy App ID và Secret Key.</li>
                            <li><strong>Zalo OA ID:</strong> Truy cập <a href="https://oa.zalo.me" target="_blank" class="text-brand-500 hover:underline">Zalo Official Account</a> > Chọn tài khoản OA đang hoạt động > Copy mã **ID OA** được hiển thị ngay bên dưới tên OA của bạn.</li>
                            <li><strong>Access Token & Refresh Token:</strong> Sử dụng công cụ Tool Tạo Token (Zalo OAuth) trong Zalo Developers để cấp quyền cho ứng dụng truy cập OA của bạn, sao đó sao chép Access Token và Refresh Token dán vào đây.</li>
                        </ul>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình Zalo
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab Chatbot AI & Trợ lý -->
            <div x-show="activeTab === 'chatbot'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình trợ lý Chatbot AI & Dịch vụ liên kết</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="chatbot">
                    
                    <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3 flex items-center gap-2">
                            <span>🧠 Bộ não Gemini AI (Custom Chatbot)</span>
                            <select name="custom_chatbot_enabled" class="text-xs bg-gray-50 border border-gray-200 rounded px-2 py-1 dark:bg-gray-900 dark:border-gray-700">
                                <option value="1" {{ $settings['custom_chatbot_enabled'] === '1' ? 'selected' : '' }}>Đang bật</option>
                                <option value="0" {{ $settings['custom_chatbot_enabled'] === '0' ? 'selected' : '' }}>Đang tắt</option>
                            </select>
                        </h4>
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="gemini_api_key" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Gemini API Key</label>
                                <input type="password" name="gemini_api_key" id="gemini_api_key" value="{{ $settings['gemini_api_key'] }}" placeholder="AI Key từ Google AI Studio" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="gemini_api_model" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Gemini Model *</label>
                                <select name="gemini_api_model" id="gemini_api_model" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    <option value="gemini-2.5-flash" {{ $settings['gemini_api_model'] === 'gemini-2.5-flash' ? 'selected' : '' }}>gemini-2.5-flash (Nhanh & Tiết kiệm nhất - Khuyên dùng)</option>
                                    <option value="gemini-2.5-pro" {{ $settings['gemini_api_model'] === 'gemini-2.5-pro' ? 'selected' : '' }}>gemini-2.5-pro (Thông minh & Suy luận chuyên sâu)</option>
                                    <option value="gemini-1.5-flash" {{ $settings['gemini_api_model'] === 'gemini-1.5-flash' ? 'selected' : '' }}>gemini-1.5-flash (Phiên bản cũ - Ổn định)</option>
                                    <option value="gemini-1.5-pro" {{ $settings['gemini_api_model'] === 'gemini-1.5-pro' ? 'selected' : '' }}>gemini-1.5-pro (Phiên bản cũ - Suy luận)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pb-4 border-b border-gray-100 dark:border-gray-800">
                        <label for="gemini_system_instruction" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chỉ dẫn kịch bản / Prompt cho Gemini AI (Để trống sẽ dùng kịch bản mặc định)</label>
                        <textarea name="gemini_system_instruction" id="gemini_system_instruction" rows="6" placeholder="Nhập kịch bản vai trò, kiến thức cốt lõi và hướng dẫn trả lời cho AI..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ $settings['gemini_system_instruction'] }}</textarea>
                        <p class="text-xs text-gray-500 mt-1.5 font-light">Nơi bạn có thể tự viết prompt hướng dẫn AI đóng vai, cách xưng hô, câu chuyện và ranh giới an toàn của thương hiệu.</p>
                    </div>

                    <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3 flex items-center gap-2">
                            <span>🚀 Tích hợp Dify AI Agent Chatbot</span>
                            <select name="dify_chatbot_enabled" class="text-xs bg-gray-50 border border-gray-200 rounded px-2 py-1 dark:bg-gray-900 dark:border-gray-700">
                                <option value="1" {{ $settings['dify_chatbot_enabled'] === '1' ? 'selected' : '' }}>Đang bật</option>
                                <option value="0" {{ $settings['dify_chatbot_enabled'] === '0' ? 'selected' : '' }}>Đang tắt</option>
                            </select>
                        </h4>
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="dify_chatbot_token" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Dify API Token</label>
                                <input type="password" name="dify_chatbot_token" id="dify_chatbot_token" value="{{ $settings['dify_chatbot_token'] }}" placeholder="app-..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="dify_chatbot_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Dify Chatbot ID</label>
                                <input type="text" name="dify_chatbot_id" id="dify_chatbot_id" value="{{ $settings['dify_chatbot_id'] }}" placeholder="Nhập ID ứng dụng Dify" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label for="dify_chatbot_base_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Dify API Base URL</label>
                            <input type="text" name="dify_chatbot_base_url" id="dify_chatbot_base_url" value="{{ $settings['dify_chatbot_base_url'] }}" placeholder="https://api.dify.ai" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>

                    <!-- Help Guide -->
                    <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200 dark:bg-gray-900/50 dark:border-gray-800 text-xs text-gray-500 space-y-2 leading-relaxed font-light">
                        <p class="font-bold text-gray-700 dark:text-gray-300">💡 Hướng dẫn cấu hình AI Chatbot:</p>
                        <ul class="list-disc pl-4 space-y-1.5">
                            <li><strong>Gemini API Key:</strong> Truy cập <a href="https://aistudio.google.com" target="_blank" class="text-brand-500 hover:underline">Google AI Studio</a> > Đăng nhập tài khoản Google > Bấm **Get API Key** ở góc trái trên cùng > Chọn **Create API Key** và sao chép mã dán vào.</li>
                            <li><strong>Gemini Model:</strong> Dùng mặc định là <code class="bg-gray-250 dark:bg-gray-800 px-1 py-0.5 rounded text-gray-800 dark:text-gray-200">gemini-2.5-flash</code> để đạt tốc độ phản hồi nhanh nhất và hoàn toàn miễn phí.</li>
                            <li><strong>Dify AI Chatbot:</strong> Đăng nhập vào tài khoản <a href="https://dify.ai" target="_blank" class="text-brand-500 hover:underline">Dify.ai</a> > Tạo ứng dụng Chatbot > Vào phần **API Access** ở menu trái > Bấm **Generate API Key** để lấy API Token. ID ứng dụng chính là phần mã chuỗi ký tự trên đường dẫn URL của Dify.</li>
                        </ul>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu cấu hình Chatbot
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 8: Instructor Settings -->
            <div x-show="activeTab === 'instructor'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình Giảng viên hiển thị trên trang chi tiết khóa học</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="instructor">
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="instructor_name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên giảng viên / Đội ngũ *</label>
                            <input type="text" name="instructor_name" id="instructor_name" value="{{ $settings['instructor_name'] ?? '' }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                        <div>
                            <label for="instructor_title" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chức danh / Chuyên môn *</label>
                            <input type="text" name="instructor_title" id="instructor_title" value="{{ $settings['instructor_title'] ?? '' }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="instructor_avatar_text" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chữ đại diện Avatar (tối đa 3 ký tự) *</label>
                            <input type="text" name="instructor_avatar_text" id="instructor_avatar_text" value="{{ $settings['instructor_avatar_text'] ?? '' }}" maxlength="3" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                    </div>

                    <div>
                        <label for="instructor_bio" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiểu sử / Mô tả chi tiết *</label>
                        <textarea name="instructor_bio" id="instructor_bio" rows="4" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>{{ $settings['instructor_bio'] ?? '' }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Lưu thông tin giảng viên
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 4: Admin Account Credentials -->
            <div x-show="activeTab === 'account'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình thông tin tài khoản đăng nhập admin</h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tab" value="account">
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên quản trị viên *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user ? $user->name : '') }}" placeholder="Nhập tên quản trị viên" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                        <div>
                            <label for="email" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Email đăng nhập *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user ? $user->email : '') }}" placeholder="admin@example.com" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4 space-y-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Thay đổi mật khẩu đăng nhập (Để trống nếu không đổi)</h4>
                        
                        <div>
                            <label for="current_password" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" id="current_password" placeholder="Nhập mật khẩu hiện tại" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="new_password" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mật khẩu mới</label>
                                <input type="password" name="new_password" id="new_password" placeholder="Mật khẩu mới (tối thiểu 6 ký tự)" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="new_password_confirmation" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Xác nhận mật khẩu mới</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="Nhập lại mật khẩu mới" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                            Cập nhật tài khoản
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection

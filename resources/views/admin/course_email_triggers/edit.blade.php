@extends('layouts.app', ['title' => 'Cấu hình Email Tự động - ' . $course->name])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Cấu hình Email Tự động" />
        <div>
            <a href="{{ route('admin.course-email-triggers.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
                Quay lại danh sách
            </a>
        </div>
    </div>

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

    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ activeTab: 'registration' }">
        <div class="flex items-center justify-between mb-6 border-b border-gray-150 dark:border-gray-800 pb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Khóa học: {{ $course->name }}</h3>
                <p class="text-xs text-gray-500 mt-1">Cấu hình nội dung thư tự động gửi theo sự kiện của học viên đăng ký.</p>
            </div>
            
            <!-- Tab buttons -->
            <div class="flex p-1 bg-gray-100 dark:bg-gray-800 rounded-xl">
                <button type="button" @click="activeTab = 'registration'" :class="activeTab === 'registration' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-4 py-2 text-xs font-semibold rounded-lg transition duration-150">
                    Đăng ký mới (Chưa thanh toán)
                </button>
                <button type="button" @click="activeTab = 'payment_success'" :class="activeTab === 'payment_success' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-4 py-2 text-xs font-semibold rounded-lg transition duration-150">
                    Thanh toán thành công
                </button>
            </div>
        </div>

        <form action="{{ route('admin.course-email-triggers.update', $course->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Tab 1: Registration (Unpaid) -->
            <div x-show="activeTab === 'registration'" class="space-y-4" x-data="{
                insertPlaceholder(placeholder) {
                    const elSub = document.getElementById('registration_subject');
                    const elBody = document.getElementById('registration_body_html');
                    // Helper to insert into the last focused field or body
                    const activeEl = document.activeElement === elSub ? elSub : elBody;
                    const start = activeEl.selectionStart;
                    const end = activeEl.selectionEnd;
                    const val = activeEl.value;
                    activeEl.value = val.substring(0, start) + placeholder + val.substring(end);
                    activeEl.focus();
                    activeEl.selectionStart = activeEl.selectionEnd = start + placeholder.length;
                }
            }">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Email gửi khi khách đăng ký khóa học (Chờ thanh toán)</h4>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="registration_is_active" value="1" class="sr-only peer" {{ old('registration_is_active', $registrationTrigger->is_active ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-650 peer-checked:bg-brand-500"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">Kích hoạt trigger này</span>
                    </label>
                </div>

                <div class="p-4 rounded-xl bg-brand-50/50 dark:bg-brand-500/5 border border-brand-100 dark:border-brand-500/10 space-y-2">
                    <p class="text-xs font-semibold text-brand-600 dark:text-brand-400">Từ khóa động (Click để chèn vào vị trí nháy chuột):</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="insertPlaceholder('{ho_ten}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ho_ten} (Họ tên học viên)</button>
                        <button type="button" @click="insertPlaceholder('{so_dien_thoai}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{so_dien_thoai} (Số điện thoại)</button>
                        <button type="button" @click="insertPlaceholder('{ten_khoa_hoc}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ten_khoa_hoc} (Tên khóa học)</button>
                        <button type="button" @click="insertPlaceholder('{so_tien_can_thanh_toan}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{so_tien_can_thanh_toan} (Giá đơn hàng)</button>
                        <button type="button" @click="insertPlaceholder('{ma_qr_vietqr}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ma_qr_vietqr} (Ảnh QR chuyển khoản VietQR)</button>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="registration_subject" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề email</label>
                        <input type="text" name="registration_subject" id="registration_subject" value="{{ old('registration_subject', $registrationTrigger->email_subject ?? '[Đăng ký thành công] Hướng dẫn thanh toán khóa học {ten_khoa_hoc}') }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div>
                        <label for="registration_body_html" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Nội dung HTML thư</label>
                        <textarea name="registration_body_html" id="registration_body_html" rows="15" class="w-full px-4 py-3 text-sm font-mono border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>{{ old('registration_body_html', $registrationTrigger->email_body_html ?? "<h3>Chào {ho_ten},</h3>\n<p>Cảm ơn bạn đã đăng ký khóa học <strong>{ten_khoa_hoc}</strong>.</p>\n<p>Vui lòng chuyển khoản số tiền <strong>{so_tien_can_thanh_toan}</strong> để kích hoạt chương trình học.</p>\n<p><img src=\"{ma_qr_vietqr}\" alt=\"VietQR\" style=\"max-width:300px; border:1px solid #ddd; border-radius:12px; padding:8px;\"/></p>\n<p>Hệ thống tự động kích hoạt ngay sau khi tiền vào tài khoản.</p>") }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Payment Success (Paid) -->
            <div x-show="activeTab === 'payment_success'" class="space-y-4" x-data="{
                insertPlaceholder(placeholder) {
                    const elSub = document.getElementById('payment_success_subject');
                    const elBody = document.getElementById('payment_success_body_html');
                    const activeEl = document.activeElement === elSub ? elSub : elBody;
                    const start = activeEl.selectionStart;
                    const end = activeEl.selectionEnd;
                    const val = activeEl.value;
                    activeEl.value = val.substring(0, start) + placeholder + val.substring(end);
                    activeEl.focus();
                    activeEl.selectionStart = activeEl.selectionEnd = start + placeholder.length;
                }
            }">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Email gửi khi xác nhận thanh toán thành công (Paid)</h4>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="payment_success_is_active" value="1" class="sr-only peer" {{ old('payment_success_is_active', $paymentSuccessTrigger->is_active ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-650 peer-checked:bg-brand-500"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">Kích hoạt trigger này</span>
                    </label>
                </div>

                <div class="p-4 rounded-xl bg-brand-50/50 dark:bg-brand-500/5 border border-brand-100 dark:border-brand-500/10 space-y-2">
                    <p class="text-xs font-semibold text-brand-600 dark:text-brand-400">Từ khóa động (Click để chèn vào vị trí nháy chuột):</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="insertPlaceholder('{ho_ten}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ho_ten} (Họ tên học viên)</button>
                        <button type="button" @click="insertPlaceholder('{so_dien_thoai}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{so_dien_thoai} (Số điện thoại)</button>
                        <button type="button" @click="insertPlaceholder('{ten_khoa_hoc}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ten_khoa_hoc} (Tên khóa học)</button>
                        <button type="button" @click="insertPlaceholder('{link_nhom_zalo}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{link_nhom_zalo} (Nhóm Zalo học tập)</button>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="payment_success_subject" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề email</label>
                        <input type="text" name="payment_success_subject" id="payment_success_subject" value="{{ old('payment_success_subject', $paymentSuccessTrigger->email_subject ?? '[Xác nhận thanh toán] Chào mừng bạn tham gia {ten_khoa_hoc}') }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div>
                        <label for="payment_success_body_html" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Nội dung HTML thư</label>
                        <textarea name="payment_success_body_html" id="payment_success_body_html" rows="15" class="w-full px-4 py-3 text-sm font-mono border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>{{ old('payment_success_body_html', $paymentSuccessTrigger->email_body_html ?? "<h3>Chúc mừng học viên {ho_ten}!</h3>\n<p>Hệ thống CRM Hainv đã xác nhận thanh toán thành công khóa học <strong>{ten_khoa_hoc}</strong>.</p>\n<p>Để nhận lịch học Zoom và tài liệu khóa học, bạn hãy tham gia nhóm Zalo học viên theo link bên dưới:</p>\n<p><a href=\"{link_nhom_zalo}\" style=\"display:inline-block; background-color:#25d366; color:#fff; padding:12px 24px; font-weight:bold; border-radius:12px; text-decoration:none;\" target=\"_blank\">👉 THAM GIA NHÓM HỌC TẬP ZALO</a></p>\n<p>Hẹn gặp lại bạn trong lớp học Zoom.</p>") }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 justify-end border-t border-gray-150 dark:border-gray-800 pt-4">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-lg shadow-brand-500/10">
                    Lưu cấu hình mẫu thư
                </button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app', ['title' => 'Tạo Chiến dịch Email mới'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Tạo Chiến dịch mới" />
        <div>
            <a href="{{ route('admin.email-campaigns.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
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

    <form action="{{ route('admin.email-campaigns.store') }}" method="POST" class="space-y-6" x-data="{
        sendNow: '1',
        insertPlaceholder(placeholder) {
            const elSub = document.getElementById('subject');
            const elBody = document.getElementById('body_html');
            const activeEl = document.activeElement === elSub ? elSub : elBody;
            const start = activeEl.selectionStart;
            const end = activeEl.selectionEnd;
            const val = activeEl.value;
            activeEl.value = val.substring(0, start) + placeholder + val.substring(end);
            activeEl.focus();
            activeEl.selectionStart = activeEl.selectionEnd = start + placeholder.length;
        }
    }">
        @csrf
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Left Panel: Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] space-y-4">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 border-b border-gray-100 dark:border-gray-800 pb-3">Nội dung Email</h3>
                    
                    <div>
                        <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên chiến dịch (Quản lý nội bộ) *</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Ví dụ: Chiến dịch chăm sóc sau hội thảo K02" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div class="p-4 rounded-xl bg-brand-50/50 dark:bg-brand-500/5 border border-brand-100 dark:border-brand-500/10 space-y-2">
                        <p class="text-xs font-semibold text-brand-600 dark:text-brand-400">Từ khóa động (Click để chèn vào vị trí nháy chuột):</p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="insertPlaceholder('{ho_ten}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ho_ten}</button>
                            <button type="button" @click="insertPlaceholder('{so_dien_thoai}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{so_dien_thoai}</button>
                            <button type="button" @click="insertPlaceholder('{ten_khoa_hoc}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ten_khoa_hoc}</button>
                            <button type="button" @click="insertPlaceholder('{so_tien_can_thanh_toan}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{so_tien_can_thanh_toan}</button>
                            <button type="button" @click="insertPlaceholder('{ma_qr_vietqr}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{ma_qr_vietqr}</button>
                            <button type="button" @click="insertPlaceholder('{link_nhom_zalo}')" class="px-2.5 py-1 text-xs font-mono bg-white dark:bg-gray-900 border border-gray-250 dark:border-gray-800 rounded shadow-sm hover:bg-gray-50 dark:hover:bg-gray-850 transition duration-150 text-gray-800 dark:text-gray-300">{link_nhom_zalo}</button>
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề email nhận tin *</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="Ví dụ: Chào {ho_ten}, Quà tặng tài liệu học tập từ CRM Hainv" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div>
                        <label for="body_html" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Nội dung HTML *</label>
                        <textarea name="body_html" id="body_html" rows="18" placeholder="Soạn thảo mã nguồn HTML hoặc nội dung văn bản cho thư..." class="w-full px-4 py-3 text-sm font-mono border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>{{ old('body_html') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Filters & Scheduling -->
            <div class="space-y-6">
                <!-- Filter Targeting -->
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] space-y-4">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 border-b border-gray-100 dark:border-gray-800 pb-3">Phân loại & Tệp khách nhận tin</h3>
                    
                    <div>
                        <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Lọc theo Khóa học (Chọn nhiều)</label>
                        <div class="max-h-40 overflow-y-auto border border-gray-200 dark:border-gray-850 p-3 rounded-lg space-y-2 custom-scrollbar">
                            @foreach ($courses as $course)
                                <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" class="rounded text-brand-500 focus:ring-brand-500 border-gray-300">
                                    <span>{{ $course->name }} ({{ $course->code }})</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Để trống nếu muốn gửi toàn bộ khách hàng không lọc theo khóa học.</p>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Lọc theo Landing Page nguồn</label>
                        <div class="max-h-40 overflow-y-auto border border-gray-200 dark:border-gray-850 p-3 rounded-lg space-y-2 custom-scrollbar">
                            @foreach ($landingPages as $lp)
                                <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" name="landing_page_ids[]" value="{{ $lp->id }}" class="rounded text-brand-500 focus:ring-brand-500 border-gray-300">
                                    <span>{{ $lp->title }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Để trống nếu không lọc theo Landing Page nguồn.</p>
                    </div>

                    <div>
                        <label for="payment_status" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái thanh toán của đơn hàng</label>
                        <select name="payment_status" id="payment_status" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            <option value="all">Tất cả trạng thái (Tất cả đơn)</option>
                            <option value="paid">Đã thanh toán (Paid)</option>
                            <option value="unpaid">Chưa thanh toán (Pending)</option>
                        </select>
                    </div>
                </div>

                <!-- Scheduling options -->
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] space-y-4">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 border-b border-gray-100 dark:border-gray-800 pb-3">Thời gian gửi thư</h3>
                    
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="radio" name="send_now" value="1" x-model="sendNow" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                            <span class="font-medium">Gửi ngay lập tức</span>
                        </label>

                        <label class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="radio" name="send_now" value="0" x-model="sendNow" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                            <span class="font-medium">Lên lịch hẹn giờ gửi</span>
                        </label>
                    </div>

                    <div x-show="sendNow === '0'" class="space-y-1.5 mt-3" style="display: none;">
                        <label for="scheduled_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Chọn Ngày & Giờ gửi *</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>
                </div>

                <!-- Action button -->
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-lg shadow-brand-500/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    Xác nhận & Lưu chiến dịch
                </button>
            </div>
        </div>
    </form>
@endsection

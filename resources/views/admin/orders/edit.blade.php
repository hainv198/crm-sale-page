@extends('layouts.app', ['title' => 'Chỉnh sửa Đơn hàng: ' . $order->order_code])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại chi tiết đơn hàng
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
            Chỉnh sửa đơn hàng: {{ $order->order_code }}
        </h1>
    </div>

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-error-750 bg-error-50 border border-error-200 rounded-xl dark:bg-error-500/15 dark:text-error-450 dark:border-error-500/20">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="p-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Purchase Info -->
            <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-800/20 rounded-lg text-sm flex flex-col md:flex-row gap-4 justify-between items-start">
                <div>
                    <span class="text-gray-450">Học viên:</span>
                    <strong>{{ $order->customer?->name ?? 'Học viên đã bị xóa' }} ({{ $order->customer?->phone ?? 'N/A' }})</strong>
                </div>
                <div>
                    <span class="text-gray-450">Khóa học gốc:</span>
                    <strong>{{ $order->course?->name ?? 'Khóa học đã bị xóa' }} (Giá gốc: {{ $order->course ? number_format($order->course->price, 0, ',', '.') . 'đ' : 'N/A' }})</strong>
                </div>
            </div>

            <!-- Course Options/Tiers Dropdown -->
            @if($order->course && $order->course->options->count() > 0)
                <div class="mb-6" x-data="{
                    options: {{ json_encode($order->course->options) }},
                    selectedId: '{{ old('course_option_id', $order->course_option_id) }}',
                    updatePricing() {
                        const opt = this.options.find(o => o.id == this.selectedId);
                        if (opt) {
                            document.getElementById('amount').value = parseFloat(opt.price);
                            const discount = opt.sale_price ? (parseFloat(opt.price) - parseFloat(opt.sale_price)) : 0;
                            document.getElementById('discount_amount').value = discount;
                            document.getElementById('final_amount').value = opt.sale_price ? parseFloat(opt.sale_price) : parseFloat(opt.price);
                        }
                    }
                }">
                    <label for="course_option_id" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Gói đăng ký / Tùy chọn học tập</label>
                    <select name="course_option_id" id="course_option_id" x-model="selectedId" @change="updatePricing()"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                        <option value="">-- Mặc định (Không chọn gói) --</option>
                        @foreach($order->course->options as $option)
                            <option value="{{ $option->id }}">
                                {{ $option->name }} (Giá gốc: {{ number_format($option->price, 0, ',', '.') }}đ - Giá khuyến mãi: {{ $option->sale_price ? number_format($option->sale_price, 0, ',', '.') . 'đ' : 'Không có' }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Pricing Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Amount -->
                <div>
                    <label for="amount" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Giá gốc đơn hàng *</label>
                    <input type="number" name="amount" id="amount" value="{{ old('amount', $order->amount) }}" required min="0" step="any"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Discount Amount -->
                <div>
                    <label for="discount_amount" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Số tiền giảm giá *</label>
                    <input type="number" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', $order->discount_amount) }}" required min="0" step="any"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Final Amount -->
                <div>
                    <label for="final_amount" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Số tiền thực tế phải thu *</label>
                    <input type="number" name="final_amount" id="final_amount" value="{{ old('final_amount', $order->final_amount) }}" required min="0" step="any"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>
            </div>

            <!-- Statuses Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Trạng thái đơn hàng *</label>
                    <select name="status" id="status" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                        <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>Chờ thanh toán (Pending)</option>
                        <option value="paid" {{ old('status', $order->status) === 'paid' ? 'selected' : '' }}>Đã thanh toán (Paid)</option>
                        <option value="success" {{ old('status', $order->status) === 'success' ? 'selected' : '' }}>Thành công (Success)</option>
                        <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>Đã hủy (Cancelled)</option>
                        <option value="failed" {{ old('status', $order->status) === 'failed' ? 'selected' : '' }}>Thanh toán lỗi (Failed)</option>
                        <option value="refunded" {{ old('status', $order->status) === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền (Refunded)</option>
                        <option value="expired" {{ old('status', $order->status) === 'expired' ? 'selected' : '' }}>Quá hạn thanh toán (Expired)</option>
                    </select>
                </div>

                <!-- Payment Status -->
                <div>
                    <label for="payment_status" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Trạng thái thanh toán *</label>
                    <select name="payment_status" id="payment_status" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                        <option value="pending" {{ old('payment_status', $order->payment_status) === 'pending' ? 'selected' : '' }}>Chưa thu tiền (Pending)</option>
                        <option value="partial" {{ old('payment_status', $order->payment_status) === 'partial' ? 'selected' : '' }}>Thu một phần (Partial)</option>
                        <option value="paid" {{ old('payment_status', $order->payment_status) === 'paid' ? 'selected' : '' }}>Đã thu đủ (Paid)</option>
                    </select>
                </div>
            </div>

            <!-- Payment Details Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Payment Method -->
                <div>
                    <label for="payment_method" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Phương thức thanh toán *</label>
                    <input type="text" name="payment_method" id="payment_method" value="{{ old('payment_method', $order->payment_method) }}" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Payment Content -->
                <div>
                    <label for="payment_content" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Nội dung QR chuyển khoản</label>
                    <input type="text" name="payment_content" id="payment_content" value="{{ old('payment_content', $order->payment_content) }}"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono font-bold">
                </div>

                <!-- Transaction ID -->
                <div>
                    <label for="transaction_id" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Mã giao dịch ngân hàng / Cổng GD</label>
                    <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id', $order->transaction_id) }}"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono">
                </div>
            </div>

            <!-- Internal Note -->
            <div class="mb-6">
                <label for="note" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Ghi chú nội bộ Admin</label>
                <textarea name="note" id="note" rows="4" placeholder="Nhập ghi chú thanh toán, lý do đổi trạng thái đơn,..."
                    class="w-full px-4 py-3 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">{{ old('note', $order->metadata['admin_notes'] ?? '') }}</textarea>
            </div>

            <!-- Form Buttons -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-150 hover:bg-gray-200 rounded-lg transition dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Hủy bỏ
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition">
                    Cập nhật đơn hàng
                </button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app', ['title' => 'Đơn hàng: ' . $order->order_code])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại danh sách đơn hàng
        </a>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
                Mã đơn hàng: {{ $order->order_code }}
            </h1>
            <div class="flex items-center gap-2">
                @if($order->status === 'pending')
                    <form action="{{ route('admin.orders.approve', $order) }}" method="POST" onsubmit="return confirm('Bạn xác nhận chuyển khoản cho đơn hàng này đã thực nhận thành công?');" class="inline-block">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-success-500 hover:bg-success-600 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Duyệt thanh toán thủ công
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.orders.edit', $order) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-lg transition dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 dark:hover:bg-gray-700">
                    Sửa đơn hàng
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        
        <!-- Left: Purchase Summary Card -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Details Card -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-100 dark:border-gray-800/60 pb-3">Chi tiết đơn mua</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-450">Khóa học / Sản phẩm:</span>
                        <strong class="text-gray-800 dark:text-white">{{ $order->course?->name ?? 'Khóa học đã bị xóa' }}</strong>
                    </div>
                    @if($order->courseOption)
                        <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                            <span class="text-gray-450">Gói / Option:</span>
                            <strong class="text-gray-800 dark:text-white">{{ $order->courseOption->name }}</strong>
                        </div>
                    @elseif($order->offer_id)
                        <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                            <span class="text-gray-450">Mã ưu đãi (Offer ID):</span>
                            <strong class="text-gray-800 dark:text-white">{{ $order->offer_id }}</strong>
                        </div>
                    @endif
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Loại sản phẩm:</span>
                        <span class="text-gray-800 dark:text-white font-medium">{{ ucfirst($order->product_type) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Giá gốc niêm yết:</span>
                        <span class="text-gray-800 dark:text-white font-mono">{{ number_format($order->amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Giảm giá ưu đãi:</span>
                        <span class="text-error-500 font-mono">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Số tiền phải thu:</span>
                        <strong class="text-brand-500 font-mono text-base">{{ number_format($order->final_amount, 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Phương thức thanh toán:</span>
                        <span class="text-gray-800 dark:text-white font-medium">{{ $order->payment_method === 'bank_transfer' ? 'Chuyển khoản QR' : $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Nội dung QR chuyển khoản:</span>
                        <span class="text-gray-800 dark:text-white font-mono bg-gray-50 dark:bg-gray-800 px-1.5 py-0.5 rounded font-bold">{{ $order->payment_content }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Mã giao dịch ngân hàng:</span>
                        <span class="text-gray-800 dark:text-white font-mono">{{ $order->transaction_id ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Thời gian khởi tạo đơn:</span>
                        <span class="text-gray-800 dark:text-white">{{ $order->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Thời điểm thanh toán:</span>
                        <span class="text-gray-800 dark:text-white">{{ $order->paid_at ? $order->paid_at->format('d/m/Y H:i:s') : '-' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Trạng thái đơn hàng:</span>
                        <div>
                            @switch($order->status)
                                @case('paid')
                                @case('success')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Thành công</span>
                                    @break
                                @case('pending')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">Chờ thanh toán</span>
                                    @break
                                @case('cancelled')
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-gray-100 text-gray-650 dark:bg-gray-800 dark:text-gray-400">Đã hủy</span>
                                    @break
                                @default
                                    <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">{{ $order->status }}</span>
                            @endswitch
                        </div>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800/20">
                        <span class="text-gray-400">Trạng thái thanh toán:</span>
                        <div>
                            @if($order->payment_status === 'paid')
                                <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-green-50 text-green-700 dark:bg-green-500/15 dark:text-green-400">Đã thu đủ</span>
                            @elseif($order->payment_status === 'partial')
                                <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-blue-50 text-blue-750 dark:bg-blue-500/15 dark:text-blue-400">Thu một phần</span>
                            @else
                                <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">Chưa thanh toán</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if(!empty($order->metadata['customer_note']))
                    <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-800/30 rounded-lg text-sm text-gray-700 dark:text-gray-300">
                        <strong class="block text-gray-800 dark:text-white mb-1">Ghi chú từ khách hàng:</strong>
                        {{ $order->metadata['customer_note'] }}
                    </div>
                @endif
                
                @if(!empty($order->metadata['admin_notes']))
                    <div class="mt-4 p-4 bg-yellow-50 dark:bg-yellow-500/5 rounded-lg text-sm text-yellow-800 dark:text-yellow-400 border border-yellow-200/40">
                        <strong class="block text-yellow-900 dark:text-yellow-300 mb-1">Ghi chú nội bộ admin:</strong>
                        {{ $order->metadata['admin_notes'] }}
                    </div>
                @endif
            </div>

            <!-- Webhook Transactions List -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-100 dark:border-gray-800/60 pb-3">Các giao dịch nhận tiền chuyển khoản</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800 pb-2">
                                <th class="py-2.5">ID</th>
                                <th class="py-2.5">Cổng/Ngân hàng</th>
                                <th class="py-2.5">Mã GD</th>
                                <th class="py-2.5">Số tiền</th>
                                <th class="py-2.5">Nội dung</th>
                                <th class="py-2.5">Trạng thái</th>
                                <th class="py-2.5 text-right">Thời gian nhận</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-medium">
                            @forelse($order->transactions as $tx)
                                <tr>
                                    <td class="py-3 text-gray-500">#{{ $tx->id }}</td>
                                    <td class="py-3 text-gray-800 dark:text-gray-200">{{ ucfirst($tx->gateway) }}</td>
                                    <td class="py-3 font-mono text-gray-800 dark:text-gray-200">{{ $tx->transaction_code }}</td>
                                    <td class="py-3 font-bold text-gray-800 dark:text-gray-200">{{ number_format($tx->amount, 0, ',', '.') }}đ</td>
                                    <td class="py-3 text-gray-500 max-w-[150px] truncate" title="{{ $tx->content }}">{{ $tx->content }}</td>
                                    <td class="py-3">
                                        @if($tx->status === 'success')
                                            <span class="inline-flex px-1.5 py-0.5 rounded bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400 font-bold">Khớp đủ</span>
                                        @else
                                            <span class="inline-flex px-1.5 py-0.5 rounded bg-error-50 text-error-700 dark:bg-error-500/10 dark:text-error-400 font-bold">{{ $tx->status }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right text-gray-555">
                                        {{ $tx->received_at ? $tx->received_at->format('H:i:s d/m/Y') : $tx->created_at->format('H:i:s d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-400">Chưa ghi nhận giao dịch thanh toán tự động nào cho đơn hàng này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Customer Info & Email logs -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Customer Card -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800/60 pb-3">Khách hàng</h3>
                
                @if($order->customer)
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-12 h-12 overflow-hidden rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-extrabold text-lg">
                            {{ substr($order->customer->name, 0, 1) }}
                        </div>
                        <div>
                            <a href="{{ route('admin.customers.show', $order->customer) }}" class="block font-bold text-gray-800 dark:text-white hover:text-brand-500 dark:hover:text-brand-400 text-sm">
                                {{ $order->customer->name }}
                            </a>
                            <span class="text-xs text-gray-500">Nguồn: {{ ucfirst($order->customer->source ?: 'Trực tiếp') }}</span>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-450">Điện thoại:</span>
                            <strong class="text-gray-800 dark:text-white">{{ $order->customer->phone }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-450">Email:</span>
                            <strong class="text-gray-800 dark:text-white">{{ $order->customer->email ?: 'Chưa nhập' }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-450">Học viên:</span>
                            <span class="text-gray-800 dark:text-white font-semibold uppercase">{{ $order->customer->status }}</span>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-red-500 font-semibold text-xs">
                        Khách hàng đã bị xóa khỏi hệ thống.
                    </div>
                @endif
            </div>

            <!-- Email Logs Card -->
            <div class="bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-gray-800 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800/60 pb-3">Email đã gửi</h3>
                
                <div class="space-y-4 max-h-[350px] overflow-y-auto custom-scrollbar text-xs">
                    @forelse($emailLogs as $log)
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-lg border border-gray-150/40 dark:border-gray-800/80">
                            <div class="flex justify-between items-baseline mb-1">
                                <strong class="text-gray-700 dark:text-gray-300 font-bold uppercase text-[9px] tracking-wider">
                                    {{ $log->template_key === 'registration' ? 'Đăng ký & QR' : ($log->template_key === 'payment_success' ? 'Xác nhận thu tiền' : $log->template_key) }}
                                </strong>
                                <span class="text-[10px] text-gray-400">{{ $log->created_at->format('H:i d/m/Y') }}</span>
                            </div>
                            <p class="text-gray-800 dark:text-gray-200 font-medium my-1.5">{{ $log->subject }}</p>
                            <div class="flex justify-between items-center text-[10px] mt-2 pt-1.5 border-t border-gray-150/20 dark:border-gray-800/20">
                                <span class="text-gray-450 font-mono">{{ $log->email }}</span>
                                @if($log->status === 'sent')
                                    <span class="text-success-600 dark:text-success-400 font-bold">Thành công</span>
                                @else
                                    <span class="text-error-600 dark:text-error-400 font-bold" title="{{ $log->error_message }}">Thất bại</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-450 py-4">Chưa có lịch sử email nào được gửi cho đơn hàng này.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection

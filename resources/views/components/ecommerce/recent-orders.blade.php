@props(['orders' => []])

@php
    // Helper function for status classes
    $getStatusClasses = function($status) {
        $baseClasses = 'rounded-full px-2.5 py-0.5 text-theme-xs font-semibold uppercase';
        
        return match($status) {
            'paid', 'success' => $baseClasses . ' bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400',
            'pending' => $baseClasses . ' bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-orange-400',
            'cancelled' => $baseClasses . ' bg-gray-100 text-gray-550 dark:bg-gray-800 dark:text-gray-400',
            default => $baseClasses . ' bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400',
        };
    };

    $getStatusLabel = function($status) {
        return match($status) {
            'paid', 'success' => 'Thành công',
            'pending' => 'Chờ duyệt',
            'cancelled' => 'Đã hủy',
            default => $status,
        };
    };
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pb-3 pt-4 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6">
    <div class="flex flex-col gap-2 mb-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white/90">Đơn hàng phát sinh gần đây</h3>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ '#' }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-semibold text-gray-750 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                Xem tất cả đơn
            </a>
        </div>
    </div>

    <div class="max-w-full overflow-x-auto custom-scrollbar">
        <table class="min-w-full text-left">
            <thead>
                <tr class="border-t border-gray-100 dark:border-gray-800">
                    <th class="py-3 pr-4">
                        <p class="font-bold text-gray-400 text-theme-xs dark:text-gray-450 uppercase">Mã đơn hàng</p>
                    </th>
                    <th class="py-3 pr-4">
                        <p class="font-bold text-gray-400 text-theme-xs dark:text-gray-450 uppercase">Khách hàng</p>
                    </th>
                    <th class="py-3 pr-4">
                        <p class="font-bold text-gray-400 text-theme-xs dark:text-gray-450 uppercase">Sản phẩm / Khóa học</p>
                    </th>
                    <th class="py-3 pr-4">
                        <p class="font-bold text-gray-400 text-theme-xs dark:text-gray-450 uppercase">Thành tiền</p>
                    </th>
                    <th class="py-3 pr-4">
                        <p class="font-bold text-gray-400 text-theme-xs dark:text-gray-450 uppercase">Trạng thái</p>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm">
                @forelse($orders as $order)
                    <tr class="border-t border-gray-100 dark:border-gray-800">
                        <td class="py-3 whitespace-nowrap pr-4 font-mono font-bold">
                            <a href="{{ '#' }}" class="text-brand-500 hover:underline">
                                {{ $order->order_code }}
                            </a>
                        </td>
                        <td class="py-3 whitespace-nowrap pr-4">
                            @if($order->customer)
                                <a href="{{ '#' }}" class="block font-semibold text-gray-800 dark:text-white/90 hover:text-brand-500">
                                    {{ $order->customer->name }}
                                </a>
                                <span class="text-gray-500 text-theme-xs dark:text-gray-400">
                                    {{ $order->customer->phone }}
                                </span>
                            @else
                                <span class="text-gray-400">Khách hàng đã bị xóa</span>
                            @endif
                        </td>
                        <td class="py-3 whitespace-nowrap pr-4 text-gray-700 dark:text-gray-300 font-medium">
                            {{ $order->course?->name ?? 'Khóa học đã bị xóa' }}
                        </td>
                        <td class="py-3 whitespace-nowrap pr-4 font-bold text-gray-800 dark:text-white">
                            {{ number_format($order->final_amount, 0, ',', '.') }}đ
                        </td>
                        <td class="py-3 whitespace-nowrap pr-4">
                            <span class="{{ $getStatusClasses($order->status) }}">
                                {{ $getStatusLabel($order->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">
                            Chưa có đơn hàng nào phát sinh.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
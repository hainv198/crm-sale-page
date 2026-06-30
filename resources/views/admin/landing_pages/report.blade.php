@extends('layouts.app', ['title' => 'Báo cáo Landing Page: ' . $landingPage->title])

@section('content')
    <!-- Back link & Header -->
    <div class="mb-6">
        <a href="{{ route('admin.landing-pages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại danh sách
        </a>
        
        <div class="flex flex-col gap-1.5 sm:flex-row sm:items-baseline justify-between">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
                Báo cáo: {{ $landingPage->title }}
            </h1>
            <a href="/{{ $landingPage->slug }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:text-brand-600 dark:text-brand-400 font-medium">
                Đường dẫn: /{{ $landingPage->slug }}
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Overview Stats Cards Row -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        
        <!-- Views Card -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Tổng lượt xem (Views)</span>
            <span class="text-3xl font-extrabold text-gray-800 dark:text-white mt-3">{{ number_format($views) }}</span>
        </div>

        <!-- Clicks Card -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Bấm nút CTA (Clicks)</span>
            <span class="text-3xl font-extrabold text-gray-800 dark:text-white mt-3">{{ number_format($clicks) }}</span>
        </div>

        <!-- CTR Card -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Tỷ lệ Click (CTR)</span>
            <span class="text-3xl font-extrabold text-brand-500 dark:text-brand-400 mt-3">{{ number_format($ctr, 1) }}%</span>
        </div>

        <!-- Orders Count Card -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Đơn hàng (Pending/Paid)</span>
            <div class="mt-3 flex items-baseline gap-1">
                <span class="text-3xl font-extrabold text-amber-500">{{ $pendingOrdersCount }}</span>
                <span class="text-xl text-gray-300 font-bold">/</span>
                <span class="text-3xl font-extrabold text-green-500">{{ $paidOrdersCount }}</span>
            </div>
        </div>

        <!-- Revenue Card (Dark slate background) -->
        <div class="bg-[#0b1329] rounded-2xl p-5 shadow-xs flex flex-col justify-between col-span-2 md:col-span-1 border border-[#0b1329]">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Tổng doanh thu</span>
            <span class="text-2xl font-black text-[#10b981] mt-3 whitespace-nowrap">
                {{ number_format($totalRevenue, 0, ',', '.') }} đ
            </span>
        </div>

    </div>

    <!-- Split Grid Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        
        <!-- Left: UTM Source analysis (lg:col-span-5) -->
        <div class="lg:col-span-5 bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
                Phân tích nguồn UTM Source
            </h3>
            
            <div class="space-y-5">
                @forelse($utmSources as $source)
                    @php
                        $percentage = $views > 0 ? round(($source['count'] / $views) * 100, 1) : 0;
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-baseline text-xs font-semibold">
                            <span class="text-gray-700 dark:text-gray-300 truncate max-w-[200px]">
                                {{ $source['source'] }}
                            </span>
                            <span class="text-gray-500">{{ $source['count'] }} lượt ({{ $percentage }}%)</span>
                        </div>
                        
                        <!-- Progress bar -->
                        <div class="w-full bg-gray-100 dark:bg-gray-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-brand-500 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-gray-400">
                        Chưa có dữ liệu UTM Source.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Recent Orders Table (lg:col-span-7) -->
        <div class="lg:col-span-7 bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
                    Đơn hàng gần đây phát sinh từ trang
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800">
                                <th class="py-2.5 pb-3">Mã đơn</th>
                                <th class="py-2.5 pb-3">Khách hàng</th>
                                <th class="py-2.5 pb-3">Số tiền</th>
                                <th class="py-2.5 pb-3">Trạng thái</th>
                                <th class="py-2.5 pb-3 text-right">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-xs font-medium">
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="py-3.5">
                                        <span class="font-mono text-gray-800 dark:text-gray-200 hover:text-brand-500 transition cursor-default">
                                            {{ $order->order_code }}
                                        </span>
                                    </td>
                                    <td class="py-3.5">
                                        <div class="text-gray-800 dark:text-gray-200">{{ $order->customer?->name ?? 'Học viên đã bị xóa' }}</div>
                                        <div class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $order->customer?->phone ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-3.5 text-gray-800 dark:text-gray-200 font-bold">
                                        {{ number_format($order->final_amount, 0, ',', '.') }} đ
                                    </td>
                                    <td class="py-3.5">
                                        @switch($order->status)
                                            @case('paid')
                                            @case('success')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400 border border-green-200/50">
                                                    Đã duyệt
                                                </span>
                                                @break
                                            @case('pending')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200/50">
                                                    Chờ duyệt
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-50 text-gray-600 border border-gray-200/50">
                                                    {{ $order->status }}
                                                </span>
                                        @endswitch
                                    </td>
                                    <td class="py-3.5 text-right text-gray-500">
                                        {{ $order->created_at->format('H:i d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400">
                                        Chưa có đơn hàng nào từ trang này.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom: Recent Visits Log Table -->
    <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs">
        <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
            Nhật ký 50 lượt xem gần nhất
        </h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800">
                        <th class="py-2.5 pb-3">Địa chỉ IP</th>
                        <th class="py-2.5 pb-3">Người giới thiệu (Affiliate)</th>
                        <th class="py-2.5 pb-3">Nguồn giới thiệu (UTM Campaign / Medium)</th>
                        <th class="py-2.5 pb-3">Thiết bị / User Agent</th>
                        <th class="py-2.5 pb-3 text-right">Thời gian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-xs font-medium">
                    @forelse($recentVisits as $visit)
                        <tr>
                            <td class="py-3.5 text-gray-800 dark:text-gray-200 font-mono">
                                {{ $visit->ip_address ?? 'Unknown' }}
                            </td>
                            <td class="py-3.5 text-gray-600 dark:text-gray-400">
                                {{ $visit->affiliate_ref ?: '-' }}
                            </td>
                            <td class="py-3.5">
                                @if($visit->utm_campaign || $visit->utm_medium)
                                    <span class="text-gray-800 dark:text-gray-200">{{ $visit->utm_campaign ?: '-' }}</span>
                                    <span class="text-gray-400">/</span>
                                    <span class="text-gray-500">{{ $visit->utm_medium ?: '-' }}</span>
                                @else
                                    <span class="text-gray-400">Truy cập trực tiếp</span>
                                @endif
                            </td>
                            <td class="py-3.5 text-gray-500 max-w-[320px] truncate" title="{{ $visit->user_agent }}">
                                {{ Str::limit($visit->user_agent, 80) }}
                            </td>
                            <td class="py-3.5 text-right text-gray-500">
                                {{ $visit->visited_at ? $visit->visited_at->format('H:i:s d/m/Y') : $visit->created_at->format('H:i:s d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                Chưa ghi nhận lượt xem nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

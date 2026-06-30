@extends('layouts.app', ['title' => 'Báo cáo doanh thu & Hiệu suất'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Báo cáo doanh số & Hiệu suất" />
    </div>

    <!-- Overview Stats Cards Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        
        <!-- Total Revenue -->
        <div class="bg-[#0b1329] text-white rounded-2xl border border-[#0b1329] p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Tổng doanh thu thực nhận</span>
            <span class="text-2xl font-black text-[#10b981] mt-3 whitespace-nowrap">
                {{ number_format($totalRevenue, 0, ',', '.') }} đ
            </span>
        </div>

        <!-- Paid Orders -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 dark:text-gray-400 uppercase">Đơn hàng thành công</span>
            <div class="mt-3 flex items-baseline gap-1">
                <span class="text-3xl font-extrabold text-green-500">{{ $paidOrdersCount }}</span>
                <span class="text-sm text-gray-400">/ {{ $totalOrders }} tổng số</span>
            </div>
        </div>

        <!-- Traffic CTR -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 dark:text-gray-400 uppercase">Tỉ lệ nhấp CTA (CTR)</span>
            <div class="mt-3 flex items-baseline gap-1">
                <span class="text-3xl font-extrabold text-brand-500 dark:text-brand-400">{{ number_format($overallCtr, 1) }}%</span>
                <span class="text-[10px] text-gray-450 dark:text-gray-400">({{ number_format($totalClicks) }} click / {{ number_format($totalViews) }} view)</span>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-extrabold tracking-wider text-gray-400 dark:text-gray-400 uppercase">Tỉ lệ chuyển đổi mua hàng</span>
            <div class="mt-3 flex items-baseline gap-1">
                <span class="text-3xl font-extrabold text-amber-500">{{ number_format($overallConversionRate, 1) }}%</span>
                <span class="text-xs text-gray-450 dark:text-gray-400">trên tổng view</span>
            </div>
        </div>

    </div>

    <div class="space-y-8">
        
        <!-- Section 1: Course Performance -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
                Doanh số theo Khóa học / Sản phẩm
            </h3>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800 pb-2">
                            <th class="py-3">Khóa học / Sản phẩm</th>
                            <th class="py-3">Phân loại</th>
                            <th class="py-3">Tổng số đơn</th>
                            <th class="py-3">Đơn thành công</th>
                            <th class="py-3">Tỉ lệ thanh toán</th>
                            <th class="py-3 text-right">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-medium">
                        @forelse($coursesReport as $row)
                            <tr>
                                <td class="py-4">
                                    <span class="block text-gray-850 dark:text-gray-200 font-bold">{{ $row['course']->name }}</span>
                                    <span class="block text-[11px] text-gray-450 dark:text-gray-400 font-mono mt-0.5">Mã: {{ $row['course']->code }}</span>
                                </td>
                                <td class="py-4 text-gray-500 uppercase text-xs">
                                    {{ $row['course']->product_type }}
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200">
                                    {{ $row['total_orders'] }}
                                </td>
                                <td class="py-4 text-green-600 dark:text-green-400 font-bold">
                                    {{ $row['paid_orders'] }}
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 bg-gray-100 dark:bg-gray-800 h-2 rounded-full overflow-hidden">
                                            <div class="bg-green-500 h-full rounded-full" style="width: {{ $row['conversion_rate'] }}%"></div>
                                        </div>
                                        <span>{{ $row['conversion_rate'] }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right text-gray-850 dark:text-white font-extrabold">
                                    {{ number_format($row['revenue'], 0, ',', '.') }}đ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-450">Chưa có dữ liệu khóa học.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Landing Pages Performance -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
                Hiệu quả của các Landing Pages
            </h3>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800 pb-2">
                            <th class="py-3">Landing Page</th>
                            <th class="py-3">Khóa học đi kèm</th>
                            <th class="py-3">Lượt xem (Views)</th>
                            <th class="py-3">Clicks (CTA)</th>
                            <th class="py-3">CTR</th>
                            <th class="py-3">Đơn hàng (Thành công/Tổng)</th>
                            <th class="py-3 text-right">Doanh thu mang lại</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-medium">
                        @forelse($landingPagesReport as $row)
                            <tr>
                                <td class="py-4">
                                    <a href="{{ route('admin.landing-pages.report', $row['landingPage']) }}" class="block text-brand-500 font-bold hover:underline">
                                        {{ $row['landingPage']->title }}
                                    </a>
                                    <span class="block text-[11px] text-gray-450 mt-0.5">/{{ $row['landingPage']->slug }}</span>
                                </td>
                                <td class="py-4 text-gray-700 dark:text-gray-300">
                                    @if($row['landingPage']->course)
                                        {{ $row['landingPage']->course->name }}
                                    @else
                                        <span class="italic text-gray-400 text-xs">Chưa liên kết</span>
                                    @endif
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200 font-mono">
                                    {{ number_format($row['views']) }}
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200 font-mono">
                                    {{ number_format($row['clicks']) }}
                                </td>
                                <td class="py-4 text-brand-500 font-bold font-mono">
                                    {{ $row['ctr'] }}%
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200">
                                    <span class="text-green-600 dark:text-green-400 font-bold">{{ $row['paid_orders'] }}</span>
                                    <span class="text-gray-400">/</span>
                                    <span>{{ $row['total_orders'] }}</span>
                                </td>
                                <td class="py-4 text-right text-gray-850 dark:text-white font-extrabold">
                                    {{ number_format($row['revenue'], 0, ',', '.') }}đ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-gray-450">Chưa có dữ liệu landing pages.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: UTM Sources breakdown -->
        <div class="bg-white dark:bg-white/[0.03] rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider mb-6 border-b border-gray-150/40 pb-3">
                Hiệu suất các nguồn giới thiệu UTM Sources
            </h3>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="text-[10px] font-bold text-gray-400 uppercase border-b border-gray-100 dark:border-gray-800 pb-2">
                            <th class="py-3">Nguồn (UTM Source)</th>
                            <th class="py-3">Lượt xem (Views)</th>
                            <th class="py-3">Nhấp CTA (Clicks)</th>
                            <th class="py-3">CTR</th>
                            <th class="py-3">Đơn hàng (Thành công/Tổng)</th>
                            <th class="py-3 text-right">Doanh thu mang lại</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-medium">
                        @forelse($utmReport as $row)
                            <tr>
                                <td class="py-4">
                                    <span class="text-gray-850 dark:text-gray-200 font-bold">{{ $row['source'] }}</span>
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200 font-mono">
                                    {{ number_format($row['views']) }}
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200 font-mono">
                                    {{ number_format($row['clicks']) }}
                                </td>
                                <td class="py-4 text-brand-500 font-bold font-mono">
                                    {{ $row['ctr'] }}%
                                </td>
                                <td class="py-4 text-gray-800 dark:text-gray-200">
                                    <span class="text-green-600 dark:text-green-400 font-bold">{{ $row['paid_orders'] }}</span>
                                    <span class="text-gray-400">/</span>
                                    <span>{{ $row['total_orders'] }}</span>
                                </td>
                                <td class="py-4 text-right text-gray-850 dark:text-white font-extrabold font-mono">
                                    {{ number_format($row['revenue'], 0, ',', '.') }}đ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-450">Chưa ghi nhận traffic.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

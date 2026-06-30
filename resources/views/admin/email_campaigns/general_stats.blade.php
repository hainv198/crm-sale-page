@extends('layouts.app', ['title' => 'Thống kê chỉ số Email Marketing'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Thống kê chung chỉ số Email" />
        <div class="flex gap-2">
            <a href="{{ route('admin.email-campaigns.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tạo chiến dịch mới
            </a>
        </div>
    </div>

    <!-- General Stats Cards -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6 mb-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Tổng đã gửi</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($totalSent) }}</h4>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Nhận thành công</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($totalDelivered) }}</h4>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Số lượng Mở (Unique)</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($totalOpened) }}</h4>
            <span class="text-[10px] text-success-500 font-semibold">{{ $openRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Số lượng Click (Unique)</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($totalClicked) }}</h4>
            <span class="text-[10px] text-blue-500 font-semibold">{{ $clickRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Hủy đăng ký</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($totalUnsubscribed) }}</h4>
            <span class="text-[10px] text-gray-500 font-semibold">{{ $unsubscribeRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Email lỗi (Bounced)</span>
            <h4 class="text-xl font-bold text-red-500 mt-1">{{ number_format($totalBounced) }}</h4>
            <span class="text-[10px] text-red-500 font-semibold">{{ $bounceRate }}% tỷ lệ</span>
        </div>
    </div>

    <!-- Trend Chart Card -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Biểu đồ xu hướng email (30 ngày gần nhất)</h3>
        <div id="emailTrendChart" class="w-full h-80"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Campaign Summary list -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] space-y-4">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 border-b border-gray-100 dark:border-gray-800 pb-3">Hiệu quả theo Chiến dịch (Campaigns)</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[500px]">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Chiến dịch</th>
                            <th class="py-2.5 text-center">Gửi thành công</th>
                            <th class="py-2.5 text-center">Tỷ lệ Mở</th>
                            <th class="py-2.5 text-center">Tỷ lệ Click</th>
                            <th class="py-2.5 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($campaigns as $camp)
                            @php
                                $campDelivered = $camp->total_delivered;
                                $campOpenRate = $campDelivered > 0 ? round(($camp->total_opened / $campDelivered) * 100, 1) : 0;
                                $campClickRate = $campDelivered > 0 ? round(($camp->total_clicked / $campDelivered) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="py-3 font-medium text-gray-900 dark:text-white">{{ $camp->name }}</td>
                                <td class="py-3 text-center">{{ number_format($camp->total_delivered) }} / {{ number_format($camp->total_sent) }}</td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400 font-semibold">{{ $campOpenRate }}%</span>
                                </td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 font-semibold">{{ $campClickRate }}%</span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.email-campaigns.show', $camp->id) }}" class="text-brand-500 hover:text-brand-600 font-semibold hover:underline">Xem</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">Chưa có chiến dịch nào được gửi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Triggers Summary list -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] space-y-4">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 border-b border-gray-100 dark:border-gray-800 pb-3">Hiệu quả theo Email Tự động (Auto-responders)</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[500px]">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Khóa học & Loại Sự kiện</th>
                            <th class="py-2.5 text-center">Gửi thành công</th>
                            <th class="py-2.5 text-center">Tỷ lệ Mở</th>
                            <th class="py-2.5 text-center">Tỷ lệ Click</th>
                            <th class="py-2.5 text-center">Lỗi (Bounce)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($triggerStats as $stat)
                            @php
                                $statDelivered = $stat->delivered;
                                $statOpenRate = $statDelivered > 0 ? round(($stat->opened / $statDelivered) * 100, 1) : 0;
                                $statClickRate = $statDelivered > 0 ? round(($stat->clicked / $statDelivered) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="py-3">
                                    <span class="block font-medium text-gray-900 dark:text-white">{{ $stat->course_name }}</span>
                                    <span class="block text-xs text-gray-400">
                                        @if($stat->template_key === 'registration') Đăng ký (Unpaid) @else Thanh toán (Paid) @endif
                                    </span>
                                </td>
                                <td class="py-3 text-center">{{ number_format($stat->delivered) }} / {{ number_format($stat->sent) }}</td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400 font-semibold">{{ $statOpenRate }}%</span>
                                </td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 font-semibold">{{ $statClickRate }}%</span>
                                </td>
                                <td class="py-3 text-center text-red-500 font-semibold">{{ number_format($stat->bounced) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">Chưa có email tự động nào được kích hoạt.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script to render ApexCharts trend -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const renderTrendChart = () => {
                if (!window.ApexCharts || !document.querySelector('#emailTrendChart')) {
                    setTimeout(renderTrendChart, 100);
                    return;
                }

                const dates = @json($dailyStats->pluck('date'));
                const sentData = @json($dailyStats->pluck('sent'));
                const openedData = @json($dailyStats->pluck('opened'));
                const clickedData = @json($dailyStats->pluck('clicked'));

                const options = {
                    colors: ['#4F46E5', '#10B981', '#3B82F6'],
                    chart: {
                        type: 'area',
                        height: 320,
                        fontFamily: 'Inter, sans-serif',
                        toolbar: {
                            show: false,
                        },
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2,
                    },
                    series: [
                        {
                            name: 'Đã gửi (Sent)',
                            data: sentData
                        },
                        {
                            name: 'Đã mở (Opened)',
                            data: openedData
                        },
                        {
                            name: 'Đã click (Clicked)',
                            data: clickedData
                        }
                    ],
                    xaxis: {
                        categories: dates,
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false,
                        },
                        labels: {
                            style: {
                                colors: '#6B7280',
                                fontSize: '12px',
                            },
                        },
                    },
                    yaxis: {
                        title: {
                            style: {
                                fontSize: '0px',
                            },
                        },
                        labels: {
                            style: {
                                colors: '#6B7280',
                                fontSize: '12px',
                            },
                        },
                    },
                    grid: {
                        strokeDashArray: 5,
                        borderColor: '#E5E7EB',
                        xaxis: {
                            lines: {
                                show: false,
                            },
                        },
                        yaxis: {
                            lines: {
                                show: true,
                            },
                        },
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            opacityFrom: 0.45,
                            opacityTo: 0.05,
                        },
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                    },
                };

                const chart = new window.ApexCharts(document.querySelector('#emailTrendChart'), options);
                chart.render();
            };

            renderTrendChart();
        });
    </script>
@endsection

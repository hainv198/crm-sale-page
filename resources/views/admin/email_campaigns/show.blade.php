@extends('layouts.app', ['title' => 'Báo cáo chiến dịch: ' . $campaign->name])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Báo cáo chiến dịch" />
        <div class="flex gap-3">
            <form action="{{ route('admin.email-campaigns.sync', $campaign->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.5"></path>
                    </svg>
                    Đồng bộ chỉ số realtime
                </button>
            </form>
            <a href="{{ route('admin.email-campaigns.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
                Quay lại danh sách
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <!-- General Stats Cards -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6 mb-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Tổng đã gửi</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($campaign->total_sent) }}</h4>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Nhận thành công</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($campaign->total_delivered) }}</h4>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Số lượng Mở (Unique)</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($campaign->total_opened) }}</h4>
            <span class="text-[10px] text-success-500 font-semibold">{{ $openRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Số lượng Click (Unique)</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($campaign->total_clicked) }}</h4>
            <span class="text-[10px] text-blue-500 font-semibold">{{ $clickRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Hủy đăng ký</span>
            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($campaign->total_unsubscribed) }}</h4>
            <span class="text-[10px] text-gray-500 font-semibold">{{ $unsubscribeRate }}% tỷ lệ</span>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-xs font-medium text-gray-400">Email lỗi (Bounced)</span>
            <h4 class="text-xl font-bold text-red-500 mt-1">{{ number_format($campaign->total_bounced) }}</h4>
            <span class="text-[10px] text-red-500 font-semibold">{{ $bounceRate }}% tỷ lệ</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Funnel Conversion Visualization Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Phễu chuyển đổi chiến dịch</h3>
            
            <div class="space-y-5 py-2">
                <!-- Sent -->
                <div>
                    <div class="flex justify-between text-xs font-medium mb-1">
                        <span class="text-gray-700 dark:text-gray-300">1. Đã gửi (Sent)</span>
                        <span class="text-gray-950 dark:text-white font-bold">{{ $campaign->total_sent }} khách</span>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-800 h-6 rounded-lg overflow-hidden">
                        <div class="bg-gray-400 dark:bg-gray-650 h-full rounded-lg text-[10px] font-bold text-white flex items-center justify-center" style="width: 100%">100%</div>
                    </div>
                </div>

                <!-- Delivered -->
                @php
                    $deliveredPercentage = $campaign->total_sent > 0 ? round(($campaign->total_delivered / $campaign->total_sent) * 100, 1) : 0;
                @endphp
                <div>
                    <div class="flex justify-between text-xs font-medium mb-1">
                        <span class="text-gray-700 dark:text-gray-300">2. Thành công (Delivered)</span>
                        <span class="text-gray-950 dark:text-white font-bold">{{ $campaign->total_delivered }} khách</span>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-800 h-6 rounded-lg overflow-hidden">
                        <div class="bg-blue-400 dark:bg-blue-600 h-full rounded-lg text-[10px] font-bold text-white flex items-center justify-center" style="width: {{ max($deliveredPercentage, 8) }}%">{{ $deliveredPercentage }}%</div>
                    </div>
                </div>

                <!-- Opened -->
                @php
                    $openedPercentage = $campaign->total_delivered > 0 ? round(($campaign->total_opened / $campaign->total_delivered) * 100, 1) : 0;
                @endphp
                <div>
                    <div class="flex justify-between text-xs font-medium mb-1">
                        <span class="text-gray-700 dark:text-gray-300">3. Đã mở (Opened)</span>
                        <span class="text-gray-950 dark:text-white font-bold">{{ $campaign->total_opened }} khách</span>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-800 h-6 rounded-lg overflow-hidden">
                        <div class="bg-success-400 dark:bg-success-600 h-full rounded-lg text-[10px] font-bold text-white flex items-center justify-center" style="width: {{ max($openedPercentage, 8) }}%">{{ $openedPercentage }}%</div>
                    </div>
                </div>

                <!-- Clicked -->
                @php
                    $clickedPercentage = $campaign->total_delivered > 0 ? round(($campaign->total_clicked / $campaign->total_delivered) * 100, 1) : 0;
                @endphp
                <div>
                    <div class="flex justify-between text-xs font-medium mb-1">
                        <span class="text-gray-700 dark:text-gray-300">4. Đã click (Clicked)</span>
                        <span class="text-gray-950 dark:text-white font-bold">{{ $campaign->total_clicked }} khách</span>
                    </div>
                    <div class="w-full bg-gray-100 dark:bg-gray-800 h-6 rounded-lg overflow-hidden">
                        <div class="bg-brand-500 h-full rounded-lg text-[10px] font-bold text-white flex items-center justify-center" style="width: {{ max($clickedPercentage, 8) }}%">{{ $clickedPercentage }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Targets & Details Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] lg:col-span-2">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Chi tiết chiến dịch</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-theme-sm">
                <div>
                    <span class="block text-xs font-medium text-gray-400">Tên chiến dịch</span>
                    <span class="block text-gray-850 dark:text-white font-medium mt-1">{{ $campaign->name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-400">Tiêu đề nhận thư</span>
                    <span class="block text-gray-850 dark:text-white font-medium mt-1">{{ $campaign->subject }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-400">Thời gian tạo</span>
                    <span class="block text-gray-850 dark:text-white font-medium mt-1">{{ $campaign->created_at->format('d/m/Y H:i:s') }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-400">Thời gian thực gửi</span>
                    <span class="block text-gray-850 dark:text-white font-medium mt-1">{{ $campaign->sent_at ? $campaign->sent_at->format('d/m/Y H:i:s') : 'Chưa gửi' }}</span>
                </div>

                <div class="col-span-1 md:col-span-2 border-t border-gray-100 dark:border-gray-800 pt-3 mt-1">
                    <span class="block text-xs font-medium text-gray-400 mb-2">Bộ lọc đối tượng gửi thư</span>
                    <div class="space-y-1 text-xs">
                        <div class="flex gap-2">
                            <span class="text-gray-400 font-medium">Khóa học:</span>
                            @if (!empty($campaign->target_filters['course_ids']))
                                <span class="text-gray-800 dark:text-gray-200">IDs ({{ implode(', ', $campaign->target_filters['course_ids']) }})</span>
                            @else
                                <span class="text-gray-400 italic">Tất cả khóa học</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-400 font-medium">Landing Page:</span>
                            @if (!empty($campaign->target_filters['landing_page_ids']))
                                <span class="text-gray-800 dark:text-gray-200">IDs ({{ implode(', ', $campaign->target_filters['landing_page_ids']) }})</span>
                            @else
                                <span class="text-gray-400 italic">Tất cả Landing Page</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-400 font-medium">Trạng thái thanh toán:</span>
                            <span class="text-gray-800 dark:text-gray-200 uppercase font-semibold">
                                @if(($campaign->target_filters['payment_status'] ?? '') === 'paid')
                                    Đã thanh toán (Paid)
                                @elseif(($campaign->target_filters['payment_status'] ?? '') === 'unpaid')
                                    Chưa thanh toán (Pending)
                                @else
                                    Tất cả đơn
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Interaction logs list tabs -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ logTab: 'all' }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 border-b border-gray-150 dark:border-gray-800 pb-3">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Danh sách khách nhận thư</h3>
            
            <div class="flex flex-wrap p-1 bg-gray-100 dark:bg-gray-800 rounded-xl text-xs font-semibold">
                <button type="button" @click="logTab = 'all'" :class="logTab === 'all' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg transition duration-150">
                    Tất cả ({{ $allLogs->count() }})
                </button>
                <button type="button" @click="logTab = 'opened'" :class="logTab === 'opened' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg transition duration-150">
                    Đã mở ({{ $openedLogs->count() }})
                </button>
                <button type="button" @click="logTab = 'clicked'" :class="logTab === 'clicked' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg transition duration-150">
                    Đã Click ({{ $clickedLogs->count() }})
                </button>
                <button type="button" @click="logTab = 'bounced'" :class="logTab === 'bounced' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-950 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg transition duration-150">
                    Bị Lỗi / Bounce ({{ $bouncedLogs->count() }})
                </button>
            </div>
        </div>

        <div class="max-h-96 overflow-y-auto custom-scrollbar">
            <!-- All Logs -->
            <div x-show="logTab === 'all'">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Học viên</th>
                            <th class="py-2.5">Email nhận thư</th>
                            <th class="py-2.5">Trạng thái cuối</th>
                            <th class="py-2.5">Đơn hàng tương ứng</th>
                            <th class="py-2.5 text-right">Cập nhật lúc</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($allLogs as $log)
                            <tr>
                                <td class="py-3 font-medium text-gray-900 dark:text-white">{{ $log->customer->name ?? 'Khách vãng lai' }}</td>
                                <td class="py-3 font-mono text-xs">{{ $log->email }}</td>
                                <td class="py-3">
                                    <span class="text-[10px] uppercase font-semibold px-2 py-0.5 rounded
                                        @if($log->status === 'clicked') bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400
                                        @elseif($log->status === 'opened') bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400
                                        @elseif($log->status === 'bounced') bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400
                                        @else bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 @endif">
                                        {{ $log->status }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($log->order)
                                        <span class="font-mono text-xs">{{ $log->order->order_code }}</span>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right text-gray-400 text-xs">{{ $log->updated_at->format('d/m H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">Chưa có bản ghi tương tác nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Opened Logs -->
            <div x-show="logTab === 'opened'" style="display: none;">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Học viên</th>
                            <th class="py-2.5">Email</th>
                            <th class="py-2.5">Trạng thái</th>
                            <th class="py-2.5 text-right">Thời gian ghi nhận</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($openedLogs as $log)
                            <tr>
                                <td class="py-3 font-medium text-gray-900 dark:text-white">{{ $log->customer->name ?? 'Chưa rõ' }}</td>
                                <td class="py-3 font-mono text-xs">{{ $log->email }}</td>
                                <td class="py-3">
                                    <span class="text-[10px] uppercase font-semibold px-2 py-0.5 rounded bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400">Opened</span>
                                </td>
                                <td class="py-3 text-right text-gray-400 text-xs">{{ $log->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-400">Chưa có ai mở email.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Clicked Logs -->
            <div x-show="logTab === 'clicked'" style="display: none;">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Học viên</th>
                            <th class="py-2.5">Email</th>
                            <th class="py-2.5">Trạng thái</th>
                            <th class="py-2.5 text-right">Thời gian bấm link</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($clickedLogs as $log)
                            <tr>
                                <td class="py-3 font-medium text-gray-900 dark:text-white">{{ $log->customer->name ?? 'Chưa rõ' }}</td>
                                <td class="py-3 font-mono text-xs">{{ $log->email }}</td>
                                <td class="py-3">
                                    <span class="text-[10px] uppercase font-semibold px-2 py-0.5 rounded bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">Clicked Link</span>
                                </td>
                                <td class="py-3 text-right text-gray-400 text-xs">{{ $log->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-400">Chưa có ai click vào link trong email.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bounced Logs -->
            <div x-show="logTab === 'bounced'" style="display: none;">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-500 text-xs">
                            <th class="py-2.5">Email</th>
                            <th class="py-2.5">Lý do lỗi / Chi tiết lỗi</th>
                            <th class="py-2.5 text-right">Thời gian lỗi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/30 text-theme-sm text-gray-700 dark:text-gray-300">
                        @forelse($bouncedLogs as $log)
                            <tr>
                                <td class="py-3 font-mono text-xs text-red-500 font-semibold">{{ $log->email }}</td>
                                <td class="py-3 text-xs text-gray-500 dark:text-gray-400">{{ $log->error_message ?: 'Hòm thư bị trả lại (Bounced / Blocked)' }}</td>
                                <td class="py-3 text-right text-gray-400 text-xs">{{ $log->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-400">Tuyệt vời! Không có email nào bị lỗi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

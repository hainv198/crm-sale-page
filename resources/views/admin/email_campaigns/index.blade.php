@extends('layouts.app', ['title' => 'Chiến dịch Email Marketing'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Chiến dịch Email" />
        <div>
            <a href="{{ route('admin.email-campaigns.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tạo chiến dịch mới
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto custom-scrollbar pb-32">
            <table class="w-full min-w-[1100px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Chiến dịch</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Lịch hẹn</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Trạng thái</p>
                        </th>
                        <th class="px-5 py-3 text-center sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Gửi / Nhận</p>
                        </th>
                        <th class="px-5 py-3 text-center sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Mở / Click</p>
                        </th>
                        <th class="px-5 py-3 text-center sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Hủy / Bounced</p>
                        </th>
                        <th class="px-5 py-3 text-right sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thao tác</p>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($campaigns as $campaign)
                        @php
                            $delivered = $campaign->total_delivered;
                            $openRate = $delivered > 0 ? round(($campaign->total_opened / $delivered) * 100, 1) : 0;
                            $clickRate = $delivered > 0 ? round(($campaign->total_clicked / $delivered) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <div>
                                    <span class="block font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $campaign->name }}</span>
                                    <span class="block text-gray-550 text-theme-xs dark:text-gray-400 mt-0.5">Sub: {{ $campaign->subject }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if ($campaign->scheduled_at)
                                    <span class="block text-gray-800 text-theme-sm dark:text-white/90">{{ $campaign->scheduled_at->format('d/m/Y H:i') }}</span>
                                    <span class="block text-gray-400 text-theme-xs">
                                        @if ($campaign->sent_at)
                                            Thực gửi: {{ $campaign->sent_at->format('H:i') }}
                                        @else
                                            Hẹn giờ
                                        @endif
                                    </span>
                                @else
                                    <span class="text-gray-400 text-theme-xs italic">Chưa hẹn giờ</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @switch($campaign->status)
                                    @case('draft')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300">Nháp</span>
                                        @break
                                    @case('scheduled')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-400">Đã hẹn lịch</span>
                                        @break
                                    @case('sending')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400 animate-pulse">Đang gửi...</span>
                                        @break
                                    @case('sent')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Đã hoàn thành</span>
                                        @break
                                    @case('failed')
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">Thất bại</span>
                                        @break
                                    @default
                                        <span class="text-theme-xs inline-block rounded-full px-2.5 py-0.5 font-medium bg-gray-50 text-gray-700">{{ $campaign->status }}</span>
                                @endswitch
                            </td>
                            <td class="px-5 py-4 text-center sm:px-6">
                                <span class="block text-gray-800 font-semibold text-theme-sm dark:text-white/90">{{ number_format($campaign->total_sent) }}</span>
                                <span class="block text-gray-500 text-theme-xs dark:text-gray-400">Nhận: {{ number_format($campaign->total_delivered) }}</span>
                            </td>
                            <td class="px-5 py-4 text-center sm:px-6">
                                <span class="block text-gray-800 font-semibold text-theme-sm dark:text-white/90">{{ $openRate }}%</span>
                                <span class="block text-gray-500 text-theme-xs dark:text-gray-400">Click: {{ $clickRate }}%</span>
                            </td>
                            <td class="px-5 py-4 text-center sm:px-6">
                                <span class="block text-gray-800 font-semibold text-theme-sm dark:text-white/90">{{ number_format($campaign->total_unsubscribed) }}</span>
                                <span class="block text-gray-500 text-theme-xs dark:text-gray-400">Bị trả lại: {{ number_format($campaign->total_bounced) }}</span>
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <div class="relative inline-block text-left" x-data="{ open: false }">
                                    <button @click="open = !open" @click.outside="open = false" class="text-gray-500 hover:text-gray-750 dark:text-gray-400 dark:hover:text-gray-300 p-1.5 rounded-lg bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM18 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </button>
                                    
                                    <div x-show="open" 
                                         x-transition:enter="transition ease-out duration-100" 
                                         x-transition:enter-start="transform opacity-0 scale-95" 
                                         x-transition:enter-end="transform opacity-100 scale-100" 
                                         x-transition:leave="transition ease-in duration-75" 
                                         x-transition:leave-start="transform opacity-100 scale-100" 
                                         x-transition:leave-end="transform opacity-0 scale-95" 
                                         class="absolute right-0 mt-2 w-52 origin-top-right rounded-xl bg-white dark:bg-gray-900 border border-gray-150 dark:border-gray-800 shadow-lg z-50 divide-y divide-gray-100 dark:divide-gray-800" 
                                         style="display: none;">
                                        
                                        <div class="py-1">
                                            <!-- Report details -->
                                            <a href="{{ route('admin.email-campaigns.show', $campaign->id) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left w-full">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path>
                                                </svg>
                                                Xem báo cáo chi tiết
                                            </a>

                                            <!-- Manual Sync Stats -->
                                            @if ($campaign->status === 'sent')
                                                <form action="{{ route('admin.email-campaigns.sync', $campaign->id) }}" method="POST" class="inline w-full">
                                                    @csrf
                                                    <button type="submit" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800/50 text-left w-full bg-transparent border-0 cursor-pointer">
                                                        <svg class="w-4 h-4 text-gray-400 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.5"></path>
                                                        </svg>
                                                        Đồng bộ lại chỉ số
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <div class="py-1">
                                            <!-- Delete -->
                                            <button type="button" @click="open = false; $dispatch('open-delete-modal', { url: '{{ route('admin.email-campaigns.destroy', $campaign->id) }}', title: '{{ $campaign->name }}' })" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50/50 dark:text-red-400 dark:hover:bg-red-950/20 text-left bg-transparent border-0 cursor-pointer">
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Xóa chiến dịch
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Chưa có chiến dịch email nào được tạo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reusable Delete Confirm Modal -->
    <div x-data="{ 
        open: false, 
        actionUrl: '', 
        campaignName: '',
        confirmDelete(url, title) {
            this.actionUrl = url;
            this.campaignName = title;
            this.open = true;
        }
    }" 
    @open-delete-modal.window="confirmDelete($event.detail.url, $event.detail.title)"
    class="relative z-[99999]" x-show="open" style="display: none;">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 border border-gray-100 dark:border-gray-800">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white" id="modal-title">Xác nhận xóa</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Bạn có chắc chắn muốn xóa chiến dịch <strong class="text-gray-950 dark:text-white" x-text="campaignName"></strong>? Hành động này sẽ xóa dữ liệu thống kê liên quan nhưng không thu hồi lại email đã gửi.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse gap-3">
                        <form :action="actionUrl" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition duration-200">
                                Xóa chiến dịch
                            </button>
                        </form>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-850 sm:mt-0 sm:w-auto transition duration-200">
                            Hủy bỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

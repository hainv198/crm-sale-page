@extends('layouts.app', ['title' => 'Email Tự động (Auto-responders)'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Cấu hình Email Tự động" />
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto custom-scrollbar">
            <table class="w-full min-w-[900px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Khóa học / Sản phẩm</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Email khi Đăng ký mới (Chưa thanh toán)</p>
                        </th>
                        <th class="px-5 py-3 text-left sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Email khi Đã thanh toán</p>
                        </th>
                        <th class="px-5 py-3 text-right sm:px-6">
                            <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Thao tác</p>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($courses as $course)
                        @php
                            $regTrigger = $course->emailTriggers->where('trigger_type', 'registration')->first();
                            $payTrigger = $course->emailTriggers->where('trigger_type', 'payment_success')->first();
                        @endphp
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <div>
                                    <span class="block font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $course->name }}</span>
                                    <span class="block font-mono text-gray-400 text-theme-xs mt-0.5">{{ $course->code }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if ($regTrigger)
                                    <div class="flex items-center gap-2">
                                        @if ($regTrigger->is_active)
                                            <span class="inline-flex w-2.5 h-2.5 rounded-full bg-success-500"></span>
                                            <span class="text-gray-800 text-theme-sm dark:text-white/90 font-medium max-w-[250px] truncate" title="{{ $regTrigger->email_subject }}">{{ $regTrigger->email_subject }}</span>
                                        @else
                                            <span class="inline-flex w-2.5 h-2.5 rounded-full bg-gray-300 dark:bg-gray-700"></span>
                                            <span class="text-gray-400 text-theme-sm line-through max-w-[250px] truncate" title="{{ $regTrigger->email_subject }}">{{ $regTrigger->email_subject }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 text-theme-xs italic">Sử dụng mẫu mặc định của hệ thống</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                @if ($payTrigger)
                                    <div class="flex items-center gap-2">
                                        @if ($payTrigger->is_active)
                                            <span class="inline-flex w-2.5 h-2.5 rounded-full bg-success-500"></span>
                                            <span class="text-gray-800 text-theme-sm dark:text-white/90 font-medium max-w-[250px] truncate" title="{{ $payTrigger->email_subject }}">{{ $payTrigger->email_subject }}</span>
                                        @else
                                            <span class="inline-flex w-2.5 h-2.5 rounded-full bg-gray-300 dark:bg-gray-700"></span>
                                            <span class="text-gray-400 text-theme-sm line-through max-w-[250px] truncate" title="{{ $payTrigger->email_subject }}">{{ $payTrigger->email_subject }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 text-theme-xs italic">Sử dụng mẫu mặc định của hệ thống</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right sm:px-6">
                                <a href="{{ route('admin.course-email-triggers.edit', $course->id) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-brand-500 bg-brand-50 hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-400 dark:hover:bg-brand-500/20 rounded-lg transition duration-150">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Cấu hình
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                Không tìm thấy khóa học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

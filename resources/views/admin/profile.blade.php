@extends('layouts.app', ['title' => 'Thông tin cá nhân'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Thông tin cá nhân" />
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl dark:bg-emerald-500/15 dark:text-emerald-500 dark:border-emerald-500/20">
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    @endif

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

    <div class="max-w-2xl">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cập nhật hồ sơ cá nhân</h3>
            
            <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Họ và tên *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" placeholder="Nhập họ và tên..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                </div>

                <div>
                    <label for="email" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Email *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" placeholder="email@example.com" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                </div>

                <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4 space-y-4">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Đổi mật khẩu (Để trống nếu không muốn thay đổi)</h4>
                    
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mật khẩu mới</label>
                            <input type="password" name="password" id="password" placeholder="Mật khẩu mới..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Xác nhận mật khẩu mới</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Xác nhận mật khẩu..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                        Cập nhật hồ sơ
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

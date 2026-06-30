@extends('layouts.app', ['title' => 'Chỉnh sửa Khách hàng: ' . $customer->name])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại chi tiết
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
            Chỉnh sửa khách hàng: {{ $customer->name }}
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
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Họ và tên *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Số điện thoại *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Phân loại / Trạng thái</label>
                    <select name="status" id="status" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-950">
                        <option value="active" {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="vip" {{ old('status', $customer->status) === 'vip' ? 'selected' : '' }}>VIP</option>
                        <option value="blacklisted" {{ old('status', $customer->status) === 'blacklisted' ? 'selected' : '' }}>Blacklist</option>
                    </select>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Mật khẩu mới (Bỏ trống nếu giữ nguyên)</label>
                    <input type="password" name="password" id="password" placeholder="Nhập mật khẩu mới"
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label for="note" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Ghi chú chăm sóc</label>
                <textarea name="note" id="note" rows="5" placeholder="Thông tin bổ sung về khách hàng..."
                    class="w-full px-4 py-3 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">{{ old('note', $customer->note) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-150 hover:bg-gray-200 rounded-lg transition dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Hủy bỏ
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
@endsection

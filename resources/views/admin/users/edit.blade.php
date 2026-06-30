@extends('layouts.app', ['title' => 'Chỉnh sửa tài khoản'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Chỉnh sửa tài khoản" />
    </div>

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
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Chỉnh sửa thông tin</h3>
            
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Họ và tên *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" placeholder="Nhập họ và tên tài khoản..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                </div>

                <div>
                    <label for="email" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Email đăng nhập *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" placeholder="username@example.com" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                </div>

                <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4">
                    <label for="password" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="password" id="password" placeholder="Nhập mật khẩu mới (tối thiểu 8 ký tự)..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                </div>

                <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4" x-data="{ role: '{{ old('role', $user->role) }}' }">
                    <div class="mb-4">
                        <label for="role" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Quyền *</label>
                        <select name="role" id="role" x-model="role" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white" required>
                            <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Quản trị viên cấp cao</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                            <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Biên tập viên</option>
                        </select>
                    </div>

                    <!-- Permissions Checkboxes -->
                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4" x-show="role !== 'super_admin'">
                        <label class="block mb-3 text-sm font-semibold text-gray-800 dark:text-white/90">Quyền hiển thị menu (Sidebar)</label>
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                            @php
                                $perms = $user->permissions ?: [];
                            @endphp
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="dashboard" {{ in_array('dashboard', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Dashboard</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="courses" {{ in_array('courses', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Khóa học & Sản phẩm</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="landing_pages" {{ in_array('landing_pages', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Landing Pages</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="customers" {{ in_array('customers', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Khách hàng</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="orders" {{ in_array('orders', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Đơn hàng</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="reports" {{ in_array('reports', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Báo cáo doanh thu</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="users" {{ in_array('users', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Quản lý tài khoản</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 select-none cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="settings" {{ in_array('settings', $perms) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                <span>Cấu hình hệ thống</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-4" x-show="role === 'super_admin'" style="display: none;">
                        <p class="text-xs text-gray-500 bg-gray-50 dark:bg-gray-800 p-3 rounded-lg">
                            💡 <strong>Lưu ý:</strong> Tài khoản <strong>Quản trị viên cấp cao (Super Admin)</strong> mặc định sẽ có toàn bộ quyền truy cập tài nguyên trong hệ thống.
                        </p>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg border border-gray-200 transition duration-200">
                        Hủy
                    </a>
                    <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                        Cập nhật tài khoản
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

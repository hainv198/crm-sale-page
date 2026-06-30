@extends('layouts.student', ['title' => 'Hồ sơ cá nhân'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
    
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('student.dashboard') }}" class="inline-flex items-center hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Bảng điều khiển
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-slate-300 dark:text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-1 md:ml-2 text-slate-800 dark:text-slate-200 font-semibold">Hồ sơ cá nhân</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Success & Error Alert Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-250 dark:border-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-start space-x-3 transition">
            <svg class="w-5 h-5 mt-0.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <span class="font-bold">Thành công!</span>
                <p class="text-sm mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-250 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 rounded-2xl flex items-start space-x-3 transition">
            <svg class="w-5 h-5 mt-0.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <span class="font-bold">Đã có lỗi xảy ra:</span>
                <ul class="list-disc pl-5 space-y-1 text-sm mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Quick Profile Card & Stats -->
        <div class="space-y-8">
            
            <!-- Quick Profile Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 text-center transition flex flex-col items-center">
                
                @php
                    $words = explode(' ', $customer->name);
                    $initials = '';
                    if(count($words) >= 2) {
                        $initials = mb_substr($words[count($words)-2], 0, 1) . mb_substr($words[count($words)-1], 0, 1);
                    } else if(count($words) == 1) {
                        $initials = mb_substr($words[0], 0, 2);
                    }
                    $initials = mb_strtoupper($initials);
                @endphp
                
                <!-- Avatar circle -->
                <div class="w-24 h-24 bg-gradient-to-tr from-indigo-500 to-violet-500 rounded-full flex items-center justify-center text-white text-3xl font-extrabold shadow-lg shadow-indigo-100 dark:shadow-none mb-4">
                    {{ $initials }}
                </div>
                
                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white leading-snug">{{ $customer->name }}</h3>
                <span class="text-xs bg-indigo-50 dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold px-3 py-1 rounded-full uppercase tracking-wider mt-2">Học viên</span>
                
                <div class="w-full border-t border-slate-100 dark:border-slate-700 my-6"></div>
                
                <!-- Info details -->
                <div class="w-full space-y-4 text-left">
                    <div class="flex items-center space-x-3 text-slate-600 dark:text-slate-400">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="text-sm truncate">{{ $customer->email }}</span>
                    </div>
                    <div class="flex items-center space-x-3 text-slate-600 dark:text-slate-400">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span class="text-sm">{{ $customer->phone }}</span>
                    </div>
                </div>
            </div>

            <!-- Course Stats Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4 transition">
                <h4 class="font-extrabold text-slate-900 dark:text-white tracking-tight">Khóa học đăng ký</h4>
                <div class="space-y-3">
                    @forelse($enrollments as $enrollment)
                        <a href="{{ route('student.courses.classroom', $enrollment->course->id) }}" 
                           class="block p-3 rounded-2xl border border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-700/30 hover:border-indigo-100 dark:hover:border-indigo-900 transition-all duration-200 group">
                            <div class="space-y-2">
                                <div class="flex justify-between items-start">
                                    <span class="text-sm font-bold text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 line-clamp-1 leading-snug transition-colors">
                                        {{ $enrollment->course->name }}
                                    </span>
                                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 ml-2 whitespace-nowrap">
                                        {{ $enrollment->progress_percent }}%
                                    </span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full transition-all" style="width: {{ $enrollment->progress_percent }}%"></div>
                                </div>
                                <div class="flex items-center text-[10px] font-bold text-indigo-600 dark:text-indigo-400 group-hover:translate-x-0.5 transition-transform space-x-1 pt-0.5">
                                    <span>Vào học ngay</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="text-slate-400 dark:text-slate-500 text-xs py-2 text-center">Chưa đăng ký khóa học nào</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Column: Info & Password Change Form -->
        <div class="lg:col-span-2 space-y-8">
            
            <form action="{{ route('student.profile.update') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Personal Info Card -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8 space-y-6 transition">
                    <div class="border-b border-slate-100 dark:border-slate-700 pb-4">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">Thông tin cá nhân</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">Cập nhật thông tin liên hệ cơ bản của bạn trên hệ thống.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Họ và tên</label>
                            <input type="text" name="name" id="name" required value="{{ old('name', $customer->name) }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Số điện thoại</label>
                            <input type="text" name="phone" id="phone" required value="{{ old('phone', $customer->phone) }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Địa chỉ Email</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', $customer->email) }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Password Change Card -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8 space-y-6 transition">
                    <div class="border-b border-slate-100 dark:border-slate-700 pb-4">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">Thay đổi mật khẩu</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">Để trống phần này nếu bạn không muốn đổi mật khẩu.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="current_password" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wide">Mật khẩu hiện tại</label>
                                @if(!$customer->password)
                                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-medium">Mặc định là SĐT của bạn nếu chưa từng đổi</span>
                                @endif
                            </div>
                            <input type="password" name="current_password" id="current_password" placeholder="••••••••"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="new_password" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Mật khẩu mới</label>
                                <input type="password" name="new_password" id="new_password" placeholder="Tối thiểu 6 ký tự"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                            </div>
                            <div>
                                <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wide">Xác nhận mật khẩu mới</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="Xác nhận mật khẩu mới"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition placeholder:text-slate-400 text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-8 py-3.5 bg-indigo-650 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-lg shadow-indigo-150 dark:shadow-none hover:-translate-y-0.5 transition duration-200 block text-sm cursor-pointer">
                        Lưu thay đổi hồ sơ
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
@endsection

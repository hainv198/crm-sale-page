@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative z-1 bg-white p-6 sm:p-0 dark:bg-gray-900">
        <div class="relative flex h-screen w-full flex-col justify-center sm:p-0 lg:flex-row dark:bg-gray-900">
            <!-- Form Side -->
            <div class="flex w-full flex-1 flex-col lg:w-1/2 justify-between py-6">
                <!-- Back Link -->
                <div class="mx-auto w-full max-w-md px-6">
                    <a href="/"
                        class="inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <svg class="stroke-current mr-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Quay lại Trang chủ
                    </a>
                </div>

                <!-- Main Login Card Container -->
                <div class="mx-auto flex w-full max-w-md flex-col justify-center px-6"
                    x-data="{
                        activeTab: 'otp',
                        otpStep: 'email',
                        email: '{{ old('email') }}',
                        otp: '',
                        keepLoggedIn: false,
                        errorMessage: '',
                        successMessage: '',
                        isSendingOtp: false,
                        
                        sendOtpCode() {
                            if (!this.email) {
                                this.errorMessage = 'Vui lòng nhập địa chỉ email.';
                                return;
                            }
                            this.isSendingOtp = true;
                            this.errorMessage = '';
                            this.successMessage = '';
                            
                            fetch('{{ route('login.otp.send') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ email: this.email })
                            })
                            .then(response => response.json())
                            .then(data => {
                                this.isSendingOtp = false;
                                if (data.success) {
                                    this.otpStep = 'otp';
                                    this.successMessage = data.message;
                                } else {
                                    this.errorMessage = data.message;
                                }
                            })
                            .catch(err => {
                                this.isSendingOtp = false;
                                this.errorMessage = 'Không thể kết nối máy chủ gửi OTP. Vui lòng thử lại sau.';
                            });
                        }
                    }">
                    
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">
                            Đăng nhập hệ thống
                        </h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Vui lòng lựa chọn hình thức xác thực bên dưới
                        </p>
                    </div>

                    <!-- Tabs Switcher -->
                    <div class="flex p-1 mb-6 rounded-xl bg-gray-100 dark:bg-gray-800">
                        <button type="button" @click="activeTab = 'otp'; errorMessage = ''; successMessage = ''"
                            :class="activeTab === 'otp' ? 'bg-white text-gray-800 font-semibold shadow-xs dark:bg-gray-700 dark:text-white' : 'text-gray-500 hover:text-gray-800 dark:hover:text-white'"
                            class="w-1/2 py-2.5 text-xs font-semibold text-center rounded-lg transition duration-200 cursor-pointer">
                            Mã OTP Email
                        </button>
                        <button type="button" @click="activeTab = 'password'; errorMessage = ''; successMessage = ''"
                            :class="activeTab === 'password' ? 'bg-white text-gray-800 font-semibold shadow-xs dark:bg-gray-700 dark:text-white' : 'text-gray-500 hover:text-gray-800 dark:hover:text-white'"
                            class="w-1/2 py-2.5 text-xs font-semibold text-center rounded-lg transition duration-200 cursor-pointer">
                            Mật khẩu
                        </button>
                    </div>

                    <!-- Alerts -->
                    <div x-show="errorMessage" x-transition class="p-3 mb-4 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg" style="display: none;">
                        <span x-text="errorMessage"></span>
                    </div>

                    <div x-show="successMessage" x-transition class="p-3 mb-4 text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg" style="display: none;">
                        <span x-text="successMessage"></span>
                    </div>

                    @if ($errors->any())
                        <div class="p-3 mb-4 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Flow 1: Email OTP Login -->
                    <div x-show="activeTab === 'otp'">
                        
                        <!-- Step 1: Input Email -->
                        <div x-show="otpStep === 'email'">
                            <div class="space-y-4">
                                <div>
                                    <label for="otp_email" class="block mb-2 text-xs font-bold tracking-wider text-gray-400 uppercase">EMAIL ĐĂNG KÝ CRM</label>
                                    <div class="relative rounded-xl shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <input type="email" id="otp_email" x-model="email" placeholder="Ví dụ: admin@reset.vn" 
                                            class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl bg-gray-50/30 focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 outline-none transition duration-150 dark:border-gray-700 dark:bg-gray-900 dark:text-white" required>
                                    </div>
                                </div>
                                
                                <div>
                                    <button type="button" @click="sendOtpCode()" :disabled="isSendingOtp"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 text-sm font-semibold text-white rounded-xl bg-brand-500 hover:bg-brand-600 disabled:bg-gray-300 transition duration-200 shadow-md shadow-brand-500/10 cursor-pointer">
                                        <span x-show="isSendingOtp" class="inline-block animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full mr-1"></span>
                                        Nhận mã OTP qua Email
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Input OTP -->
                        <div x-show="otpStep === 'otp'" style="display: none;">
                            <form action="{{ route('login.otp.verify') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" :value="email">
                                <input type="hidden" name="keep_logged_in" :value="keepLoggedIn ? 1 : 0">

                                <div class="space-y-4">
                                    <div>
                                        <div class="flex justify-between items-center mb-2">
                                            <label for="otp_code" class="block text-xs font-bold tracking-wider text-gray-400 uppercase">NHẬP MÃ OTP (6 CHỮ SỐ)</label>
                                            <a href="#" @click.prevent="otpStep = 'email'; otp = ''; errorMessage = ''; successMessage = ''" class="text-xs text-brand-500 hover:underline">Đổi email</a>
                                        </div>
                                        <input type="text" name="otp" id="otp_code" x-model="otp" maxlength="6" placeholder="______" class="w-full px-4 py-3 text-center tracking-widest text-lg font-bold border border-gray-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white" required>
                                    </div>

                                    <div>
                                        <button type="submit" class="w-full px-5 py-3.5 text-sm font-semibold text-white rounded-xl bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10 cursor-pointer">
                                            Xác nhận đăng nhập
                                        </button>
                                    </div>

                                    <div class="text-center">
                                        <span class="text-xs text-gray-500">Không nhận được mã? </span>
                                        <a href="#" @click.prevent="sendOtpCode()" class="text-xs font-medium text-brand-500 hover:underline">Gửi lại OTP</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Flow 2: Traditional Password Login -->
                    <div x-show="activeTab === 'password'" style="display: none;">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <!-- Email -->
                                <div>
                                    <label for="password_email" class="block mb-2 text-xs font-bold tracking-wider text-gray-400 uppercase">EMAIL ĐĂNG NHẬP</label>
                                    <input type="email" id="password_email" name="email" :value="email" @input="email = $event.target.value" placeholder="admin@example.com"
                                        class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white" required />
                                </div>
                                <!-- Password -->
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <label for="password_val" class="block text-xs font-bold tracking-wider text-gray-400 uppercase">MẬT KHẨU</label>
                                        <a href="{{ route('password.request') }}" class="text-xs text-brand-500 hover:underline">Quên mật khẩu?</a>
                                    </div>
                                    <div x-data="{ showPassword: false }" class="relative">
                                        <input :type="showPassword ? 'text' : 'password'"
                                            id="password_val" name="password"
                                            placeholder="Nhập mật khẩu..."
                                            class="w-full py-3 pr-11 pl-4 text-sm border border-gray-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white" required />
                                        <span @click="showPassword = !showPassword"
                                            class="absolute top-1/2 right-4 z-30 -translate-y-1/2 cursor-pointer text-gray-500 dark:text-gray-400">
                                            <svg x-show="!showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z" fill="#98A2B3" /></svg>
                                            <svg x-show="showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" style="display: none;"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z" fill="#98A2B3" /></svg>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <button type="submit" class="w-full px-5 py-3.5 text-sm font-semibold text-white rounded-xl bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10 cursor-pointer">
                                        Đăng nhập
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Remember Me Toggle -->
                    <div class="mt-4 flex items-center select-none">
                        <label for="keep_logged_in_cb" class="flex cursor-pointer items-center text-sm font-normal text-gray-500 dark:text-gray-400">
                            <input type="checkbox" id="keep_logged_in_cb" x-model="keepLoggedIn" class="sr-only" />
                            <div :class="keepLoggedIn ? 'border-brand-500 bg-brand-500' : 'bg-transparent border-gray-300 dark:border-gray-700'"
                                class="mr-3 flex h-5 w-5 items-center justify-center rounded-md border-[1.25px] transition-colors">
                                <span :class="keepLoggedIn ? '' : 'opacity-0'" class="transition-opacity">
                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.2 4L3.8 6.6L8.8 1.4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                            Duy trì đăng nhập
                        </label>
                    </div>

                </div>

                <!-- Footer text -->
                <div class="text-center px-6">
                    <p class="text-xs text-gray-400 font-light">
                        CRM Hainv CRM © 2026. Tất cả quyền được bảo lưu.
                    </p>
                </div>
            </div>

            <!-- Visual Decoration Side (Dark slate with TUD logo) -->
            <div class="bg-brand-950 relative hidden h-full w-full items-center lg:grid lg:w-1/2 dark:bg-white/5">
                <div class="z-1 flex items-center justify-center">
                    <!-- ===== Common Grid Shape Start ===== -->
                    <x-common.common-grid-shape/>
                    <div class="flex max-w-sm flex-col items-center px-6">
                        <a href="/" class="mb-4 block">
                            <img src="/images/logo/logo-dark.svg" alt="Logo" class="h-12 w-auto object-contain" />
                        </a>
                        <p class="text-center text-gray-400 dark:text-white/60 text-sm font-medium mt-2">
                            Hệ thống quản trị CRM Hainv CRM
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

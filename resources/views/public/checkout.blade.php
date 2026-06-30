<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký: {{ $course->name }}</title>
    
    <!-- Tailwind CSS v4 & Google Fonts Inter -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @include('layouts.partials.tracking-scripts')
</head>
<body class="min-h-full flex flex-col justify-center items-center py-8 sm:py-16 px-4 bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200"
    @include('layouts.partials.tracking-noscript')
    x-data="{
        options: {{ json_encode($course->options) }},
        selectedId: (function() {
            const urlParams = new URLSearchParams(window.location.search);
            const optId = urlParams.get('option_id');
            if (optId) return optId;
            const pkgIndex = urlParams.get('package_index');
            const options = {{ json_encode($course->options) }};
            if (pkgIndex !== null && options.length > pkgIndex && pkgIndex >= 0) {
                return options[pkgIndex].id;
            }
            return options.length > 0 ? options[0].id : null;
        })(),
        basePrice: {{ $course->price }},
        baseSalePrice: {{ $course->sale_price ?: 'null' }},
        
        getPriceInfo() {
            if (this.selectedId === null || this.options.length === 0) {
                const finalP = this.baseSalePrice ? this.baseSalePrice : this.basePrice;
                return {
                    final: finalP,
                    original: this.basePrice,
                    isPromo: !!this.baseSalePrice,
                    formatted: this.formatCurrency(finalP)
                };
            }
            const opt = this.options.find(o => o.id == this.selectedId);
            if (!opt) return { final: 0, original: 0, isPromo: false, formatted: '0 đ' };
            const finalP = opt.sale_price ? opt.sale_price : opt.price;
            return {
                final: finalP,
                original: opt.price,
                isPromo: !!opt.sale_price,
                formatted: this.formatCurrency(finalP)
            };
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
        }
    }">

    <!-- Decorative Top / Left Blur Orb -->
    <div class="fixed -top-40 -left-40 w-96 h-96 rounded-full bg-brand-500/10 blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-40 -right-40 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

    <!-- Main Container -->
    <div class="max-w-6xl w-full grid grid-cols-1 md:grid-cols-2 rounded-[32px] overflow-hidden shadow-2xl shadow-gray-300/60 bg-white border border-gray-100/50">
        
        <!-- Left Side: Dark Slate Offer Card -->
        <div class="bg-gradient-to-br from-[#0c142b] via-[#090e1f] to-[#04060d] text-white p-8 sm:p-12 flex flex-col justify-between min-h-[460px] md:min-h-[560px] relative overflow-hidden border-r border-gray-800/20">
            <!-- Subtle internal glow -->
            <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full bg-brand-500/5 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-emerald-500/5 blur-3xl pointer-events-none"></div>

            <div class="space-y-8 relative z-10">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="/images/logo/logo-dark.svg" alt="Logo" class="h-10 w-auto object-contain" />
                </div>
                
                <!-- Tag & Name -->
                <div class="space-y-4">
                    <span class="inline-block text-[10px] font-extrabold tracking-widest text-[#10b981] bg-[#10b981]/10 px-3.5 py-1 rounded-full uppercase border border-[#10b981]/20">
                        Đăng ký thành viên
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight text-white drop-shadow-sm">
                        {{ $course->name }}
                    </h1>
                    <p class="text-sm text-gray-400 leading-relaxed max-w-sm font-light">
                        Đăng ký thành công khóa học để nâng cao kiến thức bản thân cùng đội ngũ chuyên gia của CRM Hainv.
                    </p>
                </div>

                <!-- Benefits List (Dynamic based on selected tier) -->
                <div class="space-y-3 pt-2">
                    <span class="block text-[10px] font-bold tracking-wider text-gray-500 uppercase">Quyền lợi bạn nhận được:</span>
                    <ul class="space-y-3" x-data="{
                        getDefaultPerks() {
                            return [
                                'Truy cập khóa học trọn đời',
                                'Hỗ trợ 1:1 qua nhóm Zalo'
                            ];
                        },
                        getPerks() {
                            if (selectedId === null || options.length === 0) {
                                return this.getDefaultPerks();
                            }
                            const opt = options.find(o => o.id == selectedId);
                            if (!opt || !opt.description) {
                                return this.getDefaultPerks();
                            }
                            return opt.description.split('\n').map(line => line.trim()).filter(line => line.length > 0);
                        }
                    }">
                        <template x-for="(perk, i) in getPerks()" :key="i">
                            <li class="flex items-start gap-3 text-sm text-gray-300 font-normal transition-all duration-300">
                                <span class="flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-400 shrink-0 border border-emerald-500/20 mt-0.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span x-text="perk"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <!-- Price & Payment Summary Highlight Card -->
            <div class="border-t border-gray-800/60 pt-6 mt-8 space-y-2.5 relative z-10">
                <span class="text-[10px] text-gray-400 font-extrabold uppercase tracking-wider">Tổng thanh toán:</span>
                <div class="bg-white/[0.02] border border-white/5 rounded-2xl p-4 flex items-center justify-between">
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-white tracking-tight" x-text="getPriceInfo().formatted">
                            {{ number_format($course->sale_price ?: $course->price, 0, ',', '.') }} đ
                        </span>
                    </div>
                    <span x-show="getPriceInfo().isPromo" class="inline-flex text-[9px] font-extrabold tracking-widest text-[#10b981] bg-[#10b981]/15 px-3 py-1 rounded-lg border border-[#10b981]/20 uppercase">
                        Giá ưu đãi
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Right Side: White Checkout Form -->
        <div class="bg-white p-8 sm:p-12 flex flex-col justify-between min-h-[460px] md:min-h-[560px] overflow-y-auto">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Thông tin đăng ký</h2>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-light">Vui lòng điền đúng thông tin của bạn để chúng tôi kích hoạt tài khoản học viên.</p>
                
                @if ($errors->any())
                    <div class="p-4 mt-4 text-xs text-red-700 bg-red-50/50 border border-red-150/40 rounded-2xl">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('checkout.submit', ['landing_slug' => $landingPage->slug]) }}" method="POST" class="space-y-5 mt-6">
                    @csrf
                    
                    <!-- Hidden tracking values -->
                    <input type="hidden" name="utm_source" value="{{ request()->query('utm_source') }}">
                    <input type="hidden" name="utm_medium" value="{{ request()->query('utm_medium') }}">
                    <input type="hidden" name="utm_campaign" value="{{ request()->query('utm_campaign') }}">
                    <input type="hidden" name="ref" value="{{ request()->query('ref') }}">

                    <!-- Package Selector -->
                    <template x-if="options.length > 0">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Chọn gói học tập</label>
                            <input type="hidden" name="course_option_id" :value="selectedId">
                            <div class="grid grid-cols-3 gap-2.5">
                                <template x-for="opt in options" :key="opt.id">
                                    <div @click="selectedId = opt.id"
                                        class="p-3.5 rounded-2xl border-2 cursor-pointer transition-all duration-200 relative flex flex-col justify-center items-center text-center group hover:-translate-y-0.5"
                                        :class="selectedId == opt.id 
                                            ? 'border-brand-500 bg-brand-500/[0.04] shadow-sm shadow-brand-500/5' 
                                            : 'border-gray-200 hover:border-gray-300 bg-white'">
                                        
                                        <!-- Active Dot Indicator -->
                                        <div class="absolute top-2 right-2 w-3.5 h-3.5 rounded-full flex items-center justify-center border transition-all duration-200"
                                            :class="selectedId == opt.id ? 'border-brand-500 bg-brand-500' : 'border-gray-200 bg-white'">
                                            <div x-show="selectedId == opt.id" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                                        </div>

                                        <div class="w-full">
                                            <span class="block font-extrabold text-xs text-gray-900 truncate" x-text="opt.name"></span>
                                            <span class="block font-bold text-brand-600 text-xs mt-1" x-text="formatCurrency(opt.sale_price ? opt.sale_price : opt.price)"></span>
                                            <template x-if="opt.sale_price">
                                                <span class="block text-[10px] text-gray-400 line-through font-normal mt-0.5" x-text="formatCurrency(opt.price)"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Name Field with Custom Icon -->
                    <div>
                        <label for="name" class="block mb-1.5 text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Họ và tên</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="name" id="name" value="{{ old('name', $customer->name ?? '') }}" placeholder="Nhập họ và tên đầy đủ..." class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl bg-gray-50/30 focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 outline-none transition duration-150" required>
                        </div>
                    </div>

                    <!-- Row: Phone & Email with Custom Icons -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="block mb-1.5 text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Số điện thoại</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $customer->phone ?? '') }}" placeholder="Số điện thoại Zalo..." class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl bg-gray-50/30 focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 outline-none transition duration-150" required>
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block mb-1.5 text-[10px] font-extrabold tracking-wider text-gray-400 uppercase">Email</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <input type="email" name="email" id="email" value="{{ old('email', $customer->email ?? '') }}" placeholder="Địa chỉ email..." class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl bg-gray-50/30 focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 outline-none transition duration-150">
                            </div>
                        </div>
                    </div>

                    <!-- Hidden default value for note -->
                    <input type="hidden" name="note" value="Đăng ký qua Checkout mới">

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 text-sm font-extrabold text-white rounded-2xl bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 active:scale-[0.98] shadow-lg shadow-brand-500/20 hover:shadow-brand-600/35 transition-all duration-200 cursor-pointer">
                            Xác nhận & Đi đến thanh toán
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Disclaimer -->
            <div class="border-t border-gray-100 pt-6 mt-8">
                <p class="text-[10px] text-gray-400 text-center leading-relaxed font-light">
                    CRM Hainv cam kết bảo mật mọi thông tin đăng ký của khách hàng học viên theo đúng quy định pháp luật.
                </p>
            </div>
        </div>

    </div>

</body>
</html>

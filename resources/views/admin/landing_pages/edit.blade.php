@extends('layouts.app', ['title' => 'Chỉnh sửa Landing Page'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Chỉnh sửa Landing Page" />
        <div>
            <a href="{{ route('admin.landing-pages.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
                Quay lại danh sách
            </a>
        </div>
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

    <form action="{{ route('admin.landing-pages.update', $landingPage) }}" method="POST" class="space-y-6" x-data="{
        title: '{{ old('title', $landingPage->title) }}',
        slug: '{{ old('slug', $landingPage->slug) }}',
        showSettingsModal: false,
        activeTab: 'cta',
        generateSlug() {
            this.slug = this.title
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^a-z0-9\s-]|_)+/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    }">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Left 2 Cols: Setup and Custom Code -->
            <div class="lg:col-span-2 space-y-6">
                <!-- General Settings -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Cấu hình chung</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề Landing Page *</label>
                            <input type="text" name="title" id="title" x-model="title" @input="generateSlug()" value="{{ old('title', $landingPage->title) }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="course_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Liên kết Khóa học / Sản phẩm (Tùy chọn)</label>
                                <select name="course_id" id="course_id" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">-- Chọn khóa học --</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id', $landingPage->course_id) == $course->id ? 'selected' : '' }}>{{ $course->name }} ({{ number_format($course->price, 0, ',', '.') }}đ)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="slug" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Slug đường dẫn * (Public URL: domain/{slug})</label>
                                <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug', $landingPage->slug) }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Code Editor (LadiPage/Webcake format) -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Mã giao diện (HTML/CSS/JS)</h3>
                        <span class="text-xs text-gray-500">Thích hợp dán code xuất bản từ LadiPage/Webcake</span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="head_code" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mã chèn trong thẻ &lt;head&gt; (Head Code)</label>
                            <textarea name="head_code" id="head_code" rows="4" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('head_code', $landingPage->head_code) }}</textarea>
                        </div>

                        <div>
                            <label for="custom_css" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Custom CSS (Tự động bọc trong thẻ &lt;style&gt; trong Head)</label>
                            <textarea name="custom_css" id="custom_css" rows="6" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('custom_css', $landingPage->custom_css) }}</textarea>
                        </div>

                        <div>
                            <label for="html_content" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Nội dung HTML Body (Dán toàn bộ mã HTML chính)</label>
                            <textarea name="html_content" id="html_content" rows="12" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('html_content', $landingPage->html_content) }}</textarea>
                        </div>

                        <div>
                            <label for="custom_js" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Custom Javascript (Tự động bọc trong thẻ &lt;script&gt; ở cuối body)</label>
                            <textarea name="custom_js" id="custom_js" rows="6" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('custom_js', $landingPage->custom_js) }}</textarea>
                        </div>

                        <div>
                            <label for="body_end_code" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mã chèn trước thẻ đóng &lt;/body&gt; (Body End Code)</label>
                            <textarea name="body_end_code" id="body_end_code" rows="4" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('body_end_code', $landingPage->body_end_code) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Configurations & Metadata -->
            <div class="space-y-6">
                <!-- Actions & Status -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Lưu hành động</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái phát hành *</label>
                            <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                <option value="draft" {{ old('status', $landingPage->status) == 'draft' ? 'selected' : '' }}>Lưu bản nháp</option>
                                <option value="published" {{ old('status', $landingPage->status) == 'published' ? 'selected' : '' }}>Xuất bản công khai</option>
                            </select>
                        </div>

                        <div>
                            <label for="render_type" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Loại Render *</label>
                            <select name="render_type" id="render_type" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                <option value="custom_code" {{ old('render_type', $landingPage->render_type) == 'custom_code' ? 'selected' : '' }}>Custom HTML Code</option>
                                <option value="template" {{ old('render_type', $landingPage->render_type) == 'template' ? 'selected' : '' }}>Template Builder</option>
                            </select>
                        </div>

                        <button type="button" @click="showSettingsModal = true" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Cài đặt Landing Page
                        </button>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200">
                            Cập nhật Landing Page
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Modal (Popup) -->
        <div x-show="showSettingsModal" 
             class="fixed inset-0 z-[99999] flex items-center justify-center p-4 overflow-y-auto" 
             style="display: none;">
            
            <!-- Backdrop -->
            <div x-show="showSettingsModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showSettingsModal = false"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <!-- Modal Content Wrapper -->
            <div x-show="showSettingsModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-[24px] bg-white dark:bg-gray-950 shadow-2xl transition-all w-full max-w-3xl border border-gray-150 dark:border-gray-800 flex flex-col max-h-[85vh]">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-gray-50/50 dark:bg-transparent">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Cấu hình Cài đặt Landing Page</h3>
                    </div>
                    <button type="button" @click="showSettingsModal = false" class="text-gray-400 hover:text-gray-550 dark:hover:text-gray-300 transition p-1.5 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Tabs Navigation -->
                <div class="border-b border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-950 px-6 pt-2">
                    <nav class="flex gap-6" aria-label="Tabs">
                        <button type="button" 
                                @click="activeTab = 'cta'" 
                                class="py-3 px-1 text-sm font-semibold border-b-2 transition-all duration-150"
                                :class="activeTab === 'cta' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                            Đơn hàng & CTA
                        </button>
                        <button type="button" 
                                @click="activeTab = 'seo'" 
                                class="py-3 px-1 text-sm font-semibold border-b-2 transition-all duration-150"
                                :class="activeTab === 'seo' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                            Cấu hình SEO & Script
                        </button>
                        <button type="button" 
                                @click="activeTab = 'email'" 
                                class="py-3 px-1 text-sm font-semibold border-b-2 transition-all duration-150"
                                :class="activeTab === 'email' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                            Email cá nhân hóa
                        </button>
                        <button type="button" 
                                @click="activeTab = 'thankyou'" 
                                class="py-3 px-1 text-sm font-semibold border-b-2 transition-all duration-150"
                                :class="activeTab === 'thankyou' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                            Trang cảm ơn & Hỗ trợ
                        </button>
                    </nav>
                </div>

                <!-- Modal Content (Scrollable) -->
                <div class="p-6 overflow-y-auto max-h-[55vh] space-y-4 bg-gray-50/30 dark:bg-transparent custom-scrollbar">
                    
                    <!-- Tab 1: Đơn hàng & CTA -->
                    <div x-show="activeTab === 'cta'" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="offer_id" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Mã gói ưu đãi (Offer ID)</label>
                                <input type="text" name="offer_id" id="offer_id" value="{{ old('offer_id', $landingPage->offer_id) }}" placeholder="Ví dụ: RESET-EARLYBIRD" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="cta_label" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Nhãn nút bấm (CTA Label)</label>
                                <input type="text" name="cta_label" id="cta_label" value="{{ old('cta_label', $landingPage->cta_label) }}" placeholder="Đăng ký ngay" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="cta_action_type" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Hành động của nút CTA *</label>
                                <select name="cta_action_type" id="cta_action_type" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    <option value="checkout" {{ old('cta_action_type', $landingPage->cta_action_type) == 'checkout' ? 'selected' : '' }}>Chuyển sang trang Checkout chung</option>
                                    <option value="custom_url" {{ old('cta_action_type', $landingPage->cta_action_type) == 'custom_url' ? 'selected' : '' }}>Mở đường dẫn URL tùy biến</option>
                                </select>
                            </div>
                            <div>
                                <label for="is_course_checkout" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Là đơn hàng khóa học? *</label>
                                <select name="is_course_checkout" id="is_course_checkout" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    <option value="1" {{ old('is_course_checkout', $landingPage->is_course_checkout ? '1' : '0') == '1' ? 'selected' : '' }}>Có (Kích hoạt khóa học)</option>
                                    <option value="0" {{ old('is_course_checkout', $landingPage->is_course_checkout ? '1' : '0') == '0' ? 'selected' : '' }}>Không</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="product_type" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Loại sản phẩm (Product Type) *</label>
                                <input type="text" name="product_type" id="product_type" value="{{ old('product_type', $landingPage->product_type) }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            </div>
                            <div>
                                <label for="checkout_type" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Loại thanh toán (Checkout Type) *</label>
                                <input type="text" name="checkout_type" id="checkout_type" value="{{ old('checkout_type', $landingPage->checkout_type) }}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Cấu hình SEO & Script -->
                    <div x-show="activeTab === 'seo'" class="space-y-4" style="display: none;">
                        <div>
                            <label for="seo_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">SEO Title</label>
                            <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $landingPage->seo_title) }}" placeholder="Tiêu đề chuẩn SEO" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>

                        <div>
                            <label for="seo_description" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">SEO Description</label>
                            <textarea name="seo_description" id="seo_description" rows="3" placeholder="Mô tả chuẩn SEO cho trang..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('seo_description', $landingPage->seo_description) }}</textarea>
                        </div>

                        <div>
                            <label for="thumbnail" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">SEO Share Image (Thumbnail URL)</label>
                            <input type="text" name="thumbnail" id="thumbnail" value="{{ old('thumbnail', $landingPage->thumbnail) }}" placeholder="/images/..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>

                        <div>
                            <label for="tracking_codes" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Mã Script bổ sung (Facebook Pixel, Google Tag...)</label>
                            <textarea name="tracking_codes" id="tracking_codes" rows="4" placeholder="<script>...</script>" class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('tracking_codes', $landingPage->tracking_codes) }}</textarea>
                        </div>
                    </div>

                    <!-- Tab 3: Email cá nhân hóa -->
                    <div x-show="activeTab === 'email'" class="space-y-6" style="display: none;">
                        <!-- Registration Email -->
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-4">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-3 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-brand-500"></span> 1. Email Đăng ký (Chờ thanh toán)
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label for="custom_registration_subject" class="block mb-1 text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu đề Email</label>
                                    <input type="text" name="settings[custom_registration_subject]" id="custom_registration_subject" value="{{ old('settings.custom_registration_subject', $landingPage->settings['custom_registration_subject'] ?? '') }}" placeholder="Ví dụ: Đăng ký thành công khóa học {ten_khoa_hoc}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                                <div>
                                    <label for="custom_registration_body" class="block mb-1 text-xs font-semibold text-gray-700 dark:text-gray-300">Nội dung HTML Email</label>
                                    <textarea name="settings[custom_registration_body]" id="custom_registration_body" rows="6" placeholder="Chào {ho_ten}, bạn vui lòng chuyển khoản..." class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('settings.custom_registration_body', $landingPage->settings['custom_registration_body'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Success Email -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-600 mb-3 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 2. Email Đã thanh toán (Thành công)
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label for="custom_payment_success_subject" class="block mb-1 text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu đề Email</label>
                                    <input type="text" name="settings[custom_payment_success_subject]" id="custom_payment_success_subject" value="{{ old('settings.custom_payment_success_subject', $landingPage->settings['custom_payment_success_subject'] ?? '') }}" placeholder="Ví dụ: Xác nhận thanh toán khóa học {ten_khoa_hoc}" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                                <div>
                                    <label for="custom_payment_success_body" class="block mb-1 text-xs font-semibold text-gray-700 dark:text-gray-300">Nội dung HTML Email</label>
                                    <textarea name="settings[custom_payment_success_body]" id="custom_payment_success_body" rows="6" placeholder="Chào mừng {ho_ten}! Hãy tham gia Zalo học tập tại {link_nhom_zalo}..." class="w-full px-4 py-2 font-mono text-xs border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('settings.custom_payment_success_body', $landingPage->settings['custom_payment_success_body'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl bg-gray-50 dark:bg-gray-800/40 p-3 text-[10px] text-gray-500 leading-relaxed space-y-1">
                            <span class="font-bold block text-gray-700 dark:text-gray-300">Các thẻ placeholder khả dụng:</span>
                            <span>`{ho_ten}`, `{so_dien_thoai}`, `{ten_khoa_hoc}`, `{so_tien_can_thanh_toan}`, `{ma_qr_vietqr}`, `{link_nhom_zalo}`</span>
                        </div>
                    </div>

                    <!-- Tab 4: Trang cảm ơn & Hỗ trợ -->
                    <div x-show="activeTab === 'thankyou'" class="space-y-4" style="display: none;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="zalo_group_url" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Link nhóm Zalo học tập (Ghi đè mặc định của Khóa học)</label>
                                <input type="text" name="settings[zalo_group_url]" id="zalo_group_url" value="{{ old('settings.zalo_group_url', $landingPage->settings['zalo_group_url'] ?? '') }}" placeholder="https://zalo.me/..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="support_phone" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Hotline hỗ trợ (Ghi đè mặc định của Khóa học)</label>
                                <input type="text" name="settings[support_phone]" id="support_phone" value="{{ old('settings.support_phone', $landingPage->settings['support_phone'] ?? '') }}" placeholder="Ví dụ: 0338590088" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>

                        <div>
                            <label for="thank_you_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu đề trang Cảm ơn (Ghi đè mặc định của Khóa học)</label>
                            <input type="text" name="settings[thank_you_title]" id="thank_you_title" value="{{ old('settings.thank_you_title', $landingPage->settings['thank_you_title'] ?? '') }}" placeholder="Ví dụ: Chúc mừng bạn đã đăng ký thành công!" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>

                        <div>
                            <label for="thank_you_pending_message" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Thông báo chờ thanh toán (Ghi đè mặc định của Khóa học)</label>
                            <textarea name="settings[thank_you_pending_message]" id="thank_you_pending_message" rows="3" placeholder="Thông báo hướng dẫn chuyển khoản..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('settings.thank_you_pending_message', $landingPage->settings['thank_you_pending_message'] ?? '') }}</textarea>
                        </div>

                        <div>
                            <label for="thank_you_success_message" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Thông báo thanh toán thành công (Ghi đè mặc định của Khóa học)</label>
                            <textarea name="settings[thank_you_success_message]" id="thank_you_success_message" rows="3" placeholder="Thông báo sau khi đã thanh toán thành công..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('settings.thank_you_success_message', $landingPage->settings['thank_you_success_message'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-end gap-3 bg-gray-50/50 dark:bg-transparent">
                    <button type="button" @click="showSettingsModal = false" class="px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-850 rounded-lg transition">
                        Xác nhận & Đóng
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

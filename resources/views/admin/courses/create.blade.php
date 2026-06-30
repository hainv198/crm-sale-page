@extends('layouts.app', ['title' => 'Khởi tạo Khóa học mới'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between" x-data="{ activeTab: 'basics' }">
        <x-common.page-breadcrumb pageTitle="Khởi tạo Khóa học mới" />
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200 shadow-sm">
                Quay lại danh sách
            </a>
            <button type="submit" form="course-builder-create-form" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                Lưu và Tiếp tục
            </button>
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

    <!-- Main Builder Container -->
    <div x-data="{
        activeTab: 'basics',
        name: '{{ old('name') }}',
        slug: '{{ old('slug') }}',
        options: {{ json_encode(old('options', [])) }},
        
        generateSlug() {
            this.slug = this.name
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^a-z0-9\s-]|_)+/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        },
        addOption() {
            this.options.push({
                id: '',
                name: '',
                price: '',
                sale_price: '',
                description: '',
                status: 'active'
            });
        },
        removeOption(index) {
            this.options.splice(index, 1);
        }
    }">
        <!-- Tab Header Controls -->
        <div class="mb-6 border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-white/[0.02] rounded-xl p-2 flex flex-wrap gap-2">
            <button type="button" @click="activeTab = 'basics'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition" :class="activeTab === 'basics' ? 'bg-brand-500 text-white shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'">
                1. BASICS (THÔNG TIN CƠ BẢN)
            </button>
            <button type="button" @click="activeTab = 'curriculum'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition opacity-60 cursor-not-allowed" disabled title="Khóa học cần được tạo trước">
                2. CURRICULUM (CHƯƠNG TRÌNH HỌC) 🔒
            </button>
            <button type="button" @click="activeTab = 'additional'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition" :class="activeTab === 'additional' ? 'bg-brand-500 text-white shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'">
                3. ADDITIONAL (CẤU HÌNH NÂNG CAO)
            </button>
        </div>

        <form id="course-builder-create-form" action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Content Pane (2 Columns) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- TAB 1: BASICS -->
                    <div x-show="activeTab === 'basics'" class="space-y-6">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Thông tin cơ bản</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề khóa học *</label>
                                    <input type="text" name="name" id="name" x-model="name" @input="generateSlug()" value="{{ old('name') }}" placeholder="Ví dụ: Thiết kế cuộc đời Reset K02" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="code" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mã khóa học *</label>
                                        <input type="text" name="code" id="code" value="{{ old('code') }}" placeholder="Ví dụ: RESET-K02" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    </div>
                                    <div>
                                        <label for="slug" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Slug đường dẫn *</label>
                                        <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug') }}" placeholder="Ví dụ: reset-k02" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    </div>
                                </div>

                                <div>
                                    <label for="description" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mô tả chi tiết</label>
                                    <textarea name="description" id="description" rows="6" placeholder="Mô tả nội dung chương trình học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('description') }}</textarea>
                                </div>

                                <div>
                                    <label for="short_description" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mô tả ngắn khóa học (Hiển thị ở Checkout)</label>
                                    <textarea name="short_description" id="short_description" rows="3" placeholder="Ví dụ: Khóa học 21 ngày rèn luyện thói quen tự học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('short_description') }}</textarea>
                                </div>

                                <div>
                                    <label for="benefits" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Quyền lợi khóa học (Dành cho trang Checkout, cách nhau bằng dấu phẩy)</label>
                                    <textarea name="benefits" id="benefits" rows="2" placeholder="Ví dụ: Tặng 2 ebook độc quyền, Zoom code 1:1, Hỗ trợ 24/7" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('benefits') }}</textarea>
                                </div>

                                <div class="flex items-center gap-2 pt-2">
                                    <input type="checkbox" name="is_affiliate_enabled" id="is_affiliate_enabled" value="1" {{ old('is_affiliate_enabled') ? 'checked' : '' }} class="rounded text-brand-500 border-gray-350 focus:ring-brand-500">
                                    <label for="is_affiliate_enabled" class="text-sm font-medium text-gray-700 dark:text-gray-300 select-none cursor-pointer">Đặt giới thiệu Affiliate cho khóa học này</label>
                                </div>
                            </div>
                        </div>

                        <!-- Basic settings options tabs -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ optionTab: 'general' }">
                            <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex gap-4">
                                <button type="button" @click="optionTab = 'general'" class="text-sm font-semibold pb-1 border-b-2" :class="optionTab === 'general' ? 'border-brand-500 text-brand-500' : 'border-transparent text-gray-500'">
                                    General
                                </button>
                                <button type="button" @click="optionTab = 'drip'" class="text-sm font-semibold pb-1 border-b-2" :class="optionTab === 'drip' ? 'border-brand-500 text-brand-500' : 'border-transparent text-gray-500'">
                                    Content Drip
                                </button>
                            </div>

                            <div x-show="optionTab === 'general'" class="space-y-4">
                                <div>
                                    <label for="difficulty_level" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Difficulty Level (Cấp độ học)</label>
                                    <select name="difficulty_level" id="difficulty_level" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                        <option value="beginner" {{ old('difficulty_level') == 'beginner' ? 'selected' : '' }}>Sơ cấp (Beginner)</option>
                                        <option value="intermediate" {{ old('difficulty_level', 'intermediate') == 'intermediate' ? 'selected' : '' }}>Trung cấp (Intermediate)</option>
                                        <option value="advanced" {{ old('difficulty_level') == 'advanced' ? 'selected' : '' }}>Cao cấp (Advanced)</option>
                                    </select>
                                </div>

                                <div class="flex items-center justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                                    <div>
                                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">Public Course</span>
                                        <span class="text-xs text-gray-505 dark:text-gray-400">Khóa học mở rộng tự do, học viên có thể xem nội dung mà không cần ghi danh</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_public" value="1" {{ old('is_public') ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between py-2">
                                    <div>
                                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">Q&A (Hỏi & Đáp)</span>
                                        <span class="text-xs text-gray-550 dark:text-gray-400">Cho phép trao đổi hỏi đáp trong khu vực học tập của học viên</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="allow_qa" value="1" {{ old('allow_qa', '1') ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                    </label>
                                </div>
                            </div>

                            <div x-show="optionTab === 'drip'" class="text-sm text-gray-500 dark:text-gray-400 py-4">
                                Tính năng khóa thời gian bài giảng (Content Drip) hiện chưa được bật cho phân loại khóa học này.
                            </div>
                        </div>

                        <!-- Pricing Tiers list -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center justify-between mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="space-y-0.5">
                                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Các gói tùy chọn & Mức giá (Nhiều Option)</h3>
                                    <p class="text-xs text-gray-500">Thêm các gói/mức giá khác nhau nếu khóa học của bạn có nhiều sự lựa chọn (VIP, Standard, Pro...)</p>
                                </div>
                                <button type="button" @click="addOption()" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition duration-150">
                                    + Thêm gói mới
                                </button>
                            </div>

                            <div class="space-y-4">
                                <div x-show="options.length === 0" class="text-center py-6 border border-dashed border-gray-250 dark:border-gray-800 rounded-xl">
                                    <p class="text-sm text-gray-500">Chưa có tùy chọn giá nào. Khóa học sẽ bán với mức giá mặc định ở cột bên phải.</p>
                                </div>

                                <template x-for="(option, index) in options" :key="index">
                                    <div class="p-4 border border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-white/[0.01] relative space-y-3">
                                        <button type="button" @click="removeOption(index)" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition duration-150" title="Xóa gói này">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>

                                        <input type="hidden" :name="'options[' + index + '][id]'" :value="option.id">

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 pr-8">
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Tên gói / Tùy chọn *</label>
                                                <input type="text" :name="'options[' + index + '][name]'" x-model="option.name" required class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Giá bán gốc (VND) *</label>
                                                <input type="number" :name="'options[' + index + '][price]'" x-model="option.price" required class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Giá khuyến mãi (VND)</label>
                                                <input type="number" :name="'options[' + index + '][sale_price]'" x-model="option.sale_price" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Đặc quyền & Mô tả (Mỗi đặc quyền cách nhau bằng dòng mới)</label>
                                            <textarea :name="'options[' + index + '][description]'" x-model="option.description" rows="2" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: CURRICULUM (Disabled State Placeholder) -->
                    <div x-show="activeTab === 'curriculum'" class="space-y-6" style="display: none;">
                        <div class="rounded-2xl border border-gray-200 bg-white p-12 dark:border-gray-800 dark:bg-white/[0.03] text-center flex flex-col items-center justify-center">
                            <div class="p-4 bg-brand-50 text-brand-500 rounded-full mb-4 dark:bg-brand-500/10">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-800 dark:text-white">Tính năng Curriculum hiện đang khóa</h3>
                            <p class="text-sm text-gray-500 mt-2 max-w-md">Vui lòng bấm **Lưu và Tiếp tục** để khởi tạo thông tin cơ bản cho khóa học trước. Sau khi lưu thành công, hệ thống sẽ mở khóa tab Curriculum để bạn cấu lý chương trình học tập bài giảng.</p>
                        </div>
                    </div>

                    <!-- TAB 3: ADDITIONAL -->
                    <div x-show="activeTab === 'additional'" class="space-y-6" style="display: none;">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình tích hợp & Tiếp thị nâng cao</h3>
                            
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="landing_page_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chọn Landing Page nội bộ liên kết</label>
                                        <select name="landing_page_id" id="landing_page_id" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-750 dark:text-white/90">
                                            <option value="">-- Không chọn (Mặc định dùng link ngoài) --</option>
                                            @foreach($landingPages as $lp)
                                                <option value="{{ $lp->id }}" {{ old('landing_page_id') == $lp->id ? 'selected' : '' }}>
                                                    {{ $lp->title }} ({{ $lp->slug }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="external_landing_page_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Hoặc Đường dẫn Landing Page ngoài</label>
                                        <input type="text" name="external_landing_page_url" id="external_landing_page_url" value="{{ old('external_landing_page_url') }}" placeholder="https://..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="zoom_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Đường dẫn lớp học Zoom trực tuyến</label>
                                        <input type="text" name="zoom_url" id="zoom_url" value="{{ old('zoom_url') }}" placeholder="https://zoom.us/j/..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                    <div>
                                        <label for="getresponse_sequence_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">ID chuỗi email GetResponse (Email Sequence ID)</label>
                                        <input type="text" name="getresponse_sequence_id" id="getresponse_sequence_id" value="{{ old('getresponse_sequence_id') }}" placeholder="Ví dụ: aB34" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>

                                <div>
                                    <label for="webhook_mapping_keywords" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Từ khóa đồng bộ Mapping Webhook (Cách nhau bằng dấu phẩy)</label>
                                    <input type="text" name="webhook_mapping_keywords" id="webhook_mapping_keywords" value="{{ old('webhook_mapping_keywords') }}" placeholder="Ví dụ: nhanqua, coachingnhanqua, coaching_21_ngay" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="affiliate_commission_type" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Kiểu chia hoa hồng giới thiệu (Affiliate)</label>
                                        <select name="affiliate_commission_type" id="affiliate_commission_type" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-750 dark:text-white/90">
                                            <option value="percent" {{ old('affiliate_commission_type') == 'percent' ? 'selected' : '' }}>Phần trăm hoa hồng (%)</option>
                                            <option value="fixed" {{ old('affiliate_commission_type') == 'fixed' ? 'selected' : '' }}>Số tiền cố định (VND)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="affiliate_commission_value" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Giá trị hoa hồng chi trả</label>
                                        <input type="number" name="affiliate_commission_value" id="affiliate_commission_value" value="{{ old('affiliate_commission_value', 0) }}" min="0" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Links & Support / Thank you settings -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Liên kết & Hỗ trợ hệ thống</h3>
                            
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="zalo_group_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Link nhóm Zalo học tập</label>
                                        <input type="url" name="zalo_group_url" id="zalo_group_url" value="{{ old('zalo_group_url') }}" placeholder="https://zalo.me/g/..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                    <div>
                                        <label for="support_phone" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Hotline hỗ trợ</label>
                                        <input type="text" name="support_phone" id="support_phone" value="{{ old('support_phone') }}" placeholder="09xxxxxxxx" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cài đặt Trang cảm ơn (Thank You Page)</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="thank_you_title" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề trang cảm ơn</label>
                                    <input type="text" name="thank_you_title" id="thank_you_title" value="{{ old('thank_you_title') }}" placeholder="Ví dụ: Đăng ký thành công!" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>

                                <div>
                                    <label for="thank_you_pending_message" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Thông báo chờ thanh toán (Hướng dẫn chuyển khoản)</label>
                                    <textarea name="thank_you_pending_message" id="thank_you_pending_message" rows="3" placeholder="Thông tin số tài khoản và cú pháp chuyển khoản..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('thank_you_pending_message') }}</textarea>
                                </div>

                                <div>
                                    <label for="thank_you_success_message" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Thông báo thanh toán thành công (Lời chúc mừng)</label>
                                    <textarea name="thank_you_success_message" id="thank_you_success_message" rows="3" placeholder="Chào mừng học viên đến với khóa học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('thank_you_success_message') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar Pane (1 Column) - Consolidated settings -->
                <div class="space-y-6">
                    
                    <!-- DISPLAY CONFIG -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">CẤU HÌNH HIỂN THỊ</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-800 dark:text-white">Hiện lên trên web</span>
                                    <span class="text-[10px] text-gray-500">Hiển thị khóa học công khai cạnh danh sách trang chủ</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="show_on_web" value="1" {{ old('show_on_web', '1') ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-800 dark:text-white">Schedule</span>
                                    <span class="text-[10px] text-gray-500">Đặt lịch mở tự động mở/đóng bán</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_scheduled" value="1" {{ old('is_scheduled') ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                </label>
                            </div>

                            <div>
                                <label for="status" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Trạng thái bán</label>
                                <select name="status" id="status" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Đang mở bán (Active)</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Đóng bán (Inactive)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- FEATURED IMAGE -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">FEATURED IMAGE</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="thumbnail_file" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-350">Chọn file ảnh đại diện</label>
                                <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/*" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer">
                            </div>
                            
                            <div class="relative flex py-2 items-center">
                                <div class="flex-grow border-t border-gray-200 dark:border-gray-800"></div>
                                <span class="flex-shrink mx-3 text-gray-400 text-[10px] uppercase font-bold">Hoặc</span>
                                <div class="flex-grow border-t border-gray-200 dark:border-gray-800"></div>
                            </div>
                            
                            <div>
                                <label for="thumbnail" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-350">Đường dẫn ảnh tĩnh (URL)</label>
                                <input type="text" name="thumbnail" id="thumbnail" value="{{ old('thumbnail') }}" placeholder="/images/logo/logo-icon.svg" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                    </div>

                    <!-- INTRO VIDEO -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">INTRO VIDEO</h3>
                        
                        <div>
                            <label for="intro_video_url" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-300">Add from URL (YouTube, Vimeo...)</label>
                            <input type="text" name="intro_video_url" id="intro_video_url" value="{{ old('intro_video_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>

                    <!-- PRICING MODEL -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ model: '{{ old('pricing_model', 'paid') }}' }">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">PRICING MODEL</h3>
                        
                        <div class="space-y-4">
                            <!-- Radio model selection -->
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-800 dark:text-white cursor-pointer select-none">
                                    <input type="radio" name="pricing_model" value="free" x-model="model" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                                    Free
                                </label>
                                <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-800 dark:text-white cursor-pointer select-none">
                                    <input type="radio" name="pricing_model" value="paid" x-model="model" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                                    Paid
                                </label>
                            </div>

                            <div x-show="model === 'paid'" class="space-y-3">
                                <div>
                                    <label for="price" class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Bán giá gốc (VND) *</label>
                                    <input type="number" name="price" id="price" value="{{ old('price', 0) }}" min="0" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                                <div>
                                    <label for="sale_price" class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Đơn giá ưu đãi (VND)</label>
                                    <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price') }}" min="0" placeholder="Trống nếu bán giá gốc" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Category / product_type card -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Phân loại & Sản phẩm</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="product_type" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Phân loại sản phẩm *</label>
                                <select name="product_type" id="product_type" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                    <option value="course" {{ old('product_type') == 'course' ? 'selected' : '' }}>Khóa học (Course)</option>
                                    <option value="book" {{ old('product_type') == 'book' ? 'selected' : '' }}>Sách / Tài liệu (Book)</option>
                                    <option value="coaching" {{ old('product_type') == 'coaching' ? 'selected' : '' }}>Coaching 1-1</option>
                                    <option value="event" {{ old('product_type') == 'event' ? 'selected' : '' }}>Vé sự kiện (Event)</option>
                                    <option value="community" {{ old('product_type') == 'community' ? 'selected' : '' }}>Cộng đồng (Community)</option>
                                    <option value="digital_product" {{ old('product_type') == 'digital_product' ? 'selected' : '' }}>Sản phẩm số</option>
                                </select>
                            </div>

                            <div>
                                <label for="category" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Chuyên khoa học tập (Category)</label>
                                <select name="category" id="category" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                    <option value="">-- Không chọn (Mặc định) --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ old('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

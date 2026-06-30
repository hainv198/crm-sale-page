@extends('layouts.app', ['title' => 'Tạo Đơn Hàng Mới'])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại danh sách đơn hàng
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
            Tạo đơn hàng thủ công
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

    <div class="p-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]" x-data="{
        courses: {{ $courses->toJson() }},
        selectedCourseId: '{{ old('course_id') }}',
        selectedOptionId: '{{ old('course_option_id') }}',
        amount: {{ old('amount', 0) }},
        discountAmount: {{ old('discount_amount', 0) }},
        finalAmount: {{ old('final_amount', 0) }},
        
        onCourseChange() {
            this.selectedOptionId = '';
            const course = this.courses.find(c => c.id == this.selectedCourseId);
            if (course) {
                this.amount = parseFloat(course.price);
                this.finalAmount = course.sale_price ? parseFloat(course.sale_price) : parseFloat(course.price);
                this.discountAmount = this.amount - this.finalAmount;
            } else {
                this.amount = 0;
                this.finalAmount = 0;
                this.discountAmount = 0;
            }
        },
        
        onOptionChange() {
            const course = this.courses.find(c => c.id == this.selectedCourseId);
            if (course) {
                const option = course.options.find(o => o.id == this.selectedOptionId);
                if (option) {
                    this.amount = parseFloat(option.price);
                    this.finalAmount = option.sale_price ? parseFloat(option.sale_price) : parseFloat(option.price);
                    this.discountAmount = this.amount - this.finalAmount;
                } else {
                    this.onCourseChange();
                }
            }
        },
        
        recalculateDiscount() {
            this.discountAmount = this.amount - this.finalAmount;
        }
    }" x-init="if(selectedCourseId) { onCourseChange(); if(selectedOptionId) { onOptionChange(); } }">
        <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Grid Layout for Customer and Course selection -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Block: Customer Information -->
                <div class="space-y-4">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2">
                        Thông tin khách hàng
                    </h3>

                    <!-- Quick search customer -->
                    <div class="relative pb-2" x-data="{
                        searchQuery: '',
                        searchResults: [],
                        showDropdown: false,
                        loading: false,
                        
                        searchCustomers() {
                            if (this.searchQuery.trim().length < 2) {
                                this.searchResults = [];
                                return;
                            }
                            this.loading = true;
                            fetch(`/admin/customers/search?q=${encodeURIComponent(this.searchQuery)}`)
                                .then(res => res.json())
                                .then(data => {
                                    this.searchResults = data;
                                    this.showDropdown = true;
                                    this.loading = false;
                                })
                                .catch(err => {
                                    console.error(err);
                                    this.loading = false;
                                });
                        },
                        
                        selectCustomer(cust) {
                            document.getElementById('customer_name').value = cust.name;
                            document.getElementById('customer_phone').value = cust.phone;
                            document.getElementById('customer_email').value = cust.email || '';
                            
                            // Trigger input events so any logic knows
                            document.getElementById('customer_name').dispatchEvent(new Event('input', { bubbles: true }));
                            document.getElementById('customer_phone').dispatchEvent(new Event('input', { bubbles: true }));
                            document.getElementById('customer_email').dispatchEvent(new Event('input', { bubbles: true }));
                            
                            this.searchQuery = '';
                            this.searchResults = [];
                            this.showDropdown = false;
                        }
                    }">
                        <label class="block mb-1.5 text-xs font-semibold text-brand-500 dark:text-brand-400">Tìm kiếm nhanh khách hàng cũ</label>
                        <div class="relative">
                            <input type="text" x-model="searchQuery" @input.debounce.300ms="searchCustomers()" @focus="if(searchResults.length > 0) showDropdown = true" @click.outside="showDropdown = false" placeholder="Nhập tên hoặc số điện thoại để tìm..."
                                class="w-full h-10 px-4 pr-10 text-xs bg-transparent border border-brand-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-brand-500">
                                <template x-if="loading">
                                    <svg class="animate-spin h-4 w-4 text-brand-500" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                </template>
                                <template x-if="!loading">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </template>
                            </div>
                        </div>
                        
                        <!-- Dropdown list -->
                        <div x-show="showDropdown && searchResults.length > 0" class="absolute left-0 right-0 mt-1 bg-white dark:bg-gray-900 border border-gray-150 dark:border-gray-800 rounded-lg shadow-lg z-50 max-h-60 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800" style="display: none;">
                            <template x-for="cust in searchResults" :key="cust.id">
                                <button type="button" @click="selectCustomer(cust)" class="w-full px-4 py-2.5 text-left text-xs hover:bg-gray-50 dark:hover:bg-gray-800 transition flex flex-col gap-0.5 border-0 bg-transparent cursor-pointer">
                                    <span class="font-bold text-gray-800 dark:text-white" x-text="cust.name"></span>
                                    <span class="text-gray-500 dark:text-gray-400 font-mono" x-text="cust.phone + (cust.email ? ' - ' + cust.email : '')"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                    
                    <div>
                        <label for="customer_name" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Họ và tên khách hàng *</label>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $prefilledCustomer?->name) }}" required placeholder="Ví dụ: Nguyễn Văn A"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                    </div>

                    <div>
                        <label for="customer_phone" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Số điện thoại *</label>
                        <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', $prefilledCustomer?->phone) }}" required placeholder="Ví dụ: 0987654321"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                        <span class="text-[10px] text-gray-400 mt-1 block">Nếu số điện thoại đã tồn tại, hệ thống sẽ tự động liên kết và cập nhật thông tin.</span>
                    </div>

                    <div>
                        <label for="customer_email" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Địa chỉ Email (Tùy chọn)</label>
                        <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', $prefilledCustomer?->email) }}" placeholder="Ví dụ: email@gmail.com"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                    </div>
                </div>

                <!-- Right Block: Course / Product Selection -->
                <div class="space-y-4">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2">
                        Sản phẩm đăng ký
                    </h3>

                    <div>
                        <label for="course_id" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Chọn Khóa học / Sản phẩm *</label>
                        <select name="course_id" id="course_id" required x-model="selectedCourseId" @change="onCourseChange()"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                            <option value="">-- Chọn khóa học --</option>
                            <template x-for="c in courses" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Options dropdown, show only if selected course has options -->
                    <div x-show="selectedCourseId && courses.find(c => c.id == selectedCourseId)?.options?.length > 0" style="display: none;">
                        <label for="course_option_id" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Gói tùy chọn / Option</label>
                        <select name="course_option_id" id="course_option_id" x-model="selectedOptionId" @change="onOptionChange()"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                            <option value="">-- Mặc định --</option>
                            <template x-for="o in (courses.find(c => c.id == selectedCourseId)?.options || [])" :key="o.id">
                                <option :value="o.id" x-text="o.name + ' (Giá gốc: ' + numberFormat(o.price) + 'đ)'"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Pricing Section -->
            <div class="space-y-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                <h3 class="text-base font-bold text-gray-800 dark:text-white">
                    Thông tin thanh toán & Giá trị đơn
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="amount" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Giá gốc đơn hàng *</label>
                        <input type="number" name="amount" id="amount" x-model.number="amount" @input="recalculateDiscount()" required min="0" step="any"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">
                    </div>

                    <div>
                        <label for="discount_amount" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Giảm giá</label>
                        <input type="number" name="discount_amount" id="discount_amount" x-model.number="discountAmount" readonly
                            class="w-full h-11 px-4 text-sm bg-gray-50 border border-gray-200 rounded-lg dark:border-gray-800 dark:text-gray-400 dark:bg-gray-900 focus:outline-none">
                    </div>

                    <div>
                        <label for="final_amount" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Thực thu từ khách *</label>
                        <input type="number" name="final_amount" id="final_amount" x-model.number="finalAmount" @input="recalculateDiscount()" required min="0" step="any"
                            class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-bold text-brand-500">
                    </div>
                </div>
            </div>

            <!-- Transaction info & note -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div>
                    <label for="status" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Trạng thái đơn hàng *</label>
                    <select name="status" id="status" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                        <option value="paid">Đã thanh toán (Paid)</option>
                        <option value="pending">Chờ thanh toán (Pending)</option>
                        <option value="success">Thành công (Success)</option>
                        <option value="cancelled">Đã hủy (Cancelled)</option>
                    </select>
                </div>

                <div>
                    <label for="payment_status" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Trạng thái thu tiền *</label>
                    <select name="payment_status" id="payment_status" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                        <option value="paid">Đã thu đủ (Paid)</option>
                        <option value="pending">Chưa thu tiền (Pending)</option>
                        <option value="partial">Thu một phần (Partial)</option>
                    </select>
                </div>

                <div>
                    <label for="payment_method" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Phương thức thanh toán *</label>
                    <select name="payment_method" id="payment_method" required
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white bg-white dark:bg-gray-955">
                        <option value="direct_sale">Tiền mặt / Trực tiếp</option>
                        <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                        <option value="free">Miễn phí (0đ)</option>
                        <option value="other">Khác</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="payment_content" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Nội dung chuyển khoản (Nếu có)</label>
                    <input type="text" name="payment_content" id="payment_content" placeholder="Ví dụ: TUDPHCN..."
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono">
                </div>

                <div>
                    <label for="transaction_id" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Mã giao dịch / Transaction Code (Nếu có)</label>
                    <input type="text" name="transaction_id" id="transaction_id" placeholder="Ví dụ: FT2616..."
                        class="w-full h-11 px-4 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white font-mono">
                </div>
            </div>

            <div>
                <label for="note" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Ghi chú nội bộ</label>
                <textarea name="note" id="note" rows="3" placeholder="Nhập lý do tạo đơn, thông tin thêm của học viên..."
                    class="w-full px-4 py-3 text-sm bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white">{{ old('note') }}</textarea>
            </div>

            <!-- Form Buttons -->
            <div class="flex justify-end gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-150 hover:bg-gray-200 rounded-lg transition dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Hủy bỏ
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-md shadow-brand-500/10 cursor-pointer">
                    Tạo đơn hàng
                </button>
            </div>
        </form>
    </div>

    <script>
        function numberFormat(val) {
            return new Intl.NumberFormat('vi-VN').format(val);
        }
    </script>
@endsection

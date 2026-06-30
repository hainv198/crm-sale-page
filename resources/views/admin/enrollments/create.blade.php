@extends('layouts.app', ['title' => 'Cấp tài khoản / Quyền học mới'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Cấp quyền học tập mới" />
        <div>
            <a href="{{ route('admin.enrollments.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200 shadow-sm">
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

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <div class="max-w-3xl" x-data="{
        importMode: '{{ old('import_mode', 'single') }}',
        duration: '{{ old('duration', 'unlimited') }}',
        durationOption: '{{ old('duration_option', 'default') }}',
        
        searchQuery: '',
        searchResults: [],
        selectedStudents: [],
        newCustomers: [],
        
        showDropdown: false,
        loading: false,
        showAddInline: false,
        
        newCustomerName: '',
        newCustomerPhone: '',
        newCustomerEmail: '',
        pastedData: '{{ old('pasted_data', '') }}',

        async searchCustomer() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                this.showDropdown = false;
                return;
            }
            
            this.loading = true;
            try {
                const response = await fetch(`/admin/enrollments/search-customer?q=${encodeURIComponent(this.searchQuery)}`);
                if (response.ok) {
                    this.searchResults = await response.json();
                    this.showDropdown = this.searchResults.length > 0;
                } else {
                    this.searchResults = [];
                    this.showDropdown = false;
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
        selectCustomer(customer) {
            if (!this.selectedStudents.some(s => s.id === customer.id)) {
                this.selectedStudents.push({
                    id: customer.id,
                    name: customer.name,
                    phone: customer.phone,
                    email: customer.email || ''
                });
            }
            this.searchQuery = '';
            this.searchResults = [];
            this.showDropdown = false;
        },
        removeStudent(index) {
            this.selectedStudents.splice(index, 1);
        },
        removeNewCustomer(index) {
            this.newCustomers.splice(index, 1);
        },
        addNewCustomerInline() {
            if (!this.newCustomerName.trim() || !this.newCustomerPhone.trim()) {
                alert('Vui lòng điền Họ tên và Số điện thoại.');
                return;
            }
            this.newCustomers.push({
                name: this.newCustomerName.trim(),
                phone: this.newCustomerPhone.trim(),
                email: this.newCustomerEmail.trim()
            });
            this.newCustomerName = '';
            this.newCustomerPhone = '';
            this.newCustomerEmail = '';
            this.showAddInline = false;
        },
        handleExcelUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheetName = workbook.SheetNames[0];
                    const worksheet = workbook.Sheets[firstSheetName];
                    const rows = XLSX.utils.sheet_to_json(worksheet, { header: 1 });
                    
                    let textResult = '';
                    rows.forEach((row, index) => {
                        if (index === 0) {
                            const firstVal = String(row[0] || '').toLowerCase().trim();
                            if (['name', 'họ tên', 'hoten', 'ho ten', 'fullname', 'tên'].includes(firstVal)) {
                                return;
                            }
                        }
                        
                        const name = row[0] !== undefined ? String(row[0]).trim() : '';
                        const phone = row[1] !== undefined ? String(row[1]).trim() : '';
                        const email = row[2] !== undefined ? String(row[2]).trim() : '';
                        
                        if (name || phone || email) {
                            textResult += `${name}\t${phone}\t${email}\n`;
                        }
                    });
                    
                    this.pastedData = textResult.trim();
                } catch (err) {
                    alert('Lỗi phân tích tệp Excel: ' + err.message);
                }
            };
            reader.readAsArrayBuffer(file);
        }
    }">
        <form action="{{ route('admin.enrollments.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <input type="hidden" name="import_mode" :value="importMode">

            <!-- Tab Headers -->
            <div class="border-b border-gray-200 dark:border-gray-800">
                <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                    <button type="button" @click="importMode = 'single'" :class="importMode === 'single' ? 'border-brand-500 text-brand-600 dark:text-brand-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition duration-150 cursor-pointer bg-transparent border-0">
                        Cấp từng học viên
                    </button>
                    <button type="button" @click="importMode = 'bulk'" :class="importMode === 'bulk' ? 'border-brand-500 text-brand-600 dark:text-brand-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition duration-150 cursor-pointer bg-transparent border-0">
                        Cấp hàng loạt (Excel/Paste)
                    </button>
                </nav>
            </div>

            <!-- Single Student Form -->
            <div x-show="importMode === 'single'" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Thông tin học viên</h3>
                
                <div class="space-y-4">
                    <!-- Dynamic Hidden Inputs for Submission -->
                    <template x-for="student in selectedStudents" :key="student.id">
                        <input type="hidden" name="customer_ids[]" :value="student.id">
                    </template>
                    <input type="hidden" name="new_customers" :value="JSON.stringify(newCustomers)">

                    <!-- Phone / Name / Email Lookup input -->
                    <div class="relative">
                        <label for="search_query" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tìm kiếm Học viên *
                        </label>
                        <div class="relative">
                            <input type="text" id="search_query" x-model="searchQuery" @input.debounce.300ms="searchCustomer()" placeholder="Nhập tên, số điện thoại hoặc email để tìm và thêm..." class="w-full pl-4 pr-10 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" autocomplete="off">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                <svg x-show="loading" class="animate-spin h-5 w-5 text-brand-500" fill="none" viewBox="0 0 24 24" style="display: none;">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg x-show="!loading" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Dropdown Search Results -->
                        <div x-show="showDropdown" @click.outside="showDropdown = false" class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-150 dark:border-gray-800 rounded-lg shadow-lg max-h-60 overflow-y-auto" style="display: none;">
                            <ul class="py-1 divide-y divide-gray-100 dark:divide-gray-850">
                                <template x-for="customer in searchResults" :key="customer.id">
                                    <li>
                                        <button type="button" @click="selectCustomer(customer)" class="w-full text-left px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-855 transition bg-transparent border-0 cursor-pointer flex flex-col gap-0.5">
                                            <span class="block font-semibold text-gray-800 dark:text-white text-sm" x-text="customer.name"></span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1.5 flex-wrap">
                                                <span class="flex items-center gap-1 font-mono">
                                                    📞 <span x-text="customer.phone"></span>
                                                </span>
                                                <span class="text-gray-300">|</span>
                                                <span class="flex items-center gap-1">
                                                    ✉️ <span x-text="customer.email || 'Không có email'"></span>
                                                </span>
                                            </span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>

                    <!-- Inline add new customer -->
                    <div class="mt-3">
                        <button type="button" @click="showAddInline = !showAddInline" class="inline-flex items-center gap-1 text-xs text-brand-600 hover:text-brand-700 font-semibold bg-transparent border-0 cursor-pointer">
                            ➕ Thêm học viên mới chưa có trên hệ thống
                        </button>
                        
                        <div x-show="showAddInline" x-transition class="mt-3 p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 space-y-3 shadow-sm" style="display: none;">
                            <h4 class="text-xs font-bold text-gray-700 dark:text-gray-300">Tạo học viên mới</h4>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div>
                                    <label class="block mb-1 text-2xs text-gray-400 font-semibold uppercase">Họ và tên *</label>
                                    <input type="text" x-model="newCustomerName" placeholder="Ví dụ: Nguyễn Văn A" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block mb-1 text-2xs text-gray-400 font-semibold uppercase">Số điện thoại *</label>
                                    <input type="text" x-model="newCustomerPhone" placeholder="Ví dụ: 0987654321" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="block mb-1 text-2xs text-gray-400 font-semibold uppercase">Email (nếu có)</label>
                                    <input type="email" x-model="newCustomerEmail" placeholder="Ví dụ: nva@gmail.com" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 text-xs">
                                <button type="button" @click="showAddInline = false" class="px-3 py-1.5 text-gray-700 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition duration-150">Hủy</button>
                                <button type="button" @click="addNewCustomerInline()" class="px-3 py-1.5 text-white bg-brand-500 hover:bg-brand-600 rounded-lg font-semibold transition duration-150">Thêm học viên</button>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Students Badge List -->
                    <div x-show="selectedStudents.length > 0 || newCustomers.length > 0" class="mt-4 p-4 rounded-xl border border-gray-150 bg-gray-50/50 dark:border-gray-800 dark:bg-white/[0.01]" style="display: none;">
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
                            ĐANG CHỌN (<span x-text="selectedStudents.length + newCustomers.length"></span> HỌC VIÊN):
                        </span>
                        <div class="flex flex-wrap gap-2">
                            <!-- Existing Customers -->
                            <template x-for="(student, index) in selectedStudents" :key="student.id">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20">
                                    <span x-text="student.name"></span>
                                    <button type="button" @click="removeStudent(index)" class="hover:text-emerald-950 font-bold bg-transparent border-0 cursor-pointer p-0 select-none text-xs">✕</button>
                                </span>
                            </template>
                            <!-- New Customers -->
                            <template x-for="(student, index) in newCustomers" :key="index">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20">
                                    <span x-text="`${student.name} (Mới)`"></span>
                                    <button type="button" @click="removeNewCustomer(index)" class="hover:text-blue-950 font-bold bg-transparent border-0 cursor-pointer p-0 select-none text-xs">✕</button>
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk Student Import Card -->
            <div x-show="importMode === 'bulk'" style="display: none;" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Nhập danh sách học viên hàng loạt</h3>
                
                <div class="space-y-4">
                    <!-- File Upload Option -->
                    <div>
                        <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tải lên tệp Excel (.xlsx, .xls, .csv)
                        </label>
                        <input type="file" accept=".xlsx, .xls, .csv" @change="handleExcelUpload($event)" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-brand-500/10 dark:file:text-brand-400 cursor-pointer border border-gray-200 rounded-lg p-1.5 dark:border-gray-800">
                        <p class="text-xs text-gray-400 mt-1">Hệ thống sẽ tự động đọc dữ liệu từ tệp Excel và điền vào ô văn bản phía dưới.</p>
                    </div>

                    <div>
                        <label for="pasted_data" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Dán dữ liệu từ Excel / Văn bản *
                        </label>
                        <textarea name="pasted_data" id="pasted_data" x-model="pastedData" rows="8" :required="importMode === 'bulk'" placeholder="Nguyễn Văn A&#9;0987654321&#9;nva@gmail.com&#10;Trần Thị B&#9;0977654321&#9;ttb@gmail.com" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 font-mono"></textarea>
                    </div>
                    
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-150 dark:border-gray-850">
                        <h4 class="text-xs font-bold text-gray-800 dark:text-white mb-2">Hướng dẫn nhập liệu:</h4>
                        <ul class="text-xs text-gray-550 dark:text-gray-400 list-disc pl-4 space-y-1">
                            <li>Mỗi học viên nằm trên một dòng riêng biệt.</li>
                            <li>Các trường thông tin phân cách bằng dấu <strong>Tab (khi copy trực tiếp từ Excel)</strong>, <strong>dấu phẩy (,)</strong> hoặc <strong>dấu đứng (|)</strong>.</li>
                            <li>Thứ tự các cột: <strong>Họ tên [Phân cách] Số điện thoại [Phân cách] Email</strong> (Email không bắt buộc).</li>
                            <li>Hệ thống sẽ tự động tìm khách hàng hiện tại bằng SĐT để cập nhật hoặc tạo mới học viên nếu chưa có tài khoản.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Enrollment Settings -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình quyền học tập</h3>
                
                <div class="space-y-4">
                    <!-- Select Course -->
                    <div>
                        <label for="course_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chọn Khóa học áp dụng *</label>
                        <select name="course_id" id="course_id" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 bg-white dark:bg-gray-950" required>
                            <option value="">-- Chọn khóa học --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ $course->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date range configuration -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-750 dark:text-gray-300">
                            Hạn truy cập học tập
                        </label>
                        <input type="hidden" name="duration_option" :value="durationOption">
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" @click="durationOption = 'default'; duration = 'unlimited';" :class="durationOption === 'default' ? 'border-brand-500 ring-2 ring-brand-500/10 bg-brand-50/10 text-brand-600 dark:border-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-semibold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-300'" class="flex flex-col items-center justify-center p-3 text-center border rounded-xl transition duration-150 cursor-pointer bg-transparent border-0 outline-none">
                                <span class="block text-sm font-semibold">Mặc định</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">Theo khóa</span>
                            </button>
                            <button type="button" @click="durationOption = 'unlimited'; duration = 'unlimited';" :class="durationOption === 'unlimited' ? 'border-brand-500 ring-2 ring-brand-500/10 bg-brand-50/10 text-brand-600 dark:border-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-semibold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-300'" class="flex flex-col items-center justify-center p-3 text-center border rounded-xl transition duration-150 cursor-pointer bg-transparent border-0 outline-none">
                                <span class="block text-sm font-semibold">Trọn đời</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">Vô thời hạn</span>
                            </button>
                            <button type="button" @click="durationOption = 'custom_dates'; duration = '3_months';" :class="durationOption === 'custom_dates' ? 'border-brand-500 ring-2 ring-brand-500/10 bg-brand-50/10 text-brand-600 dark:border-brand-500 dark:bg-brand-500/10 dark:text-brand-400 font-semibold' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-300'" class="flex flex-col items-center justify-center p-3 text-center border rounded-xl transition duration-150 cursor-pointer bg-transparent border-0 outline-none">
                                <span class="block text-sm font-semibold">Tùy chọn</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">Đặt ngày</span>
                            </button>
                        </div>
                    </div>

                    <!-- Custom offsets segment -->
                    <div x-show="durationOption === 'custom_dates'" x-transition class="mt-4 space-y-4 p-4 rounded-xl border border-gray-150 bg-gray-50/30 dark:border-gray-800 dark:bg-white/[0.01]" style="display: none;">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="access_starts_at" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Ngày bắt đầu quyền học
                                </label>
                                <input type="datetime-local" name="access_starts_at" id="access_starts_at" value="{{ old('access_starts_at', now()->format('Y-m-d\TH:i')) }}" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="duration" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Thời hạn cụ thể *
                                </label>
                                <select name="duration" id="duration" x-model="duration" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 bg-white dark:bg-gray-950" required>
                                    <option value="1_month">1 tháng (30 ngày)</option>
                                    <option value="3_months">3 tháng (90 ngày)</option>
                                    <option value="6_months">6 tháng (180 ngày)</option>
                                    <option value="12_months">12 tháng (360 ngày)</option>
                                    <option value="custom">Tùy chọn ngày cụ thể</option>
                                </select>
                            </div>
                        </div>

                        <!-- Custom End Date picker (Only visible when duration is custom) -->
                        <div x-show="duration === 'custom'" x-transition class="transition-all duration-300">
                            <label for="access_ends_at" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Ngày kết thúc quyền học
                            </label>
                            <input type="datetime-local" name="access_ends_at" id="access_ends_at" value="{{ old('access_ends_at') }}" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" :required="duration === 'custom'">
                            <p class="text-xs text-gray-500 mt-1 font-sans">Vui lòng chọn ngày giờ kết thúc cụ thể cho quyền học tập.</p>
                        </div>
                    </div>

                    <!-- Status option -->
                    <div>
                        <label for="status" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái quyền học *</label>
                        <select name="status" id="status" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 bg-white dark:bg-gray-950" required>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Hoạt động (Active)</option>
                            <option value="revoked" {{ old('status') == 'revoked' ? 'selected' : '' }}>Thu hồi (Revoked)</option>
                        </select>
                    </div>

                    <!-- Welcome Email Checkbox -->
                    <div class="flex items-center gap-2 mt-4 pt-2">
                        <input type="checkbox" name="send_welcome_email" id="send_welcome_email" value="1" class="h-4 w-4 text-brand-600 border-gray-300 rounded focus:ring-brand-500" checked>
                        <label for="send_welcome_email" class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer select-none">
                            Gửi email chào mừng kèm link đăng nhập một chạm
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 justify-end">
                <a href="{{ route('admin.enrollments.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-750 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition duration-150">
                    Hủy bỏ
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                    Cấp quyền học tập
                </button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app', ['title' => 'Nhập Khách hàng từ Excel/CSV'])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-brand-500 transition duration-150 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại danh sách
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">
            Nhập danh sách khách hàng cũ
        </h1>
    </div>

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-500 dark:border-red-500/20">
            <p class="font-bold">Đã xảy ra lỗi. Vui lòng kiểm tra lại:</p>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="p-6 bg-white border border-gray-200 rounded-xl dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ importType: 'csv' }">
        <form action="{{ route('admin.customers.import.handle') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="import_type" :value="importType">
            
            <!-- Type Selector Tabs -->
            <div class="flex border-b border-gray-200 dark:border-gray-800 mb-6">
                <button type="button" @click="importType = 'csv'" 
                    :class="importType === 'csv' ? 'border-brand-500 text-brand-500 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" 
                    class="py-2.5 px-4 font-semibold text-sm border-b-2 -mb-px transition-colors duration-200">
                    Tải lên file CSV / TXT
                </button>
                <button type="button" @click="importType = 'paste'" 
                    :class="importType === 'paste' ? 'border-brand-500 text-brand-500 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" 
                    class="py-2.5 px-4 font-semibold text-sm border-b-2 -mb-px transition-colors duration-200">
                    Dán trực tiếp từ bảng Excel (Copy-Paste)
                </button>
            </div>

            <!-- Tab Content 1: CSV Upload -->
            <div x-show="importType === 'csv'" class="space-y-6">
                <div>
                    <label for="csv_file" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Chọn file dữ liệu (.csv, .txt) *</label>
                    <input type="file" name="csv_file" id="csv_file" accept=".csv,.txt"
                        class="w-full text-sm text-gray-500 border border-gray-200 rounded-lg cursor-pointer bg-transparent focus:outline-none dark:border-gray-800 dark:bg-gray-900 file:mr-4 file:py-2.5 file:px-4 file:rounded-l-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 dark:file:bg-gray-800 dark:file:text-gray-300 dark:hover:file:bg-gray-750 transition duration-150">
                </div>
                
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-white/[0.02] border border-gray-200 dark:border-gray-850 space-y-2">
                    <h4 class="text-xs font-bold text-gray-750 dark:text-gray-200 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Hướng dẫn định dạng file CSV:
                    </h4>
                    <ul class="list-decimal pl-5 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                        <li>File phải được lưu với mã hóa UTF-8 để hiển thị chính xác tiếng Việt có dấu.</li>
                        <li>Thứ tự các cột bắt buộc: <strong>1. Họ tên</strong>, <strong>2. Số điện thoại</strong>, <strong>3. Email</strong>, <strong>4. Nguồn (tùy chọn)</strong>, <strong>5. Ghi chú (tùy chọn)</strong>.</li>
                        <li>Nếu dòng đầu tiên là dòng tiêu đề (ví dụ: chứa chữ "Họ tên", "Số điện thoại"...), hệ thống sẽ tự động nhận diện và bỏ qua.</li>
                        <li>Phân tách các cột bằng dấu phẩy (<code>,</code>) hoặc dấu chấm phẩy (<code>;</code>).</li>
                    </ul>
                </div>
            </div>

            <!-- Tab Content 2: Copy-Paste -->
            <div x-show="importType === 'paste'" class="space-y-6" style="display: none;">
                <div>
                    <label for="pasted_data" class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Dán dữ liệu hàng từ Excel/Spreadsheet *</label>
                    <textarea name="pasted_data" id="pasted_data" rows="10" 
                        placeholder="Nguyễn Văn A&#9;0912345678&#9;email@domain.com&#9;excel_import&#9;Khách hàng K01
Trần Thị B&#9;0987654321&#9;thib@domain.com&#9;landing_page&#9;Cần tư vấn qua zalo"
                        class="w-full px-4 py-3 text-sm font-mono bg-transparent border border-gray-200 rounded-lg focus:outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white"></textarea>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 dark:bg-white/[0.02] border border-gray-200 dark:border-gray-850 space-y-2">
                    <h4 class="text-xs font-bold text-gray-750 dark:text-gray-200 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Hướng dẫn Copy-Paste từ Excel:
                    </h4>
                    <ul class="list-decimal pl-5 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                        <li>Mở tệp Excel hoặc Google Sheets chứa danh sách khách hàng của bạn.</li>
                        <li>Chọn và sao chép (Ctrl+C) các cột theo đúng thứ tự: <strong>1. Họ tên</strong>, <strong>2. Số điện thoại</strong>, <strong>3. Email</strong>, <strong>4. Nguồn (tùy chọn)</strong>, <strong>5. Ghi chú (tùy chọn)</strong>.</li>
                        <li>Nhấp vào ô nhập liệu ở trên và dán (Ctrl+V) vào. Hệ thống sẽ tự động nhận diện và phân tách cột.</li>
                        <li>Nếu dòng đầu tiên chứa tiêu đề cột (ví dụ: "Họ tên", "Số điện thoại"...), hệ thống cũng sẽ tự động bỏ qua.</li>
                    </ul>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-3 mt-6 border-t border-gray-100 dark:border-gray-800 pt-6">
                <a href="{{ route('admin.customers.index') }}" 
                    class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-150 hover:bg-gray-200 rounded-lg transition dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Hủy bỏ
                </a>
                <button type="submit" 
                    class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-md shadow-brand-500/10">
                    Bắt đầu nhập
                </button>
            </div>
        </form>
    </div>
@endsection

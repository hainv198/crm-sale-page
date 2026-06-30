<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác Thực Chứng Chỉ Học Tập</title>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });
        });
    </script>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                if (document.body) {
                    document.body.classList.add('dark', 'bg-gray-900');
                }
            } else {
                document.documentElement.classList.remove('dark');
                if (document.body) {
                    document.body.classList.remove('dark', 'bg-gray-900');
                }
            }
        })();
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body x-data class="bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg">
        
        <!-- Theme Toggle -->
        <div class="flex justify-end mb-4">
            <button @click="$store.theme.toggle()" class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 rounded-lg focus:outline-none hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                <svg x-show="$store.theme.theme === 'dark'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                </svg>
                <svg x-show="$store.theme.theme === 'light'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-200 dark:border-slate-700 p-8 space-y-6 transition">
            
            @if($certificate)
                <!-- SUCCESS VERIFIED STATE -->
                <div class="text-center space-y-4">
                    <div class="inline-flex w-16 h-16 bg-emerald-100 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-full items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    
                    <div class="space-y-1">
                        <h1 class="text-2xl font-extrabold text-slate-950 dark:text-white tracking-tight">Chứng Chỉ Hợp Lệ</h1>
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase tracking-widest font-semibold">Verified Certificate</p>
                    </div>
                </div>

                <div class="border-t border-b border-slate-100 dark:border-slate-700 py-5 space-y-3.5 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 dark:text-slate-500 font-medium">Học viên nhận:</span>
                        <strong class="text-slate-900 dark:text-white font-bold">{{ $certificate->customer->name }}</strong>
                    </div>
                    <div class="flex justify-between items-start gap-4">
                        <span class="text-slate-400 dark:text-slate-500 font-medium flex-shrink-0">Khóa đào tạo:</span>
                        <strong class="text-slate-900 dark:text-white font-bold text-right leading-tight">{{ $certificate->course->name }}</strong>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 dark:text-slate-500 font-medium">Mã chứng chỉ:</span>
                        <code class="px-2 py-0.5 bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 rounded font-semibold font-mono text-xs select-all">{{ $certificate->id }}</code>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 dark:text-slate-500 font-medium">Ngày cấp:</span>
                        <span class="text-slate-700 dark:text-slate-300 font-semibold">{{ $certificate->issued_at ? $certificate->issued_at->format('d/m/Y') : now()->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 dark:text-slate-500 font-medium">Đơn vị cấp:</span>
                        <span class="text-slate-700 dark:text-slate-300 font-semibold">CRM - CRM Hainv</span>
                    </div>
                </div>

                <div class="text-center pt-2">
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold mb-4 leading-normal">
                        ✓ Thông tin này được truy vấn trực tiếp từ cơ sở dữ liệu chính thức của hệ thống CRM.
                    </p>
                    
                    @if(session('customer_id') === $certificate->customer_id)
                        <a href="{{ route('student.courses.certificate', $certificate->course_id) }}" 
                            class="inline-flex py-3 px-6 bg-indigo-650 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm shadow-md transition duration-200">
                            Xem & In Bản Full PDF
                        </a>
                    @endif
                </div>

            @else
                <!-- FAIL VERIFIED STATE -->
                <div class="text-center space-y-4">
                    <div class="inline-flex w-16 h-16 bg-rose-100 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-full items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    
                    <div class="space-y-1">
                        <h1 class="text-2xl font-extrabold text-slate-950 dark:text-white tracking-tight">Không Thể Xác Thực</h1>
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase tracking-widest font-semibold">Invalid Certificate ID</p>
                    </div>
                </div>

                <div class="p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/30 rounded-2xl text-center text-sm text-rose-700 dark:text-rose-400 leading-relaxed">
                    Mã chứng chỉ này không tồn tại trong hệ thống học tập của chúng tôi hoặc đã bị thu hồi. Vui lòng kiểm tra lại tính chính xác của mã chứng chỉ.
                </div>

                <div class="pt-2">
                    <form onsubmit="this.action = '/certificate/verify/' + document.getElementById('search_id').value" class="space-y-3">
                        <div>
                            <label for="search_id" class="block text-xs font-semibold text-slate-500 mb-1">Nhập mã chứng chỉ khác để kiểm tra:</label>
                            <input type="text" id="search_id" required placeholder="RST-CERT-XXXXXXXXXX" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-center font-bold tracking-wider placeholder:tracking-normal placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <button type="submit" class="w-full py-3 bg-slate-900 dark:bg-slate-700 hover:bg-indigo-600 dark:hover:bg-indigo-650 text-white rounded-xl font-bold transition">
                            Kiểm tra mã mới
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>

</body>
</html>

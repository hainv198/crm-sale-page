<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chứng Nhận Hoàn Thành | {{ $certificate->course->name }}</title>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@550;700;800&family=Great+Vibes&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .cert-font-title {
            font-family: 'Cinzel', serif;
        }
        .cert-font-cursive {
            font-family: 'Great Vibes', cursive;
        }
        .cert-font-sans {
            font-family: 'Montserrat', sans-serif;
        }

        /* Print styles */
        @media print {
            body {
                background: none;
                color: #000;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: auto !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-900 min-h-screen flex flex-col items-center justify-center p-4 sm:p-8 cert-font-sans">

    <!-- Actions toolbar -->
    <div class="w-full max-w-5xl no-print flex justify-between items-center mb-6">
        <a href="{{ route('student.courses.classroom', $certificate->course_id) }}" class="inline-flex items-center text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-indigo-600 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Quay lại lớp học
        </a>

        <button onclick="window.print()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 dark:shadow-none hover:-translate-y-0.5 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>In / Lưu PDF Chứng Chỉ</span>
        </button>
    </div>

    <!-- Certificate Container -->
    <div class="print-container w-full max-w-5xl bg-[#FCFAF5] border-[16px] border-double border-[#C5A85A] rounded-sm p-8 sm:p-16 shadow-2xl relative overflow-hidden flex flex-col items-center justify-between text-center min-h-[600px] text-slate-900 transition-colors">
        
        <!-- Corner decorations -->
        <div class="absolute top-4 left-4 w-16 h-16 border-t-4 border-l-4 border-[#C5A85A]"></div>
        <div class="absolute top-4 right-4 w-16 h-16 border-t-4 border-r-4 border-[#C5A85A]"></div>
        <div class="absolute bottom-4 left-4 w-16 h-16 border-b-4 border-l-4 border-[#C5A85A]"></div>
        <div class="absolute bottom-4 right-4 w-16 h-16 border-b-4 border-r-4 border-[#C5A85A]"></div>

        <!-- Header -->
        <div class="space-y-4">
            <div class="w-20 h-20 mx-auto text-[#C5A85A]">
                <!-- Certificate Badge SVG -->
                <svg fill="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/>
                </svg>
            </div>
            
            <h1 class="cert-font-title text-3xl sm:text-4xl font-extrabold tracking-widest text-[#8F7534]">CHỨNG NHẬN TỐT NGHIỆP</h1>
            <p class="cert-font-sans text-xs tracking-[0.25em] font-semibold text-slate-500 uppercase">Hệ Thống Đào Tạo Trực Tuyến CRM</p>
        </div>

        <!-- Content Body -->
        <div class="my-8 space-y-5">
            <p class="cert-font-sans text-sm font-medium italic text-slate-500">Chứng nhận này được trân trọng trao cho</p>
            <h2 class="cert-font-cursive text-5xl sm:text-6xl text-[#1A2E40] my-4 font-bold">{{ $certificate->customer->name }}</h2>
            <p class="cert-font-sans text-sm font-medium leading-relaxed max-w-2xl mx-auto text-slate-600">
                Đã hoàn thành xuất sắc toàn bộ khóa học trực tuyến chuyên sâu:<br>
                <strong class="text-[#1A2E40] text-lg font-bold block mt-2 uppercase tracking-wide">{{ $certificate->course->name }}</strong>
            </p>
            <p class="cert-font-sans text-xs text-slate-400 mt-2">Vượt qua tất cả các bài kiểm tra thực hành và yêu cầu từ huấn luyện viên lớp học.</p>
        </div>

        <!-- Footer / Signature & Verification -->
        <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-8 items-end mt-6 border-t border-slate-200/60 pt-8">
            
            <!-- Left: Verification QR / Code -->
            <div class="text-left space-y-1.5 text-xs text-slate-400">
                <p>Mã xác minh: <strong class="text-slate-600 font-bold select-all">{{ $certificate->id }}</strong></p>
                <p>Ngày cấp: <span>{{ $certificate->issued_at ? $certificate->issued_at->format('d/m/Y') : now()->format('d/m/Y') }}</span></p>
                <div class="mt-2 text-[10px] italic no-print">
                    Quét hoặc truy cập link sau để xác minh:<br>
                    <a href="{{ route('certificate.verify', $certificate->id) }}" class="text-indigo-600 underline font-medium" target="_blank">
                        {{ route('certificate.verify', $certificate->id) }}
                    </a>
                </div>
            </div>

            <!-- Right: Signature -->
            <div class="text-right space-y-1">
                <div class="cert-font-cursive text-3xl text-indigo-800 italic pr-6 h-10 select-none">Thien Ung Dao</div>
                <div class="w-36 h-0.5 bg-slate-300 ml-auto mr-0"></div>
                <p class="cert-font-sans text-xs font-bold text-slate-700 tracking-wider uppercase pl-6">Hội Đồng Đào Tạo</p>
                <p class="cert-font-sans text-[10px] text-slate-400 pl-6">CRM Classroom Portal</p>
            </div>

        </div>

    </div>
</body>
</html>

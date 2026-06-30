<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseLesson;
use App\Models\CourseOption;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\Enrollment;
use App\Models\HomeworkSubmission;
use App\Models\LessonProgress;
use App\Models\CheckoutSession;
use App\Models\PaymentTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class NewProductsSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();

        // Truncate tables
        PaymentTransaction::truncate();
        CheckoutSession::truncate();
        LessonProgress::truncate();
        HomeworkSubmission::truncate();
        Enrollment::truncate();
        Order::truncate();
        LandingPage::truncate();
        CourseOption::truncate();
        CourseLesson::truncate();
        CourseModule::truncate();
        Course::truncate();

        Schema::enableForeignKeyConstraints();

        // 1. Create Course 1: Thiết Kế Web & Landing Page Đỉnh Cao
        $c1 = Course::create([
            'name' => 'Thiết Kế Web & Landing Page Đỉnh Cao',
            'code' => 'WEB-DES',
            'slug' => 'thiet-ke-web-landing-page',
            'product_type' => 'course',
            'description' => 'Học cách thiết kế giao diện Web, Landing Page bán hàng chuyên nghiệp có tỷ lệ chuyển đổi cao mà không cần biết viết code.',
            'price' => 499000,
            'sale_price' => 299000,
            'status' => 'active',
            'difficulty_level' => 'beginner',
            'zalo_group_url' => 'https://zalo.me/g/weblandingpage',
            'support_phone' => '0398590088',
            'thank_you_title' => 'Chúc mừng anh/chị đã đăng ký Khóa học Thiết Kế Web & Landing Page!',
            'thank_you_success_message' => 'Cảm ơn anh/chị! Hãy tham gia ngay nhóm Zalo hỗ trợ học tập để nhận lịch học Zoom thực chiến.',
        ]);

        // Gói 1 (Index 0)
        CourseOption::create([
            'course_id' => $c1->id,
            'name' => 'Gói Trải Nghiệm',
            'price' => 0,
            'sale_price' => 0,
            'description' => "Xem trước 2 video bài giảng\nTài liệu hướng dẫn cài đặt công cụ\nKhông hỗ trợ 1:1 qua nhóm Zalo",
            'status' => 'active',
        ]);

        // Gói 2 (Index 1)
        CourseOption::create([
            'course_id' => $c1->id,
            'name' => 'Gói Tiêu Chuẩn',
            'price' => 499000,
            'sale_price' => 299000,
            'description' => "Trọn bộ 12 video thực hành\nNhóm Zalo hỗ trợ trực tiếp\nTặng kho giao diện Landing Page mẫu",
            'status' => 'active',
        ]);

        // Gói 3 (Index 2)
        CourseOption::create([
            'course_id' => $c1->id,
            'name' => 'Gói Chuyên Sâu',
            'price' => 1500000,
            'sale_price' => 990000,
            'description' => "Toàn bộ quyền lợi gói Tiêu Chuẩn\nBuổi gọi Coaching 1:1 online 30 phút\nSửa bài tập và lượng giá thiết kế chi tiết",
            'status' => 'active',
        ]);

        // Modules & Lessons for Course 1
        $c1m1 = CourseModule::create([
            'course_id' => $c1->id,
            'title' => 'Chương 1: Tư duy Thiết kế & Bố cục Giao diện',
            'sort_order' => 1,
        ]);
        CourseLesson::create([
            'module_id' => $c1m1->id,
            'title' => 'Bài 1: Nguyên lý phối màu và lựa chọn typography chuyên nghiệp',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Trong bài học này, bạn sẽ làm quen với nguyên tắc phối màu 60-30-10 và cách ghép đôi các phông chữ chuẩn UI/UX.',
        ]);
        CourseLesson::create([
            'module_id' => $c1m1->id,
            'title' => 'Bài 2: Thiết kế bố cục Landing Page chuyển đổi cao',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Tìm hiểu cấu trúc chuẩn của một Landing Page bán hàng bao gồm Hero Section, Features, Social Proof và Call to Action.',
        ]);

        $c1m2 = CourseModule::create([
            'course_id' => $c1->id,
            'title' => 'Chương 2: Thực hành Thiết kế Thực chiến',
            'sort_order' => 2,
        ]);
        CourseLesson::create([
            'module_id' => $c1m2->id,
            'title' => 'Bài 3: Xây dựng Hero Section thu hút sự chú ý trong 3 giây đầu',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Hướng dẫn thiết kế tiêu đề chính, nút bấm CTA nổi bật và hình ảnh sản phẩm bắt mắt.',
        ]);


        // 2. Create Course 2: Facebook Ads & Digital Marketing Thực Chiến
        $c2 = Course::create([
            'name' => 'Facebook Ads & Digital Marketing Thực Chiến',
            'code' => 'FB-ADS',
            'slug' => 'facebook-ads-digital-marketing',
            'product_type' => 'course',
            'description' => 'Làm chủ các kênh quảng cáo Facebook, Google và chiến lược tiếp thị đa kênh giúp tối ưu ngân sách cho doanh nghiệp.',
            'price' => 990000,
            'sale_price' => 599000,
            'status' => 'active',
            'difficulty_level' => 'intermediate',
            'zalo_group_url' => 'https://zalo.me/g/marketingthucchien',
            'support_phone' => '0398590088',
            'thank_you_title' => 'Chúc mừng bạn đã đăng ký Gói Digital Marketing Thực Chiến!',
            'thank_you_success_message' => 'Chào mừng bạn đến với khóa học tiếp thị thực chiến! Hãy tham gia nhóm Zalo hỗ trợ VIP để đặt lịch coaching.',
        ]);

        CourseOption::create([
            'course_id' => $c2->id,
            'name' => 'Gói Trải Nghiệm',
            'price' => 0,
            'sale_price' => 0,
            'description' => "Xem bài mở đầu miễn phí\nTài liệu checklist set camp cơ bản\nHỗ trợ qua chatbot tự động",
            'status' => 'active',
        ]);

        CourseOption::create([
            'course_id' => $c2->id,
            'name' => 'Gói Chuyên Sâu',
            'price' => 990000,
            'sale_price' => 599000,
            'description' => "Coaching 1:1 online 30 phút tối ưu chiến dịch\nTặng bộ tài liệu xây dựng nội dung quảng cáo\nCập nhật thuật toán quảng cáo trọn đời",
            'status' => 'active',
        ]);

        // Modules & Lessons for Course 2
        $c2m1 = CourseModule::create([
            'course_id' => $c2->id,
            'title' => 'Chương 1: Thiết lập Tài khoản & Tracking',
            'sort_order' => 1,
        ]);
        CourseLesson::create([
            'module_id' => $c2m1->id,
            'title' => 'Bài 1: Cài đặt Trình quản lý Kinh doanh Facebook Business Manager',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Quy trình khởi tạo doanh nghiệp quảng cáo, kết nối Trang fanpage và thẻ thanh toán an toàn.',
        ]);
        CourseLesson::create([
            'module_id' => $c2m1->id,
            'title' => 'Bài 2: Thiết lập Facebook Pixel và Sự kiện chuyển đổi nâng cao',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Hướng dẫn cấu hình mã kiểm theo dõi Pixel trên Website để thu thập dữ liệu sự kiện Purchase, Complete Registration.',
        ]);


        // 3. Create Course 3: Tự Động Hóa Doanh Nghiệp & Phễu Bán Hàng
        $c3 = Course::create([
            'name' => 'Tự Động Hóa Doanh Nghiệp & Phễu Bán Hàng',
            'code' => 'AUTO-FUNNEL',
            'slug' => 'tu-dong-hoa-pheu-ban-hang',
            'product_type' => 'course',
            'description' => 'Xây dựng phễu bán hàng tự động, tối ưu hóa quy trình chăm sóc khách hàng tự động qua Email/Zalo và cổng thanh toán.',
            'price' => 1500005,
            'sale_price' => 990000,
            'status' => 'active',
            'difficulty_level' => 'advanced',
            'zalo_group_url' => 'https://zalo.me/g/pheutudong',
            'support_phone' => '0398590088',
            'thank_you_title' => 'Chúc mừng anh/chị đã đăng ký Khóa học Tự Động Hóa Phễu Bán Hàng!',
            'thank_you_success_message' => 'Cảm ơn anh/chị! Hãy tham gia nhóm Zalo học tập để nhận lịch học phát sóng Zoom trực tiếp từ giảng viên.',
        ]);

        CourseOption::create([
            'course_id' => $c3->id,
            'name' => 'Gói Trải Nghiệm',
            'price' => 0,
            'sale_price' => 0,
            'description' => "Xem sơ đồ phễu kinh doanh mẫu\nEbook sơ đồ tự động hóa cơ bản\nKhông có video hướng dẫn cài đặt",
            'status' => 'active',
        ]);

        CourseOption::create([
            'course_id' => $c3->id,
            'name' => 'Gói Tự Học',
            'price' => 1500005,
            'sale_price' => 990000,
            'description' => "Truy cập kho bài giảng trọn đời\nTự áp dụng hệ thống theo tài liệu mẫu\nHỗ trợ kỹ thuật qua nhóm chat",
            'status' => 'active',
        ]);

        // Modules & Lessons for Course 3
        $c3m1 = CourseModule::create([
            'course_id' => $c3->id,
            'title' => 'Chương 1: Thiết kế Bản đồ Phễu Bán Hàng',
            'sort_order' => 1,
        ]);
        CourseLesson::create([
            'module_id' => $c3m1->id,
            'title' => 'Bài 1: Tổng quan về Mô hình Phễu Bán Hàng Tự Động (AIDA)',
            'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
            'content' => 'Hiểu hành trình của khách hàng từ lúc biết đến sản phẩm (Awareness) tới khi quyết định mua hàng (Action).',
        ]);


        // Create Landing Pages for each course with high-converting, state-of-the-art designs
        $html1 = <<<'HTML'
<div class="bg-[#0f172a] text-gray-200 overflow-x-hidden min-h-screen">
    <header class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between border-b border-gray-800">
        <div class="flex items-center gap-3">
            <span class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-teal-400">CRM Hainv</span>
        </div>
        <a href="#hoc-phi" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-xs font-bold text-white shadow-lg transition duration-200">Đăng ký ngay</a>
    </header>

    <section class="max-w-7xl mx-auto px-6 py-20 lg:py-32 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative">
        <div class="absolute top-20 left-10 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl pointer-events-none"></div>
        <div class="space-y-6 relative z-10">
            <span class="text-xs font-extrabold tracking-widest text-teal-400 bg-teal-400/10 px-3.5 py-1.5 rounded-full uppercase border border-teal-500/20">Khóa học thực chiến</span>
            <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight text-white">
                Thiết Kế Web & <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-teal-400">Landing Page Đỉnh Cao</span>
            </h1>
            <p class="text-gray-400 text-base leading-relaxed font-light max-w-lg">
                Học cách tạo dựng giao diện bán hàng chuyên nghiệp, tối ưu hóa tỷ lệ chuyển đổi và tăng trưởng doanh số vượt trội mà không cần biết viết code.
            </p>
            <div class="flex gap-4 pt-4">
                <a href="#hoc-phi" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-teal-500 hover:from-blue-700 hover:to-teal-600 text-sm font-bold text-white shadow-xl hover:shadow-blue-500/10 transition duration-200">Nhận Ưu Đãi Ngay</a>
                <a href="#noi-dung" class="px-8 py-4 rounded-2xl border border-gray-700 hover:bg-gray-800 text-sm font-semibold text-gray-300 transition duration-200">Xem Nội Dung</a>
            </div>
        </div>
        <div class="relative flex items-center justify-center">
            <div class="absolute -bottom-10 -right-10 w-72 h-72 rounded-full bg-teal-500/10 blur-3xl pointer-events-none"></div>
            <div class="relative w-full max-w-md aspect-video bg-gradient-to-br from-gray-900 to-black rounded-3xl border border-gray-800 p-4 shadow-2xl">
                <div class="w-full h-full rounded-2xl bg-slate-800/50 flex flex-col justify-center items-center text-center p-6 border border-gray-700/50">
                    <span class="text-5xl mb-4">💻</span>
                    <span class="block text-sm font-bold text-white">Xây Dựng Salepage Tự Động</span>
                    <span class="block text-xs text-gray-500 mt-1">Học nhanh - Làm thật - Doanh thu ngay</span>
                </div>
            </div>
        </div>
    </section>

    <section id="noi-dung" class="max-w-7xl mx-auto px-6 py-20 border-t border-gray-800">
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <span class="text-xs font-bold text-blue-500 tracking-widest uppercase">GIẢI PHÁP</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-white">Bạn Sẽ Giải Quyết Được Gì?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-900/40 border border-gray-800 rounded-3xl p-8 hover:border-gray-700 transition duration-300 space-y-4">
                <span class="text-3xl">🧩</span>
                <h3 class="text-lg font-bold text-white">Không Biết Code</h3>
                <p class="text-sm text-gray-400 font-light leading-relaxed">
                    Sử dụng các công cụ kéo thả kéo thả trực quan và hỗ trợ AI để tạo trang web chuyên nghiệp chỉ sau vài giờ học.
                </p>
            </div>
            <div class="bg-gray-900/40 border border-gray-800 rounded-3xl p-8 hover:border-gray-700 transition duration-300 space-y-4">
                <span class="text-3xl">📉</span>
                <h3 class="text-lg font-bold text-white">Tỷ Lệ Chuyển Đổi Thấp</h3>
                <p class="text-sm text-gray-400 font-light leading-relaxed">
                    Nắm vững cấu trúc phễu bán hàng chuẩn tâm lý hành vi để gia tăng tỷ lệ đặt mua và điền form của khách hàng.
                </p>
            </div>
            <div class="bg-gray-900/40 border border-gray-800 rounded-3xl p-8 hover:border-gray-700 transition duration-300 space-y-4">
                <span class="text-3xl">🚀</span>
                <h3 class="text-lg font-bold text-white">Tiết Kiệm Chi Phí</h3>
                <p class="text-sm text-gray-400 font-light leading-relaxed">
                    Tự tay thiết kế mọi landing page quảng cáo mà không cần tốn chi phí thuê ngoài hàng triệu đồng mỗi trang.
                </p>
            </div>
        </div>
    </section>

    <section id="hoc-phi" class="max-w-7xl mx-auto px-6 py-20 border-t border-gray-800">
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <span class="text-xs font-bold text-blue-500 tracking-widest uppercase">BẢNG GIÁ ƯU ĐÃI</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-white">Lựa Chọn Gói Học Của Bạn</h2>
            <p class="text-sm text-gray-400 font-light">Hãy chọn gói học tập phù hợp nhất để bắt đầu ngay hôm nay.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            <div class="bg-gray-900/30 border border-gray-800 rounded-3xl p-8 flex flex-col justify-between space-y-8 relative">
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-white">Gói Trải Nghiệm</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-white">0đ</span>
                    </div>
                    <p class="text-xs text-gray-400 font-light leading-relaxed">Học thử bài học đầu tiên và làm quen với hệ thống kéo thả cơ bản.</p>
                    <ul class="text-xs text-gray-300 space-y-2 pt-2 border-t border-gray-800">
                        <li>✔️ Xem trước 2 video bài giảng</li>
                        <li>✔️ Tài liệu hướng dẫn cài đặt công cụ</li>
                        <li>❌ Không hỗ trợ 1:1 qua nhóm Zalo</li>
                    </ul>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gray-800 hover:bg-gray-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="0">Đăng ký trải nghiệm</a>
            </div>

            <div class="bg-[#111933] border-2 border-blue-500 rounded-3xl p-8 flex flex-col justify-between space-y-8 relative shadow-2xl shadow-blue-500/5">
                <div class="absolute -top-3.5 right-6 text-[10px] font-extrabold tracking-widest text-emerald-400 bg-emerald-400/10 px-3 py-1 rounded-full border border-emerald-500/20 uppercase">Phổ biến nhất</div>
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-white">Gói Tiêu Chuẩn</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-white">299.000đ</span>
                        <span class="text-xs text-gray-400 line-through">499.000đ</span>
                    </div>
                    <p class="text-xs text-gray-400 font-light leading-relaxed">Bộ video bài giảng thực hành đầy đủ từ cơ bản đến nâng cao.</p>
                    <ul class="text-xs text-gray-300 space-y-2 pt-2 border-t border-gray-850">
                        <li>✔️ Trọn bộ 12 video bài giảng</li>
                        <li>✔️ Nhóm Zalo hỗ trợ kỹ thuật trực tiếp</li>
                        <li>✔️ Tặng kho Landing Page mẫu giá trị</li>
                    </ul>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="1">Đăng ký ngay</a>
            </div>

            <div class="bg-gray-900/30 border border-gray-800 rounded-3xl p-8 flex flex-col justify-between space-y-8 relative">
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-white">Gói Chuyên Sâu</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-white">990.000đ</span>
                        <span class="text-xs text-gray-400 line-through">1.500.000đ</span>
                    </div>
                    <p class="text-xs text-gray-400 font-light leading-relaxed">Gói đồng hành coaching trực tiếp giúp giải quyết từng dự án riêng.</p>
                    <ul class="text-xs text-gray-300 space-y-2 pt-2 border-t border-gray-800">
                        <li>✔️ Toàn bộ quyền lợi gói Tiêu Chuẩn</li>
                        <li>✔️ Buổi gọi Coaching 1:1 online 30 phút</li>
                        <li>✔️ Sửa bài tập và lượng giá thiết kế chi tiết</li>
                    </ul>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gray-800 hover:bg-gray-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="2">Đăng ký ngay</a>
            </div>
        </div>
    </section>

    <footer class="bg-gray-950 border-t border-gray-900 py-12 text-center text-xs text-gray-500 space-y-4">
        <p>CRM Hainv - Nền tảng Đào tạo và Bán hàng trực tuyến thông minh.</p>
        <p class="font-light">Bản quyền © 2026 CRM Hainv. Bảo lưu mọi quyền.</p>
    </footer>
</div>
HTML;

        LandingPage::create([
            'course_id' => $c1->id,
            'title' => 'Landing Page - Thiết Kế Web & Landing Page',
            'slug' => 'thiet-ke-web-landing-page',
            'status' => 'published',
            'html_content' => $html1,
            'head_code' => '<script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"><style>body { font-family: \'Plus Jakarta Sans\', sans-serif; }</style>',
        ]);

        // Landing 2
        $html2 = <<<'HTML'
<div class="bg-[#0b0f19] text-gray-200 overflow-x-hidden min-h-screen">
    <header class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between border-b border-gray-800">
        <span class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-indigo-400">CRM Hainv</span>
        <a href="#hoc-phi" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-xs font-bold text-white transition duration-200">Đăng ký ngay</a>
    </header>

    <section class="max-w-7xl mx-auto px-6 py-20 lg:py-32 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="text-xs font-bold text-indigo-400 bg-indigo-400/10 px-3 py-1.5 rounded-full uppercase border border-indigo-500/20">Khóa học Marketing</span>
            <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight text-white">Facebook Ads & Digital Marketing</h1>
            <p class="text-gray-400 text-sm leading-relaxed font-light">Làm chủ các chiến dịch quảng cáo và tư duy marketing tối ưu chi phí giúp đột phá doanh số bán hàng.</p>
            <a href="#hoc-phi" class="inline-block px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-sm font-bold text-white shadow-lg transition duration-200">Nhận Ưu Đãi</a>
        </div>
        <div class="bg-slate-900 rounded-3xl p-6 border border-gray-800 text-center space-y-4">
            <span class="text-5xl">📊</span>
            <h4 class="text-lg font-bold text-white">Đo lường & Tối ưu chuyển đổi</h4>
            <p class="text-xs text-gray-500">Facebook Pixel & Conversion API thực chiến</p>
        </div>
    </section>

    <section id="hoc-phi" class="max-w-7xl mx-auto px-6 py-20 border-t border-gray-800">
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <h2 class="text-3xl font-extrabold text-white">Bảng Giá Đăng Ký</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <div class="bg-gray-900/30 border border-gray-800 rounded-3xl p-8 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Gói Trải Nghiệm</h3>
                    <span class="block text-3xl font-extrabold text-white mt-2">0đ</span>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gray-800 hover:bg-gray-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="0">Học thử ngay</a>
            </div>
            <div class="bg-[#111933] border-2 border-indigo-500 rounded-3xl p-8 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Gói Chuyên Sâu</h3>
                    <span class="block text-3xl font-extrabold text-indigo-400 mt-2">599.000đ</span>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="1">Đăng ký ngay</a>
            </div>
        </div>
    </section>
</div>
HTML;

        LandingPage::create([
            'course_id' => $c2->id,
            'title' => 'Landing Page - Facebook Ads Thực Chiến',
            'slug' => 'facebook-ads-digital-marketing',
            'status' => 'published',
            'html_content' => $html2,
            'head_code' => '<script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"><style>body { font-family: \'Plus Jakarta Sans\', sans-serif; }</style>',
        ]);

        // Landing 3
        $html3 = <<<'HTML'
<div class="bg-[#0f172a] text-gray-200 overflow-x-hidden min-h-screen">
    <header class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between border-b border-gray-800">
        <span class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-teal-400">CRM Hainv</span>
        <a href="#hoc-phi" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-teal-500 hover:from-blue-700 hover:to-teal-600 text-xs font-bold text-white transition duration-200">Đăng ký ngay</a>
    </header>

    <section class="max-w-7xl mx-auto px-6 py-20 lg:py-32 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="text-xs font-bold text-teal-400 bg-teal-400/10 px-3 py-1.5 rounded-full uppercase border border-teal-500/20">Học phễu bán hàng</span>
            <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight text-white">Tự Động Hóa Doanh Nghiệp</h1>
            <p class="text-gray-400 text-sm leading-relaxed font-light">Xây dựng hệ thống phễu bán hàng tự động, chăm sóc khách hàng 24/7 và gia tăng giá trị đơn hàng trung bình.</p>
            <a href="#hoc-phi" class="inline-block px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-teal-500 text-sm font-bold text-white transition duration-200">Tìm hiểu thêm</a>
        </div>
    </section>

    <section id="hoc-phi" class="max-w-7xl mx-auto px-6 py-20 border-t border-gray-800">
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <h2 class="text-3xl font-extrabold text-white">Chọn gói học tập</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <div class="bg-gray-900/30 border border-gray-800 rounded-3xl p-8 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Gói Trải Nghiệm</h3>
                    <span class="block text-3xl font-extrabold text-white mt-2">0đ</span>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gray-800 hover:bg-gray-700 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="0">Đăng ký trải nghiệm</a>
            </div>
            <div class="bg-[#111933] border-2 border-teal-500 rounded-3xl p-8 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Gói Tự Học</h3>
                    <span class="block text-3xl font-extrabold text-teal-400 mt-2">990.000đ</span>
                </div>
                <a href="#checkout" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-teal-500 text-center font-bold text-xs text-white transition btn-checkout" data-package-index="1">Đăng ký ngay</a>
            </div>
        </div>
    </section>
</div>
HTML;

        LandingPage::create([
            'course_id' => $c3->id,
            'title' => 'Landing Page - Tự Động Hóa Phễu Bán Hàng',
            'slug' => 'tu-dong-hoa-pheu-ban-hang',
            'status' => 'published',
            'html_content' => $html3,
            'head_code' => '<script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"><style>body { font-family: \'Plus Jakarta Sans\', sans-serif; }</style>',
        ]);
    }
}

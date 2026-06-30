<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseLesson;
use App\Models\LandingPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicalCourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'name' => 'Phục hồi Chức năng Sau Đột quỵ',
                'code' => 'PHCNDQ',
                'slug' => 'phuc-hoi-chuc-nang-sau-dot-quy',
                'product_type' => 'course',
                'description' => 'Khóa học đào tạo chuyên sâu về quy trình phục hồi chức năng thần kinh, vận động trị liệu và hoạt động trị liệu cho bệnh nhân tai biến mạch máu não.',
                'price' => 3500000,
                'sale_price' => 2450000,
                'status' => 'active',
                'difficulty_level' => 'intermediate',
                'zalo_group_url' => 'https://zalo.me/g/phcndq',
                'support_phone' => '0988123456',
                'thank_you_title' => 'Chúc mừng bạn đã đăng ký Khóa học Phục hồi Chức năng Đột quỵ!',
                'thank_you_success_message' => 'Cảm ơn bạn! Hãy tham gia nhóm Zalo học tập để nhận lịch học lâm sàng.',
            ],
            [
                'name' => 'Vật lý Trị liệu Cơ Xương Khớp chuyên sâu',
                'code' => 'VLTLXK',
                'slug' => 'vat-ly-tri-lieu-co-xuong-khop',
                'product_type' => 'course',
                'description' => 'Kỹ thuật trị liệu bằng tay, di động khớp, kéo giãn cơ xương khớp trị liệu thoát vị đĩa đệm, thoái hóa khớp gối, vai gáy.',
                'price' => 4000000,
                'sale_price' => 2800000,
                'status' => 'active',
                'difficulty_level' => 'advanced',
                'zalo_group_url' => 'https://zalo.me/g/vltlxk',
                'support_phone' => '0988123456',
                'thank_you_title' => 'Chúc mừng bạn đã tham gia khóa Cơ Xương Khớp!',
                'thank_you_success_message' => 'Chào mừng bạn đến với khóa học lâm sàng Cơ Xương Khớp!',
            ],
            [
                'name' => 'Phục hồi Chức năng Nhi khoa lâm sàng',
                'code' => 'PHCNNK',
                'slug' => 'phuc-hoi-chuc-nang-nhi-khoa',
                'product_type' => 'course',
                'description' => 'Can thiệp sớm trẻ bại não, chậm phát triển vận động, tự kỷ bằng các phương pháp phục hồi chức năng hiện đại.',
                'price' => 3000000,
                'sale_price' => 1990000,
                'status' => 'active',
                'difficulty_level' => 'intermediate',
                'zalo_group_url' => 'https://zalo.me/g/phcnnk',
                'support_phone' => '0988123456',
                'thank_you_title' => 'Chào mừng bạn đến với Khóa học Phục hồi Chức năng Nhi khoa!',
                'thank_you_success_message' => 'Thanh toán thành công! Bạn đã có quyền truy cập học liệu nhi khoa.',
            ],
            [
                'name' => 'Xoa bóp Bấm huyệt & Y học Cổ truyền Phục hồi',
                'code' => 'YHCTPH',
                'slug' => 'xoa-bop-bam-huyet-yhct',
                'product_type' => 'course',
                'description' => 'Kỹ thuật xoa bóp, bấm huyệt, tác động cột sống kết hợp các kỹ thuật vật lý trị liệu để tăng tốc quá trình phục hồi vận động.',
                'price' => 2500000,
                'sale_price' => 1750000,
                'status' => 'active',
                'difficulty_level' => 'beginner',
                'zalo_group_url' => 'https://zalo.me/g/yhctph',
                'support_phone' => '0988123456',
                'thank_you_title' => 'Chúc mừng bạn đã tham gia khóa học Xoa bóp bấm huyệt!',
                'thank_you_success_message' => 'Chào mừng bạn đến với khóa học Y học Cổ truyền Phục hồi!',
            ]
        ];

        foreach ($courses as $cData) {
            $course = Course::create($cData);

            // Create modules for each course
            $module1 = CourseModule::create([
                'course_id' => $course->id,
                'title' => 'Chương 1: Đại cương và Lý thuyết Cơ sở',
                'sort_order' => 1,
            ]);

            $module2 = CourseModule::create([
                'course_id' => $course->id,
                'title' => 'Chương 2: Thực hành Kỹ thuật Lâm sàng',
                'sort_order' => 2,
            ]);

            // Create lessons
            CourseLesson::create([
                'module_id' => $module1->id,
                'title' => 'Bài 1: Nguyên lý phục hồi và đánh giá ban đầu',
                'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
                'content' => 'Trong bài học này, chúng ta sẽ nghiên cứu các nguyên lý cơ bản của y học phục hồi, cách lượng giá chức năng của bệnh nhân và đặt mục tiêu phục hồi SMART.',
                'homework_requirement' => 'Lập mẫu bệnh án lượng giá chức năng cho một bệnh nhân giả định.',
                'sort_order' => 1,
            ]);

            CourseLesson::create([
                'module_id' => $module2->id,
                'title' => 'Bài 2: Hướng dẫn kỹ thuật vận động thụ động và chủ động',
                'video_url' => 'https://www.youtube.com/watch?v=EngW7tLk6r8',
                'content' => 'Thực hành các kỹ thuật di động khớp, tập vận động thụ động nhằm phòng ngừa co rút khớp và vận động chủ động có trợ giúp để tăng sức mạnh cơ.',
                'homework_requirement' => 'Quay video thực hiện kỹ thuật di động khớp cổ tay hoặc khớp gối và nộp link video tại đây.',
                'sort_order' => 1,
            ]);

            // Create landing page
            LandingPage::create([
                'course_id' => $course->id,
                'title' => 'Tuyển sinh Khóa học ' . $course->name,
                'slug' => $course->slug,
                'status' => 'published',
                'render_type' => 'custom_code',
                'html_content' => '<h1>Khóa học ' . $course->name . '</h1><p>Đặc trị phục hồi chức năng.</p>',
                'cta_label' => 'Đăng ký ngay',
                'cta_action_type' => 'checkout',
                'product_type' => 'course',
                'checkout_type' => 'course_checkout',
                'is_course_checkout' => true,
                'published_at' => now(),
            ]);
        }
    }
}

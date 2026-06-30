<?php
namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseOption;
use App\Models\LandingPage;
use App\Models\Customer;
use App\Models\Order;
use App\Models\LandingPageVisit;
use App\Models\CheckoutSession;
use App\Models\PaymentTransaction;
use App\Models\EmailLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Courses
        $coursesData = [
            [
                'name' => 'Khóa học Reset K02',
                'code' => 'RESETK02',
                'slug' => 'reset-k02',
                'product_type' => 'course',
                'description' => 'Khóa học chuyển hóa toàn diện thân tâm trí và thói quen trong 21 ngày.',
                'price' => 2999000,
                'sale_price' => 1999000,
                'status' => 'active',
                'zalo_group_url' => 'https://zalo.me/g/resetk02',
                'support_phone' => '0909123456',
                'thank_you_title' => 'Chúc mừng bạn đã đăng ký thành công Khóa học Reset K02!',
                'thank_you_pending_message' => 'Vui lòng hoàn tất chuyển khoản để nhận tài liệu chuẩn bị.',
                'thank_you_success_message' => 'Chào mừng bạn đến với Reset K02! Hãy tham gia nhóm Zalo học tập ngay.',
            ],
            [
                'name' => 'Bí mật Kho hạt giống',
                'code' => 'BMHG01',
                'slug' => 'bi-mat-kho-hat-giong',
                'product_type' => 'book',
                'description' => 'Sách hướng dẫn thấu hiểu quy luật nhân quả và kích hoạt tiềm năng vô hạn.',
                'price' => 450000,
                'sale_price' => 350000,
                'status' => 'active',
                'zalo_group_url' => 'https://zalo.me/g/bmhg01',
                'support_phone' => '0909654321',
                'thank_you_title' => 'Cảm ơn bạn đã đăng ký mua sách Bí mật Kho hạt giống!',
                'thank_you_pending_message' => 'Đơn hàng của bạn đang chờ thanh toán chuyển khoản.',
                'thank_you_success_message' => 'Thanh toán thành công! Sách sẽ được giao đến bạn trong vòng 3-5 ngày làm việc.',
            ],
            [
                'name' => 'Chạm vào thế giới của con',
                'code' => 'CVTGC01',
                'slug' => 'cham-vao-the-gioi-cua-con',
                'product_type' => 'coaching',
                'description' => 'Chương trình Coaching 1-1 đồng hành cùng cha mẹ thấu hiểu tâm lý trẻ em.',
                'price' => 10000000,
                'sale_price' => 7500000,
                'status' => 'active',
                'zalo_group_url' => 'https://zalo.me/g/cvtgc01',
                'support_phone' => '0912345678',
                'thank_you_title' => 'Chúc mừng bạn đã đăng ký Coaching Chạm vào thế giới của con!',
                'thank_you_pending_message' => 'Hãy chuyển khoản thanh toán học phí để đặt lịch hẹn với chuyên gia.',
                'thank_you_success_message' => 'Đã nhận thanh toán! Chuyên gia sẽ liên hệ trực tiếp với bạn qua điện thoại trong 24 giờ tới.',
            ]
        ];

        $courses = [];
        foreach ($coursesData as $c) {
            $courses[] = Course::create($c);
        }

        // 1.5 Create Course Options for Reset K02 and Bí mật Kho hạt giống
        $resetCourse = $courses[0];
        $resetOptions = [
            [
                'name' => 'Gói Tiêu Chuẩn',
                'price' => 2999000,
                'sale_price' => 1999000,
                'description' => "Học Zoom trực tiếp 21 ngày\nTham gia nhóm Zalo học tập\nTặng Ebook tài liệu hướng dẫn",
                'status' => 'active'
            ],
            [
                'name' => 'Gói VIP',
                'price' => 5000000,
                'sale_price' => 3999000,
                'description' => "Học Zoom trực tiếp 21 ngày\nCoaching 1-1 trực tiếp với chuyên gia\nBộ video ôn tập trọn đời",
                'status' => 'active'
            ],
            [
                'name' => 'Gói Kim Cương',
                'price' => 10000000,
                'sale_price' => 7999000,
                'description' => "Học Zoom trực tiếp 21 ngày\nĐồng hành 1-1 trong 3 tháng\nVé VIP sự kiện offline đặc biệt",
                'status' => 'active'
            ]
        ];
        foreach ($resetOptions as $opt) {
            $resetCourse->options()->create($opt);
        }

        $bookCourse = $courses[1];
        $bookOptions = [
            [
                'name' => 'Sách Giấy',
                'price' => 450000,
                'sale_price' => 350000,
                'description' => "Sách in bìa mềm cao cấp\nGiao hàng tận nơi miễn phí\nTặng kèm Bookmark xinh xắn",
                'status' => 'active'
            ],
            [
                'name' => 'Combo Sách + Audiobook',
                'price' => 800000,
                'sale_price' => 550000,
                'description' => "Sách in bìa mềm cao cấp\nAudiobook độc quyền chất lượng cao\nTham gia group thảo luận",
                'status' => 'active'
            ]
        ];
        foreach ($bookOptions as $opt) {
            $bookCourse->options()->create($opt);
        }

        // 2. Create Landing Pages
        $landingPages = [];
        foreach ($courses as $course) {
            $landingPages[] = LandingPage::create([
                'course_id' => $course->id,
                'title' => 'Khóa học ' . $course->name . ' Landing',
                'slug' => $course->slug . '-landing',
                'status' => 'published',
                'render_type' => 'custom_code',
                'html_content' => '<h1>' . $course->name . '</h1><p>Landing page content</p>',
                'cta_label' => 'Đăng ký ngay',
                'cta_action_type' => 'checkout',
                'product_type' => $course->product_type,
                'checkout_type' => 'course_checkout',
                'is_course_checkout' => true,
                'published_at' => now(),
            ]);
        }

        // 3. Create Customers
        $names = [
            'Nguyễn Văn An', 'Trần Thị Bình', 'Lê Hoàng Chung', 'Phạm Minh Đức', 'Vũ Thị Hoa', 
            'Đỗ Quốc Khánh', 'Bùi Lan Hương', 'Ngô Quang Minh', 'Dương Hồng Ngọc', 'Hoàng Minh Quân', 
            'Phan Cẩm Tú', 'Đinh Thanh Hải', 'Lâm Gia Bảo', 'Trịnh Kiều Trang', 'Mai Xuân Trường'
        ];

        $sources = ['facebook', 'youtube', 'tiktok', 'google', 'zalo', 'direct'];
        $customers = [];

        foreach ($names as $index => $name) {
            $emailName = Str::slug($name, '');
            $phone = '09' . str_pad($index + 1234567, 8, '0', STR_PAD_LEFT);
            $source = $sources[array_rand($sources)];
            $lp = $landingPages[array_rand($landingPages)];

            $customers[] = Customer::create([
                'name' => $name,
                'phone' => $phone,
                'email' => $emailName . '@example.com',
                'source' => $source,
                'first_landing_page_id' => $lp->id,
                'status' => $index % 10 === 0 ? 'vip' : 'active',
                'total_spent' => 0, // Will update based on paid orders
                'note' => 'Khách hàng quan tâm từ nguồn ' . $source,
            ]);
        }

        // 4. Create Visits, Checkout Sessions, Orders & Transactions
        $orderStatuses = ['paid', 'paid', 'pending', 'cancelled', 'failed', 'paid', 'paid', 'pending'];
        
        foreach ($customers as $cust) {
            // Generate some random visits
            $visitCount = rand(2, 6);
            for ($i = 0; $i < $visitCount; $i++) {
                $lp = $landingPages[array_rand($landingPages)];
                $source = $cust->source;
                $daysAgo = rand(1, 28);
                $visitedAt = Carbon::now()->subDays($daysAgo)->subHours(rand(1, 23));

                LandingPageVisit::create([
                    'landing_page_id' => $lp->id,
                    'ip_address' => '192.168.1.' . rand(10, 250),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'referrer' => $source === 'direct' ? null : 'https://' . $source . '.com/ad-campaign',
                    'utm_source' => $source,
                    'utm_medium' => $source === 'direct' ? null : 'cpc',
                    'utm_campaign' => $source === 'direct' ? null : 'camp_' . $lp->course->code,
                    'visited_at' => $visitedAt,
                ]);
            }

            // Generate orders for customer
            $orderCount = rand(1, 3);
            for ($o = 0; $o < $orderCount; $o++) {
                $lp = $landingPages[array_rand($landingPages)];
                $course = $lp->course;
                $status = $orderStatuses[array_rand($orderStatuses)];
                
                // Load random option if exists
                $course->load('options');
                $courseOption = null;
                if ($course->options->count() > 0) {
                    $courseOption = $course->options->random();
                }

                if ($courseOption) {
                    $amount = $courseOption->price;
                    $finalAmount = $courseOption->sale_price ?: $courseOption->price;
                    $discountAmount = $courseOption->sale_price ? ($courseOption->price - $courseOption->sale_price) : 0;
                } else {
                    $amount = $course->price;
                    $finalAmount = $course->sale_price ?: $course->price;
                    $discountAmount = $course->sale_price ? ($course->price - $course->sale_price) : 0;
                }

                $prefix = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $course->code));
                $cleanPhone = preg_replace('/[^0-9]/', '', $cust->phone);
                $orderCode = $prefix . '-' . $cleanPhone . '-' . strtoupper(Str::random(5));
                $daysAgo = rand(1, 28);
                $createdAt = Carbon::now()->subDays($daysAgo)->subHours(rand(1, 23));

                $order = Order::create([
                    'order_code' => $orderCode,
                    'customer_id' => $cust->id,
                    'course_id' => $course->id,
                    'course_option_id' => $courseOption ? $courseOption->id : null,
                    'landing_page_id' => $lp->id,
                    'offer_id' => $courseOption ? $courseOption->name : $lp->offer_id,
                    'product_type' => $lp->product_type,
                    'checkout_type' => $lp->checkout_type,
                    'amount' => $amount,
                    'discount_amount' => $discountAmount,
                    'final_amount' => $finalAmount,
                    'status' => $status,
                    'payment_status' => $status === 'paid' ? 'paid' : 'pending',
                    'payment_method' => 'bank_transfer',
                    'payment_content' => $orderCode,
                    'transaction_id' => $status === 'paid' ? 'TX' . rand(10000000, 99999999) : null,
                    'source' => $cust->source,
                    'utm_source' => $cust->source,
                    'utm_medium' => $cust->source === 'direct' ? null : 'cpc',
                    'utm_campaign' => $cust->source === 'direct' ? null : 'camp_' . $course->code,
                    'paid_at' => $status === 'paid' ? $createdAt->addMinutes(rand(5, 120)) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Create Checkout Session
                CheckoutSession::create([
                    'session_code' => Str::random(32),
                    'landing_page_id' => $lp->id,
                    'course_id' => $course->id,
                    'customer_id' => $cust->id,
                    'order_id' => $order->id,
                    'product_type' => $lp->product_type,
                    'checkout_type' => $lp->checkout_type,
                    'status' => 'completed',
                    'ip_address' => '192.168.1.' . rand(10, 250),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'utm_source' => $cust->source,
                    'utm_medium' => $cust->source === 'direct' ? null : 'cpc',
                    'utm_campaign' => $cust->source === 'direct' ? null : 'camp_' . $course->code,
                    'created_at' => $createdAt->subMinutes(rand(2, 10)),
                ]);

                // Handle payment and logs
                if ($status === 'paid') {
                    $cust->increment('total_spent', $finalAmount);

                    // Create Payment Transaction
                    PaymentTransaction::create([
                        'order_id' => $order->id,
                        'gateway' => 'MBBank',
                        'transaction_code' => $order->transaction_id,
                        'amount' => $finalAmount,
                        'content' => 'Chuyen khoan don hang ' . $order->order_code,
                        'status' => 'success',
                        'raw_payload' => json_encode(['mock' => 'data', 'amount' => $finalAmount, 'code' => $order->transaction_id]),
                        'received_at' => $order->paid_at,
                        'created_at' => $order->paid_at,
                    ]);

                    // Create Email log
                    EmailLog::create([
                        'customer_id' => $cust->id,
                        'order_id' => $order->id,
                        'email' => $cust->email,
                        'subject' => 'Xác nhận thanh toán thành công khóa học ' . $course->name,
                        'template_key' => 'payment_success',
                        'status' => 'sent',
                        'sent_at' => $order->paid_at->addMinutes(1),
                    ]);
                }

                // Log registration email
                EmailLog::create([
                    'customer_id' => $cust->id,
                    'order_id' => $order->id,
                    'email' => $cust->email,
                    'subject' => 'Đăng ký thành công - Hướng dẫn thanh toán ' . $course->name,
                    'template_key' => 'registration',
                    'status' => 'sent',
                    'sent_at' => $createdAt->addMinutes(1),
                ]);
            }
        }
    }
}

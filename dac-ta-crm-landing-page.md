# ĐẶC TẢ HỆ THỐNG CRM QUẢN LÝ LANDING PAGE, KHÓA HỌC, ĐƠN HÀNG VÀ THANH TOÁN

## 1. Mục tiêu hệ thống

Xây dựng một hệ thống CRM riêng, phục vụ cho đơn vị kinh doanh khóa học, chương trình đào tạo, coaching, sách hoặc sản phẩm số.

Hệ thống cho phép:

- Quản lý khóa học/sản phẩm.
- Tạo landing page trực tiếp trong CRM.
- Gắn landing page vào path riêng trên domain.
- Ví dụ: `domain.vn/khoa-hoc-a`.
- Dán HTML/CSS/JS để tạo landing page như Webcake/LadiPage.
- Tạo CTA từ landing page sang trang thanh toán.
- Dùng chung trang thanh toán cho nhiều khóa học.
- Dùng chung trang cảm ơn nhưng thay đổi nội dung theo từng khóa học.
- Tạo khách hàng, đơn hàng, trạng thái thanh toán.
- Tích hợp cổng thanh toán hoặc SePay để tự đối soát chuyển khoản.
- Gửi email xác nhận, email nhắc thanh toán, email cảm ơn.
- Báo cáo doanh thu, đơn hàng, hiệu quả từng landing page.

---

## 2. Kiến trúc tổng quan

Hệ thống nên xây bằng:

- Backend: PHP Laravel
- Database: MySQL hoặc PostgreSQL
- Admin panel: Filament Admin hoặc Laravel Nova
- Frontend landing page: Blade render động
- Code editor: Monaco Editor hoặc CodeMirror
- Thanh toán: SePay / PayOS / VNPAY / Momo / chuyển khoản QR
- Email: SMTP / Mailgun / SendGrid / Amazon SES
- Queue: Laravel Queue + Redis
- Storage: Local/S3 compatible storage
- Deployment: VPS/Cloud Server
- Domain: domain riêng của khách hàng

---

## 3. Các module chính của hệ thống

### Module 1: Quản lý khóa học/sản phẩm

Đây là gốc của hệ thống.

Mỗi khóa học/sản phẩm cần có:

- Tên khóa học
- Mã khóa học
- Slug khóa học
- Loại sản phẩm: khóa học / sách / coaching / vé sự kiện / cộng đồng
- Mô tả ngắn
- Mô tả chi tiết
- Giá gốc
- Giá ưu đãi
- Thời gian ưu đãi
- Trạng thái mở bán / đóng bán
- Ảnh đại diện
- Link nhóm Zalo
- Link học Zoom nếu có
- Thông tin hỗ trợ
- Nội dung email xác nhận
- Nội dung trang cảm ơn
- Chính sách thanh toán
- Chính sách hoàn tiền nếu có

Ví dụ:

- Khóa học: Reset K02
- Mã khóa học: `RESET-K02`
- Giá: `2.999.000`
- Loại sản phẩm: `course`
- Trạng thái: `active`

---

### Module 2: Quản lý Landing Page

Admin có thể tạo landing page trực tiếp trong CRM.

Một landing page gồm:

- Tên landing page
- Slug/path
- URL public
- Khóa học được gắn
- Gói giá/ưu đãi được gắn
- Trạng thái landing page
- Kiểu landing page
- Nội dung HTML
- Custom CSS
- Custom JS
- Code trong head
- Code cuối body
- Tracking code
- SEO title
- SEO description
- Ảnh chia sẻ social
- CTA label
- CTA action
- Trang checkout dùng chung
- Trang cảm ơn dùng chung

Ví dụ:

- Tên landing page: Khóa học Reset K02
- Slug: `reset-k02`
- URL: `https://domain.vn/reset-k02`
- CTA: `Đăng ký ngay`
- CTA chuyển đến: `/checkout/reset-k02`

---

## 4. Hai cách tạo Landing Page

### Cách 1: Custom Code Landing Page

Admin dán code giống Webcake/LadiPage.

Các ô nhập gồm:

- Before Head
- Custom CSS
- HTML Body
- Custom JavaScript
- Before Body End

Khi publish, hệ thống render thành landing page thật tại:

`https://domain.vn/{slug}`

Ví dụ:

`https://domain.vn/khoa-hoc-landing`

Cách này phù hợp khi bên thiết kế/code đã làm sẵn landing page bằng HTML/CSS/JS.

---

### Cách 2: Template Landing Page

Admin chọn mẫu có sẵn, sau đó nhập nội dung.

Các phần có thể sửa:

- Banner
- Tiêu đề
- Video giới thiệu
- Nỗi đau khách hàng
- Lợi ích khóa học
- Nội dung chương trình
- Thông tin giảng viên
- Feedback học viên
- Bảng giá
- FAQ
- CTA

Giai đoạn đầu nên ưu tiên **Custom Code** trước. Template builder có thể làm sau.

---

## 5. Quy tắc gắn path/slug

Admin nhập path:

`/khoa-hoc-landing`

Hệ thống tự chuẩn hóa thành:

`khoa-hoc-landing`

URL public:

`https://domain.vn/khoa-hoc-landing`

Quy tắc slug:

- Chỉ dùng chữ thường, số và dấu gạch ngang.
- Không dùng tiếng Việt có dấu.
- Không dùng khoảng trắng.
- Không dùng ký tự đặc biệt.
- Không trùng với landing page khác.
- Không trùng route hệ thống.

Các slug bị cấm:

- `admin`
- `api`
- `login`
- `dashboard`
- `checkout`
- `thank-you`
- `orders`
- `customers`
- `payment`
- `webhook`
- `storage`

Ví dụ hợp lệ:

- `khoa-hoc-reset`
- `reset-k02`
- `bi-mat-kho-hat-giong`
- `cham-vao-the-gioi-cua-con`

Ví dụ không hợp lệ:

- `/admin`
- `khoá học reset`
- `reset k02`
- `checkout`
- `api`

---

## 6. Luồng Landing Page → Checkout → Thank You

### 6.1. Luồng chuẩn

Khách truy cập landing page:

`https://domain.vn/khoa-hoc-landing`

Khách đọc nội dung khóa học.

Khách bấm CTA:

`Đăng ký ngay`

Hệ thống chuyển sang trang checkout dùng chung:

`https://domain.vn/checkout/khoa-hoc-landing`

Tại trang checkout, hệ thống tự biết landing page này đang gắn với khóa học nào.

Khách nhập thông tin:

- Họ tên
- Số điện thoại
- Email
- Gói đăng ký nếu có
- Mã giới thiệu nếu có
- Ghi chú nếu cần

Sau khi khách bấm xác nhận, hệ thống:

- Tạo hoặc cập nhật khách hàng.
- Tạo đơn hàng pending.
- Gắn đơn hàng với khóa học.
- Gắn đơn hàng với landing page.
- Gắn đúng loại sản phẩm.
- Sinh mã đơn hàng.
- Hiển thị QR/thông tin thanh toán.

Sau khi thanh toán xong:

- Cổng thanh toán hoặc SePay gửi webhook về CRM.
- CRM cập nhật đơn hàng thành công.
- CRM ghi nhận doanh thu.
- CRM chuyển khách sang trang cảm ơn:

`https://domain.vn/thank-you/{order_code}`

---

## 7. Trang Checkout dùng chung

Trang checkout chỉ có một bộ code chung, nhưng nội dung thay đổi theo landing page hoặc khóa học.

Route đề xuất:

- `GET /checkout/{landing_slug}`
- `POST /checkout/{landing_slug}/submit`
- `GET /checkout/order/{order_code}`

Khi khách vào:

`/checkout/reset-k02`

Hệ thống sẽ tìm landing page có slug `reset-k02`, sau đó lấy:

- Khóa học
- Giá
- Ưu đãi
- Mô tả checkout
- Thông tin chuyển khoản
- Mã giới thiệu
- Tracking UTM
- Affiliate nếu có

Trang checkout hiển thị:

- Tên khóa học
- Giá khóa học
- Ưu đãi
- Form thông tin khách hàng
- Thông tin thanh toán
- QR thanh toán
- Nội dung chuyển khoản
- Nút hoàn tất

---

## 8. Trang Thank You dùng chung

Trang cảm ơn cũng dùng chung cho tất cả khóa học.

Route:

`GET /thank-you/{order_code}`

Nội dung trang cảm ơn thay đổi theo:

- Khóa học
- Landing page
- Trạng thái đơn hàng
- Cấu hình riêng của khóa học
- Cấu hình riêng của landing page

Nếu đơn hàng đang chờ thanh toán, hiển thị:

- Cảm ơn anh/chị đã đăng ký.
- Đơn hàng đang chờ thanh toán.
- Mã đơn hàng.
- Số tiền cần thanh toán.
- QR thanh toán.
- Hướng dẫn chuyển khoản.
- Nút quay lại thanh toán.

Nếu đơn hàng đã thanh toán, hiển thị:

- Cảm ơn anh/chị đã đăng ký thành công.
- Tên khóa học.
- Thông tin lịch học.
- Link nhóm Zalo.
- Thông tin hỗ trợ.
- Bước tiếp theo cần làm.
- Thông báo email xác nhận đã được gửi.

---

## 9. Cờ check khóa học/sản phẩm

Đây là phần rất quan trọng.

Vì CRM có thể bán nhiều loại sản phẩm khác nhau, hệ thống phải có cờ để phân biệt:

- Khóa học
- Sách
- Coaching
- Vé sự kiện
- Cộng đồng
- Sản phẩm số

Khi tạo đơn hàng, cần lưu:

- `product_type = course`
- `checkout_type = course_checkout`
- `is_course_order = true`
- `course_id`
- `landing_page_id`
- `offer_id`

Mục đích:

- Không nhầm đơn khóa học với đơn sách.
- Không nhầm chính sách hoa hồng nếu sau này có affiliate.
- Không nhầm báo cáo doanh thu.
- Biết khách mua từ landing page nào.
- Biết khách mua khóa học nào.
- Biết khóa học nào đang bán tốt.
- Biết landing page nào tạo doanh thu tốt nhất.

---

## 10. Module Khách hàng

Hệ thống cần quản lý khách hàng tập trung.

Thông tin khách hàng:

- Họ tên
- Số điện thoại
- Email
- Nguồn khách
- Landing page đầu tiên
- Khóa học quan tâm
- Tổng số đơn hàng
- Tổng chi tiêu
- Trạng thái khách hàng
- Ghi chú chăm sóc
- Sale phụ trách nếu có
- Lịch sử mua hàng
- Lịch sử thanh toán
- Lịch sử email
- Lịch sử tương tác

Khi khách điền checkout, hệ thống kiểm tra:

- Nếu số điện thoại/email đã có → cập nhật khách hàng cũ.
- Nếu chưa có → tạo khách hàng mới.

---

## 11. Module Đơn hàng

Một đơn hàng cần có:

- Mã đơn hàng
- Khách hàng
- Khóa học/sản phẩm
- Landing page nguồn
- Số tiền
- Giảm giá nếu có
- Mã ưu đãi nếu có
- Trạng thái đơn hàng
- Trạng thái thanh toán
- Phương thức thanh toán
- Nội dung chuyển khoản
- Mã giao dịch
- Thời gian tạo
- Thời gian thanh toán
- Nguồn traffic
- Affiliate nếu có
- Sale phụ trách nếu có
- Ghi chú nội bộ

Trạng thái đơn hàng:

- `pending` — Chờ thanh toán
- `paid` hoặc `success` — Đã thanh toán
- `failed` — Thanh toán lỗi
- `cancelled` — Đã hủy
- `refunded` — Đã hoàn tiền
- `expired` — Quá hạn thanh toán

---

## 12. Module Thanh toán

Hệ thống cần hỗ trợ ít nhất 2 hình thức.

### 12.1. Chuyển khoản QR qua SePay

Luồng:

1. Khách tạo đơn hàng.
2. CRM sinh mã đơn hàng.
3. CRM tạo nội dung chuyển khoản.
4. CRM hiển thị QR.
5. Khách chuyển khoản.
6. SePay gửi webhook về CRM.
7. CRM tìm đơn hàng theo mã đơn.
8. CRM kiểm tra số tiền.
9. CRM cập nhật đơn hàng thành công.

Nội dung chuyển khoản ví dụ:

`DH25060001 NGUYEN VAN A`

### 12.2. Cổng thanh toán online

Có thể tích hợp thêm:

- PayOS
- VNPAY
- Momo
- Stripe
- OnePay

Giai đoạn đầu, chỉ cần SePay/QR là đủ.

---

## 13. Module Email

Hệ thống cần gửi email tự động.

Các email cơ bản:

- Email xác nhận đăng ký.
- Email hướng dẫn thanh toán.
- Email xác nhận thanh toán thành công.
- Email nhắc thanh toán nếu đơn pending.
- Email cảm ơn sau khi mua.
- Email gửi link nhóm/lịch học.
- Email thông báo cho admin/sale khi có đơn mới.

Mỗi khóa học có thể có email template riêng.

Ví dụ:

- Khóa Reset có email riêng.
- Khóa Bí Mật Kho Hạt Giống có email riêng.
- Khóa Chạm Vào Thế Giới Của Con có email riêng.

---

## 14. Module Báo cáo

Hệ thống cần có dashboard báo cáo.

Báo cáo tổng quan:

- Tổng lượt xem landing page
- Tổng lượt bấm CTA
- Tổng checkout
- Tổng đơn pending
- Tổng đơn đã thanh toán
- Tổng doanh thu
- Tỷ lệ chuyển đổi landing → checkout
- Tỷ lệ chuyển đổi checkout → paid
- Doanh thu theo ngày
- Doanh thu theo khóa học
- Doanh thu theo landing page
- Doanh thu theo nguồn traffic
- Doanh thu theo chiến dịch

Báo cáo landing page:

- Landing page nào nhiều lượt xem nhất.
- Landing page nào nhiều đơn nhất.
- Landing page nào doanh thu cao nhất.
- Landing page nào tỷ lệ chuyển đổi tốt nhất.

Báo cáo khách hàng:

- Khách hàng mới
- Khách hàng đã mua
- Khách hàng chưa thanh toán
- Khách hàng mua nhiều lần
- Tổng chi tiêu của từng khách

---

## 15. Module Tracking nguồn khách

Khi khách vào landing page, hệ thống cần lưu:

- Landing page ID
- IP
- User agent
- Referrer URL
- UTM source
- UTM medium
- UTM campaign
- UTM content
- UTM term
- Affiliate ref nếu có
- Thời gian truy cập
- Thời gian bấm CTA
- Thời gian tạo order

Mục tiêu:

- Biết khách đến từ Facebook, TikTok, YouTube, Zalo hay Ads.
- Biết chiến dịch nào hiệu quả.
- Biết landing page nào tạo doanh thu.
- Biết affiliate nào giới thiệu khách nếu sau này có hệ thống CTV.

---

## 16. Module Affiliate nếu cần mở rộng

Nếu bên khác cần hệ thống cộng tác viên, có thể thêm module affiliate.

Chức năng:

- Tạo mã giới thiệu cho CTV.
- Tạo link giới thiệu riêng.
- Gắn khách hàng với người giới thiệu.
- Tính hoa hồng theo khóa học/sản phẩm.
- Quản lý ví hoa hồng.
- Yêu cầu rút hoa hồng.
- Admin duyệt thanh toán hoa hồng.
- Báo cáo doanh số theo CTV.

Ví dụ link:

`https://domain.vn/reset-k02?ref=CTV001`

Khi khách mua hàng, hệ thống ghi nhận:

- CTV nào giới thiệu.
- Đơn hàng nào phát sinh.
- Hoa hồng bao nhiêu.
- Đã duyệt hay chưa.
- Đã rút hay chưa.

Giai đoạn đầu có thể chưa cần affiliate, nhưng nên thiết kế database có chỗ để mở rộng.

---

## 17. Phân quyền người dùng

Các vai trò đề xuất:

### Super Admin

- Quản lý toàn bộ hệ thống.
- Tạo/sửa/xóa khóa học.
- Tạo/sửa landing page.
- Cấu hình thanh toán.
- Xem toàn bộ báo cáo.
- Quản lý user.

### Admin

- Quản lý khóa học.
- Quản lý landing page.
- Quản lý đơn hàng.
- Xem báo cáo.

### Marketing

- Tạo landing page.
- Sửa nội dung landing page.
- Xem tracking và báo cáo landing page.
- Không được sửa thanh toán.

### Sale/CSKH

- Xem khách hàng.
- Xem đơn hàng.
- Ghi chú chăm sóc.
- Cập nhật trạng thái tư vấn.
- Không được sửa landing page/code.

### Kế toán

- Xem đơn hàng.
- Xác nhận thanh toán thủ công.
- Đối soát giao dịch.
- Xem doanh thu.

### Affiliate/CTV nếu có

- Xem link giới thiệu.
- Xem đơn hàng giới thiệu.
- Xem hoa hồng.
- Gửi yêu cầu rút tiền.

---

## 18. Cấu trúc database đề xuất

### Bảng `users`

Quản lý tài khoản đăng nhập admin/sale/marketing/kế toán.

Trường chính:

- `id`
- `name`
- `email`
- `password`
- `role`
- `status`
- `created_at`
- `updated_at`

---

### Bảng `courses`

Quản lý khóa học/sản phẩm.

Trường chính:

- `id`
- `name`
- `code`
- `slug`
- `product_type`
- `description`
- `price`
- `sale_price`
- `status`
- `thumbnail`
- `zalo_group_url`
- `support_phone`
- `thank_you_title`
- `thank_you_pending_message`
- `thank_you_success_message`
- `created_at`
- `updated_at`

---

### Bảng `landing_pages`

Quản lý landing page.

Trường chính:

- `id`
- `course_id`
- `offer_id`
- `title`
- `slug`
- `status`
- `render_type`
- `head_code`
- `html_content`
- `custom_css`
- `custom_js`
- `body_end_code`
- `cta_label`
- `cta_action_type`
- `product_type`
- `checkout_type`
- `is_course_checkout`
- `seo_title`
- `seo_description`
- `thumbnail`
- `tracking_codes`
- `settings`
- `published_at`
- `created_by`
- `updated_by`
- `created_at`
- `updated_at`

---

### Bảng `customers`

Quản lý khách hàng.

Trường chính:

- `id`
- `name`
- `phone`
- `email`
- `source`
- `first_landing_page_id`
- `status`
- `total_spent`
- `note`
- `sale_id`
- `created_at`
- `updated_at`

---

### Bảng `orders`

Quản lý đơn hàng.

Trường chính:

- `id`
- `order_code`
- `customer_id`
- `course_id`
- `landing_page_id`
- `offer_id`
- `product_type`
- `checkout_type`
- `amount`
- `discount_amount`
- `final_amount`
- `status`
- `payment_status`
- `payment_method`
- `payment_content`
- `transaction_id`
- `source`
- `utm_source`
- `utm_medium`
- `utm_campaign`
- `affiliate_id`
- `metadata`
- `paid_at`
- `created_at`
- `updated_at`

---

### Bảng `landing_page_visits`

Lưu lượt truy cập landing page.

Trường chính:

- `id`
- `landing_page_id`
- `ip_address`
- `user_agent`
- `referrer`
- `utm_source`
- `utm_medium`
- `utm_campaign`
- `utm_content`
- `utm_term`
- `affiliate_ref`
- `visited_at`
- `created_at`
- `updated_at`

---

### Bảng `checkout_sessions`

Lưu phiên checkout.

Trường chính:

- `id`
- `session_code`
- `landing_page_id`
- `course_id`
- `customer_id`
- `order_id`
- `product_type`
- `checkout_type`
- `status`
- `ip_address`
- `user_agent`
- `utm_source`
- `utm_medium`
- `utm_campaign`
- `affiliate_ref`
- `created_at`
- `updated_at`

---

### Bảng `payment_transactions`

Lưu giao dịch thanh toán.

Trường chính:

- `id`
- `order_id`
- `gateway`
- `transaction_code`
- `amount`
- `content`
- `status`
- `raw_payload`
- `received_at`
- `created_at`
- `updated_at`

---

### Bảng `email_logs`

Lưu lịch sử email.

Trường chính:

- `id`
- `customer_id`
- `order_id`
- `email`
- `subject`
- `template_key`
- `status`
- `sent_at`
- `error_message`
- `created_at`
- `updated_at`

---

## 19. Route Laravel đề xuất

### Admin routes

- `GET /admin`
- `GET /admin/courses`
- `GET /admin/courses/create`
- `POST /admin/courses`
- `GET /admin/courses/{id}/edit`
- `PUT /admin/courses/{id}`

- `GET /admin/landing-pages`
- `GET /admin/landing-pages/create`
- `POST /admin/landing-pages`
- `GET /admin/landing-pages/{id}/edit`
- `PUT /admin/landing-pages/{id}`
- `POST /admin/landing-pages/{id}/publish`
- `POST /admin/landing-pages/{id}/unpublish`
- `GET /admin/landing-pages/{id}/preview`

- `GET /admin/customers`
- `GET /admin/orders`
- `GET /admin/payments`
- `GET /admin/reports`

### Public routes

- `GET /{slug}`
- `GET /checkout/{landing_slug}`
- `POST /checkout/{landing_slug}/submit`
- `GET /checkout/order/{order_code}`
- `GET /thank-you/{order_code}`

### Webhook routes

- `POST /api/webhooks/sepay`
- `POST /api/webhooks/payos`
- `POST /api/webhooks/vnpay`

Route `/{slug}` phải đặt cuối cùng để không nuốt các route hệ thống.

---

## 20. Bảo mật hệ thống

Vì hệ thống cho phép dán HTML/CSS/JS, cần làm rõ quyền hạn.

Chỉ Super Admin/Admin/Marketing Manager được dán code.

Sale/CTV không được dán JavaScript.

Các yêu cầu bảo mật:

- Validate slug.
- Chặn route nguy hiểm.
- Webhook phải có token hoặc chữ ký xác thực.
- Checkout form cần chống spam.
- Rate limit theo IP.
- Có log hành động admin.
- Có preview trước khi publish.
- Không cho người không có quyền sửa code.
- Backup database định kỳ.
- Mã hóa thông tin nhạy cảm nếu cần.
- Bảo vệ CSRF cho form nội bộ.
- Không để route public truy cập admin data.

---

## 21. MVP nên làm trước

Để xây nhanh và dùng được thật, bản đầu tiên nên có:

- Quản lý khóa học.
- Quản lý landing page.
- Dán HTML/CSS/JS.
- Gắn slug public.
- Render landing page tại `domain.vn/{slug}`.
- CTA sang checkout.
- Trang checkout dùng chung.
- Tạo khách hàng.
- Tạo đơn hàng pending.
- Hiển thị QR/thông tin thanh toán.
- Webhook SePay cập nhật thanh toán.
- Trang cảm ơn dùng chung.
- Gửi email xác nhận cơ bản.
- Dashboard cơ bản: lượt xem, đơn hàng, doanh thu.

Chưa cần làm ngay:

- Kéo thả landing page.
- Form builder phức tạp.
- A/B testing.
- Affiliate nhiều tầng.
- Automation email nâng cao.
- CRM sale pipeline phức tạp.
- App mobile.
- Hệ thống học online LMS.

---

## 22. User Story cho đội kỹ thuật

### User Story 1: Quản lý khóa học

Là Admin, tôi muốn tạo khóa học với tên, giá, mô tả, loại sản phẩm và nội dung cảm ơn, để dùng khóa học đó gắn vào landing page và checkout.

Điều kiện hoàn thành:

- Tạo được khóa học.
- Sửa được khóa học.
- Khóa học có trạng thái active/inactive.
- Khóa học có product type.
- Khóa học có giá bán.

---

### User Story 2: Tạo landing page

Là Admin, tôi muốn tạo landing page và gắn path riêng, để landing page chạy trên domain chính.

Điều kiện hoàn thành:

- Nhập được title.
- Nhập được slug.
- Slug được validate.
- Gắn được khóa học.
- Lưu được trạng thái nháp.
- Publish được.
- Landing page public được tại `domain.vn/{slug}`.

---

### User Story 3: Dán HTML/CSS/JS

Là Admin, tôi muốn dán HTML/CSS/JS vào CRM, để tạo landing page như Webcake.

Điều kiện hoàn thành:

- Có ô nhập Head Code.
- Có ô nhập Custom CSS.
- Có ô nhập HTML Body.
- Có ô nhập Custom JS.
- Render đúng trên public URL.
- Không ảnh hưởng giao diện admin.

---

### User Story 4: CTA sang checkout

Là khách hàng, khi bấm nút CTA trên landing page, tôi muốn được chuyển sang trang thanh toán đúng khóa học.

Điều kiện hoàn thành:

- CTA trỏ đúng `/checkout/{landing_slug}`.
- Checkout nhận đúng landing page.
- Checkout nhận đúng khóa học.
- Checkout hiển thị đúng giá.
- Checkout hiển thị đúng thông tin đăng ký.

---

### User Story 5: Tạo đơn hàng

Là hệ thống, khi khách gửi thông tin checkout, tôi muốn tạo customer và order pending.

Điều kiện hoàn thành:

- Tạo hoặc cập nhật customer.
- Tạo order pending.
- Order có mã đơn hàng.
- Order có course ID.
- Order có landing page ID.
- Order có product type.
- Order có số tiền đúng.

---

### User Story 6: Thanh toán tự động

Là hệ thống, khi cổng thanh toán gửi webhook, tôi muốn tự đối soát và cập nhật đơn hàng.

Điều kiện hoàn thành:

- Nhận webhook thành công.
- Xác thực webhook hợp lệ.
- Tìm được order theo mã đơn.
- Kiểm tra đúng số tiền.
- Cập nhật order thành paid/success.
- Lưu transaction.
- Gửi email xác nhận.

---

### User Story 7: Trang cảm ơn

Là khách hàng, sau khi đăng ký/thanh toán, tôi muốn xem trang cảm ơn đúng với khóa học mình đã mua.

Điều kiện hoàn thành:

- Trang cảm ơn chạy theo `/thank-you/{order_code}`.
- Hiển thị đúng tên khóa học.
- Nếu chưa thanh toán, hiển thị hướng dẫn thanh toán.
- Nếu đã thanh toán, hiển thị thông tin tham gia khóa học.
- Nội dung cảm ơn lấy theo cấu hình khóa học.

---

## 23. Kết luận

Hệ thống CRM cần xây từ đầu theo hướng:

**Course/Product Management + Landing Page Builder + Checkout + Payment + Order CRM + Email + Report**

Bản đầu tiên nên tập trung vào “bán được hàng, ghi nhận được đơn, đối soát được tiền” trước.

Không cần làm quá nhiều tính năng phức tạp ngay từ đầu.

MVP quan trọng nhất gồm 5 năng lực:

1. Tạo khóa học.
2. Tạo landing page gắn path.
3. CTA sang checkout.
4. Tạo đơn hàng và thanh toán.
5. Trang cảm ơn + email xác nhận.

Sau khi hệ thống vận hành ổn, mới mở rộng thêm:

- Affiliate
- Automation email
- Template builder
- A/B testing
- Sale pipeline
- LMS học online
- Dashboard nâng cao

Nói đơn giản: đây sẽ là một hệ thống **All-in-one CRM in-house** giúp đơn vị sở hữu toàn bộ dữ liệu khách hàng, landing page, đơn hàng, thanh toán và báo cáo — thay vì phải rải rác ở Webcake, Google Sheet, ngân hàng, email và nhiều công cụ khác.

# ĐẶC TẢ HỆ THỐNG EMAIL MARKETING TÍCH HỢP BREVO API

Tài liệu này đặc tả chi tiết kiến trúc, cấu trúc cơ sở dữ liệu, các luồng nghiệp vụ và tích hợp Brevo API cho phân hệ **Email Marketing** trong hệ thống CRM của Thiên Ứng Đạo.

---

## 1. Mục tiêu Phân hệ

Hệ thống cho phép người quản trị:
1. **Gửi Email tự động (Auto-responders):** Gửi email phản hồi ngay lập tức dựa trên trạng thái đơn hàng:
   * **Chưa thanh toán (Unpaid / Registration):** Hướng dẫn thanh toán kèm mã QR VietQR.
   * **Đã thanh toán (Paid / Success):** Gửi thư cảm ơn, link nhóm học tập Zalo và tài liệu học.
2. **Lên lịch gửi Chiến dịch (Scheduled Campaigns):** Hẹn ngày, giờ cụ thể để gửi email đồng loạt cho tệp khách hàng.
3. **Phân loại tệp khách hàng gửi (Targeting & Segmentation):** Lọc danh sách khách hàng nhận email dựa trên các tiêu chí:
   * Thuộc Landing Page nào.
   * Đăng ký Khóa học nào.
   * Trạng thái thanh toán (Đã thanh toán | Chưa thanh toán | Tất cả).
4. **Tích hợp Brevo API:** Sử dụng API của Brevo để gửi và ghi nhận trạng thái email.

---

## 2. Thiết kế Cơ sở dữ liệu (Database Schema)

Để lưu trữ các cấu hình chiến dịch, lịch hẹn gửi và các trigger tự động, cần bổ sung 3 bảng sau:

### Bảng 1: `course_email_triggers` (Cấu hình Email tự động theo Khóa học)
*Lưu trữ tiêu đề và nội dung email tự động gửi khi khách hàng đăng ký hoặc thanh toán thành công theo từng khóa học.*

| Tên trường | Kiểu dữ liệu | Mô tả |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Khóa chính tự tăng |
| `course_id` | BigInt (FK) | Liên kết với bảng `courses.id` |
| `trigger_type` | String | Loại sự kiện trigger: `registration` (chưa thanh toán) \| `payment_success` (đã thanh toán) |
| `email_subject` | String | Tiêu đề thư (hỗ trợ biến động ví dụ: `{{ customer_name }}`) |
| `email_body_html` | LongText | Nội dung thư dạng HTML (Hỗ trợ trình biên soạn WYSIWYG) |
| `is_active` | Boolean | Trạng thái kích hoạt (0: Tắt, 1: Bật) |
| `created_at` | Timestamp | Thời gian tạo |
| `updated_at` | Timestamp | Thời gian cập nhật |

---

### Bảng 2: `email_campaigns` (Chiến dịch gửi Email hàng loạt)
*Lưu trữ cấu hình chiến dịch gửi email hàng loạt theo lịch hẹn.*

| Tên trường | Kiểu dữ liệu | Mô tả |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Khóa chính tự tăng |
| `name` | String | Tên chiến dịch (để quản lý nội bộ) |
| `subject` | String | Tiêu đề thư gửi khách hàng |
| `body_html` | LongText | Nội dung thư dạng HTML |
| `target_filters` | JSON | Bộ lọc tệp khách hàng nhận tin (Xem chi tiết cấu trúc ở dưới) |
| `scheduled_at` | DateTime | Hẹn ngày/giờ gửi thư |
| `status` | String | Trạng thái chiến dịch: `draft`, `scheduled`, `sending`, `sent`, `failed` |
| `sent_at` | DateTime | Thời điểm thực tế đã hoàn thành gửi tin |
| `total_sent` | Integer | Tổng số email đã gửi đi |
| `created_at` | Timestamp | Thời gian tạo |
| `updated_at` | Timestamp | Thời gian cập nhật |

*Cấu trúc trường `target_filters` dạng JSON:*
```json
{
  "course_ids": [1, 2], 
  "landing_page_ids": [3, 5],
  "payment_status": "paid" // paid (đã thanh toán), pending (chưa thanh toán), all (tất cả)
}
```

---

## 3. Luồng nghiệp vụ chi tiết

### 3.1. Thiết lập Email tự động (Auto-responders)
1. Trong Admin panel, tại giao diện quản lý Khóa học hoặc trang cấu hình Email riêng, Admin thiết lập 2 mẫu email cho mỗi khóa học tương ứng với 2 trạng thái: `Thanh toán` & `Chưa thanh toán`.
2. Khi khách hàng submit form đăng ký:
   * Hệ thống tạo đơn hàng trạng thái `pending`.
   * Hệ thống tìm trong `course_email_triggers` bản ghi ứng với `course_id` và `trigger_type = 'registration'`.
   * Gửi email này ngay lập tức qua Brevo SMTP/API (sử dụng hàng đợi Laravel Queue để chạy ngầm).
3. Khi SePay gửi webhook báo thanh toán thành công:
   * Trạng thái đơn hàng đổi sang `paid`.
   * Hệ thống tìm bản ghi ứng với `course_id` và `trigger_type = 'payment_success'`.
   * Gửi email kích hoạt/cảm ơn ngay qua hàng đợi Laravel Queue.

---

### 3.2. Lập lịch chiến dịch gửi thư (Scheduled Campaigns)
1. **Bước 1: Thiết lập chiến dịch**
   Admin vào màn hình tạo Chiến dịch mới:
   * Điền Tên chiến dịch, Tiêu đề Email, soạn nội dung HTML.
   * Lọc tệp khách hàng: Chọn các Khóa học liên quan, các Landing Page nguồn, và trạng thái đơn hàng của khách hàng nhận tin.
   * Chọn thời gian gửi: Chọn Ngày và Giờ (ví dụ: `2026-06-15 09:00:00`). Nhấn lưu -> Trạng thái chiến dịch là `scheduled`.
2. **Bước 2: Cơ chế kích hoạt gửi tin bằng Cronjob**
   Sử dụng hệ thống lập lịch tự động của Laravel (Scheduler) chạy định kỳ mỗi phút:
   * **Lệnh chạy:** `php artisan email:send-scheduled-campaigns`
   * **Logic xử lý:**
     1. Tìm các chiến dịch trong bảng `email_campaigns` có `status = 'scheduled'` và `scheduled_at <= now()`.
     2. Đổi trạng thái sang `sending` để tránh trùng lặp.
     3. Đọc dữ liệu `target_filters` để truy vấn lọc danh sách khách hàng từ Database CRM:
        ```php
        $query = Customer::query();
        
        if (!empty($filters['course_ids'])) {
            $query->whereHas('orders', function($q) use ($filters) {
                $q->whereIn('course_id', $filters['course_ids']);
            });
        }
        if (!empty($filters['landing_page_ids'])) {
            $query->whereHas('orders', function($q) use ($filters) {
                $q->whereIn('landing_page_id', $filters['landing_page_ids']);
            });
        }
        if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all') {
            $query->whereHas('orders', function($q) use ($filters) {
                $q->where('status', $filters['payment_status']);
            });
        }
        $customers = $query->get();
        ```
     4. Với mỗi khách hàng tìm thấy, đẩy một Job vào Queue gửi tin (`SendCampaignEmailJob`).
     5. Cập nhật trạng thái chiến dịch thành `sent` và lưu `sent_at = now()`, `total_sent = count($customers)`.

---

## 4. Tích hợp Brevo API

Dự án sẽ sử dụng **Brevo Transactional Email API** (`POST https://api.brevo.com/v3/smtp/email`) để gửi tất cả email.
*Lý do:* Sử dụng API Transactional giúp gửi thư tức thì tới tệp khách hàng động được lọc theo thời gian thực từ CRM (có cá nhân hóa tên, thông tin tài khoản, nội dung riêng) mà không cần phải thực hiện đồng bộ danh sách khách hàng lên server của Brevo trước đó.

### Payload chi tiết gửi qua Brevo API

```json
POST https://api.brevo.com/v3/smtp/email
Headers:
  api-key: {BREVO_API_KEY}
  Content-Type: application/json
  Accept: application/json

Body:
{
  "sender": {
    "name": "Thiên Ứng Đạo",
    "email": "cskh@thienungdao.vn"
  },
  "to": [
    {
      "email": "khachhang@example.com",
      "name": "Nguyễn Văn A"
    }
  ],
  "subject": "[Thiên Ứng Đạo] Hướng dẫn kích hoạt khóa học",
  "htmlContent": "<html><body>Chào <strong>Nguyễn Văn A</strong>, ...</body></html>",
  "tags": ["Campaign-ID-12"]
}
```

*Trong đó:*
* `htmlContent`: Nội dung HTML được lấy từ chiến dịch hoặc trigger, hệ thống CRM tự thay thế các placeholder động như `{{ customer_name }}` thành tên thật của khách hàng trước khi đẩy qua API.
* `tags`: Thẻ tag chứa ID của chiến dịch để sau này bạn có thể lọc thống kê tỉ lệ mở/click trên Dashboard của Brevo.

---

## 5. Thiết kế Giao diện đề xuất (UI Wireframe)

### 5.1. Màn hình cấu hình Email Tự động (Trạng thái Thanh toán | Chưa thanh toán)
* Cho phép chọn Khóa học để áp dụng mẫu email.
* Có 2 tab cấu hình song song:
  * **Tab 1: Email khi Đăng ký mới (Chưa thanh toán):** Cho phép soạn tiêu đề và nội dung hướng dẫn chuyển khoản. Hỗ trợ chèn các thẻ động: `{ho_ten}`, `{so_dien_thoai}`, `{ten_khoa_hoc}`, `{so_tien_can_thanh_toan}`, `{ma_qr_vietqr}`.
  * **Tab 2: Email khi Đã Thanh Toán:** Soạn thư cảm ơn, chèn thẻ động `{ho_ten}`, `{link_nhom_zalo}`, `{huong_dan_hoc_zoom}`.

### 5.2. Màn hình tạo Chiến dịch Email Marketing
* **Thông tin chung:** Tên chiến dịch, Tiêu đề Email.
* **Bộ lọc khách hàng (Targeting filter):**
  * Dropdown chọn nhiều (Multi-select) Khóa học.
  * Dropdown chọn nhiều Landing Page nguồn.
  * Dropdown chọn trạng thái: *Tất cả*, *Đã thanh toán (Paid)*, *Chưa thanh toán (Pending)*.
* **Nội dung Email:** Trình soạn thảo văn bản phong phú (WYSIWYG Editor) để thiết kế giao diện HTML thư.
* **Thời gian gửi:**
  * Chọn: *Gửi ngay* hoặc *Hẹn giờ gửi*.
  * Nếu chọn *Hẹn giờ gửi*, hiển thị input nhập ngày giờ cụ thể (`Y-m-d H:i`).

---

## 6. Phân tích & Thống kê Chiến dịch (Campaign Analytics)

Để đo lường hiệu quả của từng chiến dịch Email Marketing, hệ thống cần ghi nhận và hiển thị các số liệu thống kê thời gian thực từ Brevo bao gồm:
* **Số lượng mail gửi (Sent / Delivered)**
* **Tỉ lệ mở (Open rate)**
* **Tỉ lệ click (Click rate)**
* **Tỉ lệ bỏ theo dõi (Unsubscribe rate)**
* **Tỉ lệ email lỗi (Bounce rate)**

Hệ thống áp dụng cơ chế đồng bộ **Song song (Hybrid)** gồm:
1. **Webhook Đẩy Realtime từ Brevo (Khuyên dùng)**: Nhận sự kiện thời gian thực khi khách hàng tương tác với email để cập nhật Database tức thời.
2. **API Kéo Chủ động (Active Sync API)**: Cung cấp nút bấm đồng bộ lại thủ công khi admin cần cập nhật số liệu đối soát chính xác nhất từ server của Brevo.

---

### 6.1. Thiết kế bảng bổ sung để lưu trữ chỉ số
Cập nhật bảng `email_campaigns` thêm các cột chỉ số:
* `total_delivered` (Integer) - Tổng số email gửi đến thành công.
* `total_opened` (Integer) - Tổng số lượt mở email (unique).
* `total_clicked` (Integer) - Tổng số lượt bấm vào các link trong email (unique).
* `total_unsubscribed` (Integer) - Tổng số người bấm từ chối nhận email (bỏ theo dõi).
* `total_bounced` (Integer) - Tổng số email bị trả lại (lỗi hòm thư không tồn tại hoặc đầy).

Và bảng ghi nhật ký chi tiết từng email `email_logs`:
* `id` (BigInt PK)
* `campaign_id` (BigInt FK)
* `customer_id` (BigInt FK)
* `email` (String)
* `message_id` (String) - ID tin nhắn phản hồi từ Brevo API để đối soát.
* `status` (String) - Trạng thái: `sent`, `delivered`, `opened`, `clicked`, `unsubscribed`, `bounced`.
* `updated_at` (Timestamp)

---

### 6.2. Cơ chế 1: Webhook Realtime từ Brevo
* **Đăng ký Webhook trên Brevo**: Admin cấu hình URL Webhook hướng về CRM:
  `POST https://yourdomain.vn/api/webhooks/brevo`
* **Cấu hình trên Laravel**: Đưa route này vào danh sách ngoại lệ CSRF trong [bootstrap/app.php](file:///e:/Ph%E1%BA%A7n%20m%E1%BB%81m%20TUD/crm-sale-page/bootstrap/app.php).
* **Xử lý sự kiện từ Brevo**:
  * Khi người dùng tương tác, Brevo POST payload JSON về CRM:
    ```json
    {
      "event": "opened",
      "email": "khachhang@example.com",
      "message-id": "<202606071000.1234567@relay.domain.com>",
      "ts_event": 1749290700
    }
    ```
  * **Logic xử lý của CRM**:
    1. Tìm bản ghi tương ứng trong bảng `email_logs` dựa theo `message-id` và `email`.
    2. Cập nhật `status` của dòng đó thành trạng thái sự kiện nhận được (ví dụ: `opened`).
    3. Tìm Campaign liên quan thông qua `campaign_id` từ log.
    4. Tăng các cột chỉ số tổng hợp tương ứng trong bảng `email_campaigns` lên 1 đơn vị:
       * `event = 'opened'` -> tăng `total_opened`
       * `event = 'click'` -> tăng `total_clicked`
       * `event = 'unsubscribe'` -> tăng `total_unsubscribed` và đổi trạng thái khách hàng trong CRM thành ngưng nhận tin.
       * `event = 'hard_bounce' / 'soft_bounce'` -> tăng `total_bounced`.

---

### 6.3. Cơ chế 2: Chủ động Đồng bộ qua API (Active API Sync)
Tại trang chi tiết chiến dịch, hệ thống cung cấp nút bấm **"Đồng bộ chỉ số"**.
* Khi click, backend CRM sẽ gọi API của Brevo:
  `GET https://api.brevo.com/v3/emailCampaigns/{brevo_campaign_id}?statistics=globalStats`
* **Response payload từ Brevo:**
  ```json
  {
    "id": 12,
    "status": "sent",
    "statistics": {
      "globalStats": {
        "sent": 1000,
        "delivered": 980,
        "uniqueOpened": 450,
        "uniqueClicked": 120,
        "unsubscriptions": 5,
        "hardBounces": 15
      }
    }
  }
  ```
* CRM phân tích dữ liệu và ghi đè trực tiếp các chỉ số tổng hợp trong bảng `email_campaigns`:
  * `total_sent = 1000`
  * `total_delivered = 980`
  * `total_opened = 450`
  * `total_clicked = 120`
  * `total_unsubscribed = 5`
  * `total_bounced = 15`
  * Tính toán tỉ lệ phần trăm trực tiếp trên giao diện:
    * **Tỉ lệ Mở (Open Rate)** = `(total_opened / total_delivered) * 100%` (Ví dụ: 45.9%)
    * **Tỉ lệ Click (Click Rate)** = `(total_clicked / total_delivered) * 100%` (Ví dụ: 12.2%)
    * **Tỉ lệ Bỏ theo dõi (Unsubscribe Rate)** = `(total_unsubscribed / total_delivered) * 100%` (Ví dụ: 0.5%)

---

### 6.4. Báo cáo & Thống kê Chiến dịch trên Giao diện CRM

Để người quản trị có thể trực tiếp theo dõi hiệu quả mà không cần đăng nhập vào Brevo, CRM sẽ xây dựng một trang Dashboard báo cáo riêng cho từng chiến dịch được tạo trên CRM.

#### 1. Luồng tổng hợp dữ liệu trên CRM
Tất cả các số liệu thống kê được tính toán nội bộ trong hệ thống CRM dựa trên dữ liệu cập nhật từ bảng `email_logs` (thông qua Webhook). Điều này giúp hệ thống tự chủ số liệu cho cả 2 loại email:
* **Chiến dịch hàng loạt (Scheduled Campaigns)**: Nhóm theo `campaign_id` của bảng `email_campaigns`.
* **Email tự động (Auto-responders)**: Nhóm theo `course_id` và `trigger_type` của bảng `course_email_triggers` (giúp thống kê tỷ lệ mở/click của email hướng dẫn thanh toán hoặc email cảm ơn của từng khóa học).

#### 2. Các chỉ số hiển thị trên Dashboard CRM
Tại giao diện chi tiết của một chiến dịch hoặc báo cáo tự động, CRM hiển thị các thông tin trực quan:

* **Biểu đồ phễu chuyển đổi (Funnel Chart)**:
  * **Tổng số khách hàng mục tiêu** (Targeted) -> **Đã gửi** (Sent) -> **Gửi thành công** (Delivered) -> **Đã mở** (Opened) -> **Đã click** (Clicked) -> **Đã mua hàng** (Converted - nếu là chiến dịch bán hàng).
* **Bảng chỉ số chi tiết**:
  * **Tỉ lệ gửi thành công**: `(Delivered / Sent) * 100%`
  * **Tỉ lệ Mở (Open Rate)**: `(Unique Opened / Delivered) * 100%`
  * **Tỉ lệ Click (Click Rate)**: `(Unique Clicked / Delivered) * 100%`
  * **Tỉ lệ Bỏ theo dõi (Unsubscribe Rate)**: `(Unsubscribed / Delivered) * 100%`
  * **Tỉ lệ Email lỗi (Bounce Rate)**: `(Bounced / Sent) * 100%`
* **Danh sách chi tiết khách hàng tương tác**:
  * Danh sách những khách hàng đã mở thư (Hiển thị rõ Họ tên, Số điện thoại, Email, Số lần mở, Thời gian mở lần đầu, Thời gian mở gần nhất).
  * Danh sách những khách hàng đã bấm vào link trong email (Hiển thị chi tiết link nào được bấm, Thời gian bấm).
  * Danh sách những khách hàng bị lỗi email (để nhân viên chăm sóc khách hàng có thể liên hệ qua số điện thoại hỗ trợ hoặc Zalo sửa lại email đúng).

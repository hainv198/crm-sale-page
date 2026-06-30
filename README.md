<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20svg/2%20line/3%20logo-lockup-rgb-medium.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Trạng thái Build"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Tổng lượt tải xuống"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Phiên bản ổn định mới nhất"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="Giấy phép"></a>
</p>

## Giới thiệu về Laravel

Laravel là một khung phát triển ứng dụng web (web application framework) có cú pháp diễn đạt rõ ràng và trang nhã. Chúng tôi tin rằng quá trình phát triển phải là một trải nghiệm thú vị và sáng tạo để mang lại sự hoàn thiện thực sự. Laravel cố gắng giảm bớt khó khăn trong quá trình phát triển bằng cách đơn giản hóa các tác vụ phổ biến được sử dụng trong nhiều dự án web, chẳng hạn như:

- [Hệ thống định tuyến nhanh chóng và đơn giản](https://laravel.com/docs/routing).
- [Bộ chứa chèn phụ thuộc (dependency injection container) mạnh mẽ](https://laravel.com/docs/container).
- [Nhiều trình lưu trữ cho phiên làm việc (session) và bộ nhớ đệm (cache)](https://laravel.com/docs/session).
- [ORM cơ sở dữ liệu trực quan và diễn đạt mạnh mẽ](https://laravel.com/docs/eloquent).
- [Hệ thống di trú và gieo dữ liệu (migrations & seeding) không phụ thuộc cơ sở dữ liệu](https://laravel.com/docs/migrations).
- [Xử lý tác vụ nền mạnh mẽ (background job processing)](https://laravel.com/docs/queues).
- [Phát sóng sự kiện thời gian thực (real-time event broadcasting)](https://laravel.com/docs/broadcasting).

Laravel dễ tiếp cận, mạnh mẽ và cung cấp các công cụ cần thiết cho các ứng dụng lớn và bền vững.

## Học tập Laravel

Laravel có thư viện tài liệu hướng dẫn và video giảng dạy mạnh mẽ nhất trong số tất cả các khung phát triển ứng dụng web hiện đại, giúp bạn dễ dàng bắt đầu sử dụng.

Bạn cũng có thể thử nghiệm [Laravel Bootcamp](https://bootcamp.laravel.com), nơi bạn sẽ được hướng dẫn xây dựng một ứng dụng Laravel hiện đại từ đầu.

Nếu bạn không muốn đọc tài liệu, [Laracasts](https://laracasts.com) có thể giúp bạn. Laracasts chứa hàng ngàn video hướng dẫn về Laravel, PHP hiện đại, JavaScript và các công nghệ frontend. Đây là một tài nguyên tuyệt vời cho cả người mới bắt đầu và những nhà phát triển có kinh nghiệm muốn nâng cao kỹ năng của mình.

## Giấy phép

Khung phát triển Laravel là phần mềm mã nguồn mở được cấp phép theo [giấy phép MIT](https://opensource.org/licenses/MIT).

---

# 💻 Hướng Dẫn Cài Đặt Môi Trường Local & Triển Khai Deployment

Tài liệu này hướng dẫn cách thiết lập môi trường chạy thử dưới máy cá nhân (Local) và cách đưa lên hosting/VPS thực tế (Production).

---

## A. Thiết Lập Trên Môi Trường Local

Hệ thống được xây dựng trên nền tảng **Laravel 11** và yêu cầu **PHP >= 8.2** cùng cơ sở dữ liệu **MySQL >= 8.0**.

### 1. Cài đặt các gói phụ thuộc (Dependencies)
Mở cửa sổ dòng lệnh tại thư mục gốc của dự án và chạy:
```bash
# Cài đặt thư viện PHP
composer install

# Cài đặt thư viện Javascript/CSS
npm install
```

### 2. Cấu hình file môi trường `.env`
Nhân bản tệp tin `.env.example` thành `.env` và cấu hình các thông số kết nối cơ sở dữ liệu MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ten_database_cua_ban
DB_USERNAME=root
DB_PASSWORD=mat_khau_cua_ban
```

### 3. Tạo khoá ứng dụng và liên kết thư mục chứa file (Storage)
```bash
# Tạo mã khóa bảo mật cho ứng dụng
php artisan key:generate

# Tạo liên kết tượng trưng (Symlink) để hiển thị hình ảnh từ thư mục storage ra ngoài public
php artisan storage:link
```

### 4. Thiết lập dữ liệu ban đầu (Database Migration & Seeder)
```bash
# Chạy migration tạo cấu trúc bảng dữ liệu
php artisan migrate

# Nạp dữ liệu mẫu ban đầu (bao gồm tài khoản quản trị và các khóa học mẫu)
php artisan db:seed --class=NewProductsSeeder
```
*Tài khoản Admin mặc định tạo ra:*
*   Email: `test@example.com`
*   Quyền hạn: Super Admin (nhận mã OTP gửi qua email khi đăng nhập)

### 5. Khởi chạy ứng dụng
Chạy hai lệnh song song để mở server nội bộ và biên dịch giao diện:
```bash
# Lệnh 1: Khởi động server PHP local
php artisan serve

# Lệnh 2: Khởi động trình biên dịch giao diện (CSS/JS) thời gian thực
npm run dev
```
Truy cập trang chủ tại: **`http://localhost:8000`** và trang quản trị tại: **`http://localhost:8000/login`**.

---

## B. Hướng Dẫn Deploy Lên Hosting / VPS Thực Tế

Khi đưa website lên môi trường chạy thực tế (Production), hãy tuân thủ các bước cấu hình bảo mật sau:

### 1. Deploy lên VPS (Sử dụng Nginx hoặc Apache)
*   **Trỏ thư mục gốc (Root Directory):** Cấu hình Web Server (Nginx/Apache) trỏ thư mục gốc của domain vào thư mục `/public` của dự án, **không** trỏ vào thư mục cha.
*   **Phân quyền thư mục:** Đảm bảo thư mục `/storage` và `/bootstrap/cache` được cấp quyền ghi cho Web Server (thường là lệnh `chown -R www-data:www-data` hoặc `chmod -R 775`).

### 2. Deploy lên Shared Hosting (cPanel / DirectAdmin)
Nếu hosting của bạn không cho phép chỉnh sửa cấu hình Web Server trỏ về thư mục `/public`:
*   **Cách 1 (Khuyên dùng):** Tạo một liên kết hoặc chuyển hướng thư mục `public_html` của hosting trỏ về thư mục `/public` của code.
*   **Cách 2:** Tạo file `.htaccess` ngoài thư mục gốc để chuyển hướng toàn bộ request vào `/public`:
    ```apache
    <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteRule ^(.*)$ public/$1 [L]
    </IfModule>
    ```
*   **Tạo Symlink hình ảnh trên Hosting:** Nếu hosting không hỗ trợ giao diện dòng lệnh SSH để chạy `php artisan storage:link`, bạn có thể tạo một route phụ tạm thời trong file `routes/web.php` để kích hoạt:
    ```php
    Route::get('/run-link', function () {
        Artisan::call('storage:link');
        return 'Storage link created successfully!';
    });
    ```
    Truy cập `yourdomain.com/run-link` một lần duy nhất rồi xóa đoạn code này đi.

### 3. Cấu hình bảo mật file `.env` trên môi trường thực tế
Đảm bảo tắt chế độ Debug và đổi môi trường sang production:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 4. Tối ưu hiệu năng (Production Caching)
Mỗi lần cập nhật code trên Hosting/VPS, hãy chạy các lệnh sau để tối ưu hóa tốc độ tải trang:
```bash
# Lưu bộ nhớ đệm cấu hình ứng dụng
php artisan config:cache

# Lưu bộ nhớ đệm định tuyến URL
php artisan route:cache

# Lưu bộ nhớ đệm giao diện Blade view
php artisan view:cache

# Biên dịch tối ưu hóa tài nguyên frontend
npm run build
```

---

# 🚀 Hướng Dẫn Vận Hành Hệ Thống CRM Hainv

Dưới đây là phần bổ sung hướng dẫn cách sử dụng và cấu hình riêng cho dự án CRM Hainv.

---

## 1. Cấu Hình Hệ Thống (Settings)

Để cấu hình hệ thống, hãy truy cập trang quản trị tại: **`http://localhost:8000/admin/settings`**.

### 1.1. Cấu hình Email Marketing & OTP (Brevo API)
Hệ thống sử dụng cổng gửi email của **Brevo (Sendinblue)** để gửi OTP đăng nhập admin và thông báo tự động cho học viên.
*   **Brevo API Key:** Dán mã API key lấy từ tài khoản Brevo của bạn.
*   **Sender Email / Sender Name:** Email và Tên hiển thị người gửi (ví dụ: `cskh@yourdomain.com`).

### 1.2. Cổng Thanh Toán Tự Động & Bot Telegram Alert
*   **SePay Webhook Secret Key:** Nhập mã HMAC để nhận diện giao dịch chuyển khoản từ **SePay.vn**. Khi khách hàng quét mã VietQR và chuyển tiền khớp cú pháp đơn hàng, SePay sẽ gửi tín hiệu webhook để CRM tự động kích hoạt tài khoản học viên ngay lập tức.
*   **Telegram Bot Token & Chat ID:** Điền thông tin Bot Telegram để nhận thông báo tức thời mỗi khi có đơn hàng mới phát sinh hoặc có giao dịch chuyển khoản thành công.
*   **Thời gian chờ Giỏ Hàng Bỏ Dở:** Cấu hình thời gian (ví dụ: 30 phút) để hệ thống tự động gửi email nhắc nhở/thuyết phục khách hàng chưa hoàn tất thanh toán.

### 1.3. Cấu hình Chatbot AI & Trợ Lý CSKH
Hệ thống hỗ trợ 2 cơ chế Chatbot AI nổi trên giao diện:
1.  **AI Gemini:** Điền **Gemini API Key** (lấy từ Google AI Studio), chọn Model (khuyên dùng `gemini-2.5-flash` để phản hồi tức thì và miễn phí), và điền kịch bản prompt chỉ dẫn AI đóng vai, xưng hô, và tư vấn.
2.  **Dify AI Agent:** Cho phép tích hợp chatbot nâng cao từ **Dify.ai** bằng cách điền *Dify API Token*, *Dify Chatbot ID*, và *Base URL API*.

### 1.4. Cấu hình thông tin Giảng viên (CMS)
*   Truy cập **Cài đặt hệ thống** > tab **Thông tin Giảng viên** để thay đổi Tên giảng viên, chức danh, ảnh đại diện dạng chữ (Avatar text) và tiểu sử hiển thị động trên trang chi tiết khóa học.

---

## 2. Tạo & Thiết Kế Landing Page Tối Ưu Chuyển Đổi

Hệ thống cho phép bạn tạo không giới hạn Landing Page độc lập liên kết trực tiếp với các khóa học/sản phẩm để bán hàng. 

### 2.1. Nguyên tắc tổng quát kết nối
Landing **không** tự gửi đơn hàng. Nó không chứa `<form>`, `<input>`, hay lệnh `fetch`/AJAX. Nhiệm vụ của landing chỉ là **đánh dấu** các nút mua hàng bằng class + thuộc tính dữ liệu, để **script CRM (gắn ngoài)** nhận diện và xử lý chuyển hướng sang trang thanh toán.

Trách nhiệm chia như sau:

| Bên | Chịu trách nhiệm |
|---|---|
| **Landing** | Render nút mua đúng class `btn-checkout` + `href="#checkout"` + `data-package-index`. Không cuộn trang khi bấm nút này. |
| **CRM (script ngoài)** | Bắt sự kiện click trên các nút `.btn-checkout`, đọc `data-package-index`, dựng URL thanh toán và chuyển hướng. |

---

### 2.2. Hai loại nút trên landing page

#### A. Nút điều hướng (KHÔNG liên quan CRM)
Chỉ cuộn trang nội bộ. **CRM không được gắn xử lý vào nhóm này.**
*   *Hành vi:* Bấm `#hoc-phi` cuộn xuống bảng giá, `#noi-dung` cuộn xuống nội dung bài học.
*   *Dấu hiệu nhận biết:* `href` trỏ tới một `id` có thật trên trang (khác `#checkout`) và **không có** class `btn-checkout`.

#### B. Nút checkout (CRM tự động xử lý)
Chỉ có các nút trong section bảng giá (`#hoc-phi`). Đây là nhóm CRM cần hook.
*   **Dấu hiệu nhận biết bắt buộc (đủ 3 điều kiện):**
    1. Có class `btn-checkout`
    2. `href="#checkout"`
    3. Có thuộc tính `data-package-index="N"` (đếm từ 0)

---

### 2.3. HTML chính xác của các nút checkout mẫu
```html
<!-- Gói 1 — Trải Nghiệm (miễn phí) -->
<a href="#checkout" class="btn-ghost price-btn btn-checkout" data-package-index="0">Tham gia miễn phí</a>

<!-- Gói 2 — Đồng Hành (nổi bật) -->
<a href="#checkout" class="btn price-btn btn-checkout" data-package-index="1">Chọn gói này</a>

<!-- Gói 3 — Chuyển Hóa -->
<a href="#checkout" class="btn price-btn btn-checkout" data-package-index="2">Chọn gói này</a>
```

| Thuộc tính | Ý nghĩa | Ghi chú |
|---|---|---|
| `class="...btn-checkout"` | Nhãn để CRM nhận diện nút mua | Các class khác chỉ là trang trí, CRM bỏ qua |
| `href="#checkout"` | Link neo cố định, dùng chung cho mọi nút mua | KHÔNG đổi sang URL khác |
| `data-package-index="N"` | Vị trí gói trong CRM, **đếm từ 0** | Quyết định khách mua gói nào |

---

### 2.4. Logic có sẵn trong landing (đã viết, không cần sửa)
Landing đã có đoạn JS chặn cuộn trang đối với nút checkout, để "nhả" sự kiện cho CRM:
```js
document.querySelectorAll('a[href^="#"]').forEach(a => a.addEventListener('click', function(e){
  if (this.classList.contains('btn-checkout')) return;   // nút checkout: KHÔNG cuộn, để CRM xử lý
  const h = this.getAttribute('href');
  if (h === '#' || h === '#checkout') return;            // link #checkout rỗng: cũng không cuộn
  const t = document.querySelector(h);
  if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }  // còn lại: cuộn mượt
}));
```

---

### 2.5. Hướng dẫn CRM tự động xử lý (Link Rewriter)
CRM đã tích hợp sẵn script tự động ghi đè ở cuối trang để giữ tham số UTM:
```js
document.querySelectorAll('a.btn-checkout').forEach(btn => {
  btn.addEventListener('click', function(e){
    e.preventDefault(); // chặn nhảy tới #checkout
    const index = this.getAttribute('data-package-index');
    const slug  = 'ten-san-pham'; // slug sản phẩm của landing page
    window.location.href = `/checkout/${slug}?package_index=${index}`;
  });
});
```

### 2.6. Câu lệnh Prompt mẫu để AI tự viết Landing Page tương thích 100%
Khi sử dụng Claude, ChatGPT hoặc DeepSeek để viết giao diện Landing Page, hãy gửi kèm câu lệnh cấu hình này:
```text
Thiết kế cho tôi một Landing Page đẹp, hiện đại bằng HTML, CSS (Tailwind CDN) và JS.
Yêu cầu: Các nút kêu gọi hành động (CTA) / Đăng ký mua hàng ở bảng giá phải có:
- Class: "btn-checkout"
- Thuộc tính href: href="#checkout"
- Thuộc tính định danh gói: data-package-index="0" (tăng dần 0, 1, 2 cho mỗi gói)
Đoạn JS cuộn trang mượt (smooth scroll) của bạn phải chừa không can thiệp vào các link có class "btn-checkout".
```

---

---

## 3. Mở Rộng Hệ Thống & Quản Lý Đào Tạo

### 3.1. Thêm Khóa học / Sản phẩm số mới
1.  Truy cập **Nội dung & Khóa học** > **Danh sách khóa học** > Bấm **Thêm khóa học / Sản phẩm**.
2.  Thiết lập tên khóa học, mã học phần, mô tả, Zalo hỗ trợ và ảnh đại diện.
3.  **Tạo các phiên bản/Gói giá:** Ở tab Gói giá, bạn có thể tạo nhiều gói khác nhau (Ví dụ: Gói Tự học, Gói Chuyên sâu kèm coaching).

### 3.2. Cấu trúc chương học & Bài giảng
Mỗi khóa học có thể chia làm nhiều Chương học (Modules) và các Bài giảng (Lessons):
*   Hỗ trợ nhúng video bài giảng trực tiếp qua link YouTube, Vimeo, hoặc lưu trữ ngoài.
*   Học viên có thể tích chọn "Đã hoàn thành bài học" để hệ thống ghi nhận tiến độ học tập thực tế.

---

## 4. Các Hướng Dẫn Kỹ Thuật Khác

### 4.1. Đăng nhập một chạm (SSO Login)
Khi học viên mua hàng thành công, hệ thống gửi email kích hoạt tài khoản kèm một đường dẫn **SSO (Single Sign-On)** đặc biệt. Học viên chỉ cần click vào link này là được tự động đăng nhập thẳng vào lớp học mà không cần nhập mật khẩu, tối ưu hóa trải nghiệm người dùng.

### 4.2. Tích hợp Ads Conversion Tracking (Facebook Pixel, TikTok Pixel & GTM)
Hệ thống tích hợp sẵn các mã tracking trong tab **Ads Tracking & CAPI**.
*   Khi khách hàng thanh toán thành công, trang cảm ơn sẽ tự động đẩy sự kiện chuyển đổi `Purchase` (Facebook Pixel) và `CompletePayment` (TikTok Pixel) kèm giá trị đơn hàng thực tế về để bạn tối ưu quảng cáo Ads.

---

## 5. Tích Hợp Chức Năng Đánh Giá (Rating & Reviews)

Để gia tăng uy tín (Social Proof) cho các khóa học, bạn có thể tích hợp khối hiển thị đánh giá ⭐ của học viên ngoài Landing Page và trang chi tiết sản phẩm.

### 5.1. Cấu trúc Cơ sở dữ liệu (Database Schema gợi ý)
Nếu muốn quản lý Đánh giá trực tiếp trong trang Admin CRM, hãy tạo một bảng `course_reviews` bằng lệnh migration:
```php
Schema::create('course_reviews', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_id')->constrained()->onDelete('cascade');
    $table->foreignId('customer_id')->constrained()->onDelete('cascade');
    $table->integer('rating')->default(5); // Số sao từ 1 đến 5
    $table->text('comment')->nullable(); // Nội dung đánh giá
    $table->boolean('is_approved')->default(false); // Trạng thái duyệt của admin
    $table->timestamps();
});
```

### 5.2. Code HTML/JS Tích Hợp Form Đánh Giá 5 Sao (Alpine.js)
Dưới đây là khối code mẫu chuẩn Tailwind CSS và Alpine.js để nhúng form đánh giá tương tác trực quan vào trang chi tiết khóa học hoặc trong giao diện học viên:

```html
<div x-data="{ rating: 5, hoverRating: 0 }" class="bg-white dark:bg-gray-900 rounded-3xl p-6 border border-gray-200 dark:border-gray-800 space-y-4">
    <h3 class="font-extrabold text-gray-900 dark:text-white text-base">Gửi đánh giá của bạn</h3>
    
    <!-- Chọn số sao -->
    <div class="flex items-center gap-1.5">
        <template x-for="star in 5" :key="star">
            <button type="button" 
                @click="rating = star"
                @mouseover="hoverRating = star"
                @mouseleave="hoverRating = 0"
                class="text-2xl transition duration-150 focus:outline-none cursor-pointer">
                <span :class="(hoverRating || rating) >= star ? 'text-amber-400' : 'text-gray-300 dark:text-gray-700'">★</span>
            </button>
        </template>
        <span class="text-xs font-semibold text-gray-500 ml-2" x-text="rating + ' / 5 sao'"></span>
    </div>

    <!-- Ô nhập phản hồi -->
    <form action="/courses/{{ $course->id }}/review" method="POST" class="space-y-3">
        @csrf
        <input type="hidden" name="rating" :value="rating">
        <textarea name="comment" rows="3" placeholder="Chia sẻ trải nghiệm học tập của bạn về khóa học này..." class="w-full px-4 py-2 text-sm border border-gray-200 rounded-2xl outline-none focus:border-brand-500 dark:border-gray-800 dark:bg-gray-950 dark:text-white/90" required></textarea>
        
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-bold rounded-xl shadow transition">
                Gửi đánh giá
            </button>
        </div>
    </form>
</div>
```

### 5.3. Khối Hiển Thị Đánh Giá ngoài Landing Page (HTML mẫu)
Copy khối HTML này để thiết kế danh sách các thẻ đánh giá mượt mà cho Landing Page:
```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Thẻ đánh giá 1 -->
    <div class="bg-gray-900/40 border border-gray-800 rounded-3xl p-6 space-y-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-400 font-bold flex items-center justify-center">N</div>
            <div>
                <span class="block font-bold text-xs text-white">Nguyễn Văn Nam</span>
                <span class="block text-[10px] text-gray-500">Học viên khóa Web-Design</span>
            </div>
        </div>
        <div class="text-amber-400 text-xs">★★★★★</div>
        <p class="text-xs text-gray-400 font-light leading-relaxed">
            "Khóa học rất chi tiết và dễ hiểu. Tôi tự tay thiết kế được Landing Page bán hàng đầu tiên chỉ sau 3 ngày thực hành!"
        </p>
    </div>
    
    <!-- Thẻ đánh giá 2 -->
    <div class="bg-gray-900/40 border border-gray-800 rounded-3xl p-6 space-y-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-400 font-bold flex items-center justify-center">H</div>
            <div>
                <span class="block font-bold text-xs text-white">Trần Thị Hoa</span>
                <span class="block text-[10px] text-gray-500">Học viên khóa FB-Ads</span>
            </div>
        </div>
        <div class="text-amber-400 text-xs">★★★★★</div>
        <p class="text-xs text-gray-400 font-light leading-relaxed">
            "Tích hợp pixel và API chuyển đổi rất trực quan. Giúp tôi đo lường chính xác các chiến dịch quảng cáo Facebook đang chạy."
        </p>
    </div>
    </div>
</div>
```

---

## 6. Hướng Dẫn Đẩy Dự Án Lên GitHub & Lưu Ý Bảo Mật

### ⚠️ Lưu ý bảo mật cực kỳ quan trọng (Trước khi push)

1.  **Tuyệt đối KHÔNG push file `.env`:**
    *   File này chứa toàn bộ khóa bảo mật của bạn (App Key, Database Password, Brevo API Key, SePay Secret).
    *   Nếu để lộ trên GitHub (đặc biệt là repo Public), bot quét tự động sẽ đánh cắp các key này của bạn trong vòng vài giây.
    *   Đảm bảo file `.env` đã có tên trong file `.gitignore` ngoài thư mục gốc.
2.  **Đừng push thư mục `vendor/` và `node_modules/`:**
    *   Đây là các thư viện bên thứ ba và có dung lượng rất lớn. File `.gitignore` mặc định đã chặn các thư mục này. Chỉ cần push file `composer.json`, `composer.lock`, `package.json` và `package-lock.json` là đủ. Khi tải code về máy mới chỉ cần chạy `composer install` và `npm install` để cài lại.
3.  **Tệp tin lưu trữ tạm thời (`storage/`):**
    *   Không nên push các file log lỗi (`storage/logs/laravel.log`), file sessions hoặc ảnh tải lên thực tế của người dùng. Chỉ giữ lại cấu trúc thư mục của storage bằng các file `.gitignore` trống có sẵn.

---

### 💻 Các bước đẩy dự án lên GitHub

#### Bước 1: Tạo Repository mới trên GitHub
1.  Truy cập vào trang chủ [GitHub](https://github.com/) và đăng nhập tài khoản.
2.  Bấm nút **New** (hoặc dấu cộng ở góc trên bên phải > **New repository**).
3.  Đặt tên cho kho chứa (ví dụ: `cmr-sale-web`).
4.  Chọn chế độ:
    *   **Private (Khuyên dùng):** Chỉ một mình bạn hoặc người được bạn cấp quyền mới xem được code.
    *   **Public:** Ai cũng có thể xem và tải code (Cần đặc biệt chắc chắn không bị lộ thông tin nhạy cảm).
5.  Giữ nguyên các lựa chọn khác và bấm **Create repository**.
6.  Copy đường dẫn clone của repo (dạng: `https://github.com/username/cmr-sale-web.git`).

#### Bước 2: Chạy các lệnh Git tại máy Local
Mở cửa sổ dòng lệnh tại thư mục gốc của dự án (`e:/phan_mem_hainv/cmr-sale-web`) và chạy lần lượt các lệnh sau:

```bash
# 1. Khởi tạo Git trong thư mục dự án (nếu chưa khởi tạo)
git init

# 2. Kiểm tra trạng thái các file (đảm bảo không có .env trong danh sách)
git status

# 3. Thêm tất cả các file hợp lệ vào hàng đợi để chuẩn bị commit
git add .

# 4. Lưu trạng thái code hiện tại kèm ghi chú
git commit -m "feat: initial commit for crm sale web"

# 5. Tạo nhánh chính đặt tên là main
git branch -M main

# 6. Liên kết thư mục local với repo trên GitHub (Thay URL của bạn vào)
git remote add origin https://github.com/username/cmr-sale-web.git

# 7. Đẩy code lên GitHub
git push -u origin main
```

Từ các lần sau, mỗi khi sửa code xong và muốn đẩy tiếp lên GitHub, bạn chỉ cần chạy:
```bash
git add .
git commit -m "mô tả thay đổi ở đây"
git push
```


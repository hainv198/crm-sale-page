# Đặc tả: Cấu trúc nút & cơ chế Checkout của Landing Page

> Tài liệu này mô tả "hợp đồng giao tiếp" giữa **trang landing** và **hệ thống CRM**.
> Mục đích: để lập trình viên chỉnh logic code phía CRM khớp đúng với cấu trúc HTML của landing page.
> Áp dụng cho landing: `landing-san-pham.html` (và mọi landing cùng khung).

---

## 1. Nguyên tắc tổng quát

Landing **không** tự gửi đơn hàng. Nó không chứa `<form>`, `<input>`, hay lệnh `fetch`/AJAX.
Nhiệm vụ của landing chỉ là **đánh dấu** các nút mua hàng bằng class + thuộc tính dữ liệu, để
**script CRM (gắn ngoài)** nhận diện và xử lý chuyển hướng sang trang thanh toán.

Trách nhiệm chia như sau:

| Bên | Chịu trách nhiệm |
|---|---|
| **Landing** | Render nút mua đúng class `btn-checkout` + `href="#checkout"` + `data-package-index`. Không cuộn trang khi bấm nút này. |
| **CRM (script ngoài)** | Bắt sự kiện click trên các nút `.btn-checkout`, đọc `data-package-index`, dựng URL thanh toán và chuyển hướng. |

---

## 2. Hai loại nút trên landing

### 2.1. Nút điều hướng (KHÔNG liên quan CRM)

Chỉ cuộn trang nội bộ. **CRM không được gắn xử lý vào nhóm này.**

| href | class (tiêu biểu) | Hành vi |
|---|---|---|
| `#hoc-phi` | `btn`, `btn btn--gold`, `btn sticky-cta` | Cuộn xuống section bảng giá |
| `#noi-dung` | `btn-ghost` | Cuộn xuống section nội dung |

Dấu hiệu nhận biết: `href` trỏ tới một `id` có thật trên trang (khác `#checkout`) và **không có**
class `btn-checkout`.

### 2.2. Nút checkout (CRM xử lý)

Chỉ có các nút trong section bảng giá (`#hoc-phi`). Đây là nhóm CRM cần hook.

**Dấu hiệu nhận biết bắt buộc — cả 3 điều kiện:**
1. Có class `btn-checkout`
2. `href="#checkout"`
3. Có thuộc tính `data-package-index="N"`

---

## 3. HTML chính xác của các nút checkout mẫu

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
| `class="...btn-checkout"` | Nhãn để CRM nhận diện nút mua | Các class khác (`btn`, `btn-ghost`, `price-btn`) chỉ là trang trí, CRM bỏ qua |
| `href="#checkout"` | Link neo cố định, dùng chung cho mọi nút mua | KHÔNG đổi sang URL khác |
| `data-package-index="N"` | Vị trí gói trong CRM, **đếm từ 0** | Quyết định khách mua gói nào |

**Mapping gói ↔ index mẫu:**

| index | Gói |
|---|---|
| `0` | Gói 1 (Trải nghiệm/Tiêu chuẩn) |
| `1` | Gói 2 (Đồng hành/Chuyên sâu) |
| `2` | Gói 3 (Chuyển hóa/VIP) |

> ⚠️ `data-package-index` đếm từ 0 theo **thứ tự gói trong CRM**, không phải theo vị trí trái-phải
> một cách cố định. Mỗi sản phẩm/landing có thể có mapping riêng — luôn đối chiếu với danh sách gói
> thực tế trong CRM.

---

## 4. Logic có sẵn trong landing (đã viết, không cần sửa)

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

Điểm cần biết cho phía CRM:
- Khi khách bấm nút checkout, đoạn JS trên **không** gọi `preventDefault()` và **không** cuộn.
- Vì vậy CRM cần tự đăng ký listener riêng cho `.btn-checkout` (xem mục 5).
- If CRM muốn tự chặn hành vi mặc định (nhảy `#checkout`), CRM gọi `preventDefault()` trong listener của mình.

---

## 5. Việc CRM cần làm (gợi ý triển khai)

### 5.1. Hook bằng selector

```js
document.querySelectorAll('a.btn-checkout').forEach(btn => {
  btn.addEventListener('click', function(e){
    e.preventDefault();                                  // chặn nhảy tới #checkout
    const index = this.getAttribute('data-package-index');
    const slug  = 'ten-san-pham';                        // slug sản phẩm — cấu hình theo từng landing
    window.location.href =
      `/checkout/${slug}?package_index=${index}`;
  });
});
```

### 5.2. URL thanh toán kết quả

```
/checkout/ten-san-pham?package_index=0   → Gói 1
/checkout/ten-san-pham?package_index=1   → Gói 2
/checkout/ten-san-pham?package_index=2   → Gói 3
```

### 5.3. Lưu ý kỹ thuật

- **Chỉ** hook các phần tử `a.btn-checkout`. Tuyệt đối không hook chung mọi `a[href^="#"]`
  (sẽ bắt nhầm nút điều hướng `#hoc-phi`, `#noi-dung`).
- Script CRM nên chạy **sau** khi DOM sẵn sàng (đặt cuối `<body>` hoặc bọc trong `DOMContentLoaded`).
- Nếu CRM nạp nút động (chèn sau khi trang load), cân nhắc dùng event delegation:
  ```js
  document.addEventListener('click', e => {
    const btn = e.target.closest('a.btn-checkout');
    if (!btn) return;
    e.preventDefault();
    const index = btn.getAttribute('data-package-index');
    window.location.href = `/checkout/ten-san-pham?package_index=${index}`;
  });
  ```
- `slug` sản phẩm (`ten-san-pham`) nên để **cấu hình được**, vì mỗi landing là một sản phẩm khác.
  Có thể đặt thêm một thuộc tính trên thẻ chứa, ví dụ `<body data-product-slug="ten-san-pham">`,
  rồi đọc trong script CRM.

---

## 6. Checklist khớp landing ↔ CRM

- [ ] Mỗi gói có một nút `a.btn-checkout` với `data-package-index` đúng.
- [ ] `data-package-index` khớp đúng thứ tự gói trong CRM (đếm từ 0).
- [ ] Script CRM chỉ hook `a.btn-checkout`, không đụng nút điều hướng.
- [ ] URL sinh ra đúng dạng `…/checkout/<slug>?package_index=N`.
- [ ] Slug sản phẩm khớp với sản phẩm trong CRM.
- [ ] Test thực tế: rê chuột / bấm từng nút → tới đúng trang thanh toán của đúng gói.

---

## 7. Khi nào cần cập nhật tài liệu này

- Thêm/bớt gói → cập nhật bảng mapping ở mục 3 và 5.2.
- Đổi domain hoặc cấu trúc URL checkout → cập nhật mục 5.
- Đổi tên class nhận diện (`btn-checkout`) → cập nhật toàn bộ (không khuyến khích, vì sẽ phá khung chung).

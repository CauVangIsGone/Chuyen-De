# CauVang Bakery

## Về dự án
CauVang Bakery là dự án web đầu tay mà mình hoàn thiện trọn vẹn thời sinh viên, làm trong kỳ chuyên đề thực tập năm 2024. Sau gần 3 năm, mình quay lại để cải tiến nó cùng trợ lý AI (Claude): tổ chức lại code theo mô hình MVC gọn gàng, làm mới giao diện, thêm test, và giữ nguyên tinh thần của bản gốc. Đây vừa là kỷ niệm, vừa là cách để mình bắt nhịp lại với lập trình.

## Yêu cầu
- XAMPP với PHP 8.2 (`D:/xampp/php/php.exe`) và MySQL/MariaDB đang chạy (user `root`, không mật khẩu, chỉ dùng local).
- Không cần Composer hay framework.

## Cài đặt và chạy
1. Tạo file cấu hình rồi điền khóa thanh toán (file `.env` không được commit):
   ```
   Copy-Item .env.example .env
   ```
2. Tạo database `bakery` rồi nạp dữ liệu từ `db/bakery.sql` (qua phpMyAdmin hoặc `mysql`).
3. Chạy web:
   ```
   D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php
   ```
4. Mở http://localhost:8000. Trang quản trị ở http://localhost:8000/admin.

Tên database đọc từ biến môi trường `BAKERY_DB` (mặc định `bakery`); test và smoke dùng `bakery_test`.

## Kiểm tra
- Unit/integration test (không bao giờ đụng database `bakery`):
  ```
  D:/xampp/php/php.exe tests/run.php
  ```
  Lệnh này **xoá và tạo lại** database `bakery_test` từ `db/bakery.sql` mỗi lần chạy, nên dữ liệu demo cũng bị xoá theo.
- Smoke test mọi đường dẫn và luồng chính (cần server đang chạy trên `bakery_test`). Database `bakery_test` được tạo khi chạy `tests/run.php`, nên hãy chạy lệnh test ở trên **trước** khi khởi động server, smoke hoặc `seed_demo.php`.
  PowerShell (terminal 1, giữ server chạy):
  ```
  $env:BAKERY_DB='bakery_test'; D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php
  ```
  PowerShell (terminal 2):
  ```
  D:/xampp/php/php.exe tools/smoke.php
  ```
  Bash: `BAKERY_DB=bakery_test D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php`
  Lưu ý: `$env:BAKERY_DB` được giữ trong suốt phiên PowerShell đó. Trước khi chạy server thật, gõ `Remove-Item Env:BAKERY_DB` hoặc mở terminal mới, nếu không server sẽ dùng `bakery_test`.
- Đơn hàng demo để biểu đồ doanh thu có dữ liệu (mặc định 30 ngày gần nhất):
  ```
  $env:BAKERY_DB='bakery_test'; D:/xampp/php/php.exe tools/seed_demo.php 30
  ```
  Bash: `BAKERY_DB=bakery_test D:/xampp/php/php.exe tools/seed_demo.php 30`
  Script từ chối chạy trên database `bakery`; chạy lại nhiều lần an toàn.

## Cấu trúc thư mục
```
public/        thư mục gốc web: index.php (cửa vào duy nhất), router.php, assets/, images/
app/
  bootstrap.php, helpers.php, routes.php
  Core/          Router, Database (PDO), View, HttpException
  Controllers/   trang khách; Admin/ cho trang quản trị
  Repositories/  toàn bộ SQL (prepared statement)
  Services/      Cart (cookie), VnPay, MoMo, FormValidator
views/         layouts/, partials/, site/, admin/, errors/
config/        config.php, vnpay.php, momo.php
db/bakery.sql  schema + dữ liệu mẫu
tests/         run.php và các *Test.php
tools/         smoke.php, seed_demo.php
docs/          thiết kế và kế hoạch refactor
```

## Đăng nhập quản trị
Tài khoản `admin` có sẵn trong `db/bakery.sql` (xem file đó để biết thông tin đăng nhập). Hiện tại `/admin` **chưa có kiểm soát truy cập** – ai biết đường dẫn đều vào được (xem danh sách TODO bảo mật bên dưới).

## Thanh toán sandbox
Khóa sandbox của VNPay và MoMo nằm trong file `.env` (không commit, không in ra log); `config/vnpay.php` và `config/momo.php` chỉ đọc từ đó. URL trả về là `http://localhost:8000/checkout/result`.

Lưu ý: mã TMN sandbox cũ của VNPay hiện bị từ chối ("website chưa được phê duyệt"). Muốn thử VNPay cần đăng ký merchant sandbox mới tại https://sandbox.vnpayment.vn/devreg/ rồi cập nhật `VNPAY_TMN_CODE` và `VNPAY_HASH_SECRET` trong `.env`.

## Bảo mật: các việc còn TODO
Phần bảo mật cố ý để lại cho đợt sau; cấu trúc hiện tại đã chừa chỗ gắn thêm.
- Kiểm tra quyền vào `/admin/*` (Router đã hỗ trợ middleware cho nhóm route, chưa gắn).
- Mã hoá mật khẩu bằng `password_hash` (hiện lưu chữ thường như bản gốc).
- CSRF token cho các form/POST.
- Xác minh chữ ký VNPay/MoMo khi quay về và cập nhật trạng thái đơn theo kết quả thanh toán (hiện `/checkout/result` chỉ hiển thị kết quả).

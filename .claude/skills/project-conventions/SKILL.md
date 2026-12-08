---
name: project-conventions
description: Cấu trúc, routing, cách truy cập DB và quy tắc bảo mật của web bán bánh PHP (bakery, MVC thuần). Dùng khi đọc, sửa hoặc thêm bất kỳ file PHP nào trong dự án này.
user-invocable: false
---

# Quy ước dự án Bakery (PHP thuần MVC + MySQL, chạy trên XAMPP)

## Môi trường
- PHP 8.2 tại `D:/xampp/php/php.exe`, MySQL của XAMPP, database `bakery` (user `root`, không mật khẩu – chỉ dùng local). Tên DB đổi được bằng biến môi trường `BAKERY_DB` (test và smoke dùng `bakery_test`).
- Không framework, không Composer. Autoloader PSR-4 tự viết: namespace `App\` ↔ `app/`.
- Chạy: `D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php`.
- Thanh toán: VNPay sandbox (`config/vnpay.php`) và MoMo test (`config/momo.php`) – chứa khóa, **không sửa, không in giá trị ra** (đã có hook chặn).

## Cấu trúc
- `public/` – thư mục gốc web: `index.php` (cửa vào duy nhất), `router.php` (cho `php -S`), `assets/`, `images/`.
- `app/bootstrap.php` (config, autoloader, múi giờ, session), `app/helpers.php` (`e()`, `money()`, `url()`, `asset()`, `redirect()`, `flash()`, `old()`…), `app/routes.php` (bảng định tuyến).
- `app/Core/` – `Router`, `Database` (PDO), `View`, `HttpException`.
- `app/Controllers/` (+ `Admin/`) – nhận request, gọi Repository/Service, render View.
- `app/Repositories/` – nơi **duy nhất** chứa SQL (Category, Product, Order, User, Feedback).
- `app/Services/` – `Cart` (cookie), `VnPay`, `MoMo`, `FormValidator`.
- `views/` – `layouts/` (site, admin), `partials/`, `site/`, `admin/`, `errors/`.
- `config/` – `config.php`, `vnpay.php`, `momo.php`. `db/bakery.sql` – schema + dữ liệu mẫu.
- `tests/run.php` (tạo lại `bakery_test`, chạy mọi `*Test.php`), `tools/smoke.php`, `tools/seed_demo.php`.

## Routing
- Khai báo trong `app/routes.php`: `$router->get('/product/{id}', [ProductController::class, 'show'])`; nhóm admin `$router->group('/admin', [middleware], fn)`.
- Thêm trang mới: tạo action trong controller, đăng ký route, thêm view trong `views/`.
- Id trong URL luôn ép `(int)`. Không tìm thấy → ném `HttpException` (404 hiển thị trong layout).

## Quy tắc bắt buộc cho code mới hoặc code được sửa
1. `declare(strict_types=1);` ở đầu mọi file mới trong `app/`.
2. Mọi câu SQL nằm trong `app/Repositories/*`, dùng PDO prepared statement; không nối chuỗi `$_GET`/`$_POST`/`$_COOKIE` vào SQL.
3. Mọi giá trị in ra view đi qua `e()`; giá tiền đi qua `money()` (nhận `int` – ép `(int)` kết quả `SUM()`), định dạng `35.000đ`.
4. Trang khách: không `style="..."`, không Bootstrap/W3.CSS, không jQuery. Admin giữ SB Admin.
5. Session chỉ lưu `user_id`, `role_id`, `name` – không lưu mật khẩu.
6. Giỏ hàng: cookie `cart` = JSON `[{"id":<int>,"num":<int>}]`, 30 ngày, path `/`; cookie hỏng = giỏ rỗng.
7. Thời gian: `DateTimeImmutable`, múi giờ `Asia/Ho_Chi_Minh`. Chữ hiển thị giữ tiếng Anh.
8. Hành động thay đổi dữ liệu dùng POST. Schema DB không đổi.
9. Sau khi sửa, hook tự chạy `php -l`; chạy `D:/xampp/php/php.exe tests/run.php` (không bao giờ chạy test với DB `bakery`).

## Vấn đề bảo mật đã biết (chủ dự án để sau)
- `/admin/*` chưa có kiểm tra đăng nhập/role (router đã chừa chỗ gắn middleware).
- Mật khẩu lưu dạng chữ thường (chưa `password_hash`), chưa có CSRF token.
- VNPay/MoMo: trang `/checkout/result` chỉ hiển thị kết quả, chưa xác minh chữ ký và chưa cập nhật trạng thái đơn.

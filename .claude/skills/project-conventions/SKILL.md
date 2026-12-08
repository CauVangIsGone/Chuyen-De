---
name: project-conventions
description: Cấu trúc, routing, cách truy cập DB và quy tắc bảo mật của web bán bánh PHP (bakery). Dùng khi đọc, sửa hoặc thêm bất kỳ file PHP nào trong dự án này.
user-invocable: false
---

# Quy ước dự án Bakery (PHP thuần + MySQL, chạy trên XAMPP)

## Môi trường
- PHP 8.2 tại `D:/xampp/php/php.exe`, MySQL của XAMPP, database `bakery` (user `root`, không mật khẩu – chỉ dùng local).
- Không có framework, không có Composer ở root. `carbon/` là thư viện Carbon được chép sẵn – **không sửa** (đã có hook chặn).
- Thanh toán: VNPay sandbox, cấu hình ở `api/config_vnp.php` (chứa secret – **không sửa, không in giá trị ra**).

## Routing
- Storefront: `index.php?quanly=<route>` → `include` file trong `frontend/`.
  - `menu`, `menusorted`, `home`, `product`, `cart`, `checkout`, `prelogin` (form login), `login` (xử lý POST), `logout`, `userinfo`, `signup`, `feedback`, `orderdetail`.
  - Thêm trang mới: tạo `frontend/<ten>.php` và thêm nhánh `elseif($tam=='<ten>')` trong `index.php`.
- Admin: `admin/index.php?qladmin=<route>` → `include` file trong `admin/module/` (thống kê trong `admin/module/statistic/`). Layout: `admin/layout/header.php`, `footer.php`.
- Các file `frontend/*.php` được include từ `index.php` ở root ⇒ đường dẫn tương đối tính từ root (`require_once('dbhelper.php')` là **file ở root**, không phải `db/dbhelper.php`).

## Truy cập DB – có 2 bộ helper trùng lặp
| File | Dùng bởi | Kiểu |
|---|---|---|
| `dbhelper.php` + `config.php` (root) | `frontend/*` | mysqli: `execute($sql)`, `executeResult($sql)`, `executeSingleResult($sql)` |
| `db/dbhelper.php` + `db/config.php` | `admin/*` (require `../db/config.php`) | mysqli, giống hệt bản root |
| `db/connectdb.php` + `db/user.php` | `index.php` (login) | PDO: `connectdb()`, `checkuser()`, `getuserinfo()` |

Khi sửa helper, sửa **cả hai bản** (root và `db/`) hoặc gộp lại thành một và cập nhật mọi chỗ include.

## Quy tắc bắt buộc cho code mới hoặc code được sửa
1. **Không bao giờ nối chuỗi `$_GET`/`$_POST`/`$_COOKIE` vào SQL.** Dùng prepared statement:
   - PDO: `$stmt = $conn->prepare("... WHERE id = ?"); $stmt->execute([$id]);`
   - mysqli: `mysqli_prepare` + `mysqli_stmt_bind_param`.
   - ID dạng số: ép kiểu `(int)$_GET['id']` trước.
2. **Escape output HTML**: `htmlspecialchars($v, ENT_QUOTES, 'UTF-8')` cho mọi dữ liệu từ DB/người dùng.
3. **Mật khẩu**: dùng `password_hash()` / `password_verify()`. Không dùng MD5, không lưu mật khẩu vào `$_SESSION`.
4. **Trang admin** phải kiểm tra `$_SESSION['role_id'] == 1` (hiện tại `admin/` **chưa có** kiểm tra này – xem mục Vấn đề đã biết).
5. Hành động thay đổi dữ liệu (xoá, sửa) dùng POST, không dùng GET link.
6. Sau khi sửa file, hook tự chạy `php -l`; nếu báo lỗi cú pháp thì sửa ngay.

## Vấn đề đã biết (chưa sửa)
- SQL injection: `frontend/product.php`, `frontend/menusorted.php` (`$_GET[id]` trong SQL), `db/user.php` (`checkuser`/`getuserinfo` nối chuỗi user/pass), và nhiều chỗ khác trong `admin/module/*`.
- `admin/` không kiểm tra đăng nhập/role ⇒ ai cũng vào được trang quản trị, `admin/delproduct.php`, `admin/ajax.php`.
- `index.php` lưu `password` vào `$_SESSION`.
- `db/connectdb.php` `echo "Connected successfully"` ra HTML.
- Route `quanly=1235134613` là bản sao của `product` – có vẻ là code thử nghiệm.

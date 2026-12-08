# Thiết kế: Làm lại CauVang Bakery — code sạch và giao diện đồng bộ

Ngày: 2026-12-08 · Trạng thái: chờ duyệt

## 1. Mục đích và lý do

CauVang Bakery là web bán bánh viết bằng PHP thuần + MySQL, làm cách đây 3 năm cho chuyên đề thực tập. Chủ dự án quay lại vì **đam mê** và để **làm quen lại với code**. Không nộp, không chạy thật cho cửa hàng.

Có hai việc muốn đạt:

1. **Code sạch**: đọc vào hiểu ngay mỗi thứ nằm ở đâu, không trùng lặp, không trộn SQL với HTML.
2. **Giao diện dễ nhìn**: Trang chủ và Menu đã đẹp. Các trang còn lại (Góp ý, Giỏ hàng, Thanh toán, Đăng nhập, Đăng ký, Tài khoản, Chi tiết đơn) hiện gần như không có kiểu, vì dùng class Bootstrap/W3.CSS mà không nạp file CSS của hai thư viện đó.

Cách làm việc: Claude viết code. Chủ dự án duyệt hướng đi ở từng mốc lớn (mục 8), không cần chia bước nhỏ.

## 2. Mục tiêu, phạm vi và điều cần tránh

**Mục tiêu**
- Chuyển toàn bộ web (khách hàng và quản trị) sang cấu trúc MVC gọn nhẹ bằng PHP thuần.
- Chỉ còn **một** lớp truy cập DB (PDO). Mọi câu SQL nằm trong các lớp Repository.
- Các trang khách hàng ngoài Trang chủ và Menu dùng chung phong cách đã chọn ("phong cách A", mục 6).
- Chạy được bằng một lệnh, dựng lại database bằng `db/bakery.sql`.

**Ngoài phạm vi (để sau)**
- Bảo mật nói chung: kiểm tra quyền vào trang admin, mã hoá mật khẩu bằng `password_hash`, CSRF, xác minh chữ ký VNPay/MoMo khi quay về và cập nhật trạng thái đơn theo kết quả thanh toán. Chủ dự án sẽ xử lý sau. Cấu trúc mới chỉ cần chừa sẵn chỗ để gắn thêm (mục 5.4).
- Tính năng mới (tin tức, thư viện ảnh, tìm kiếm…). Các bảng `news`, `gallery`, `tokens` để nguyên.
- Làm lại giao diện trang quản trị. Trang quản trị chỉ dọn code, giữ nguyên giao diện SB Admin.
- Thay đổi cấu trúc database.

**Điều cần tránh (làm xong mà dính những điều này thì coi như hỏng)**
- Trang chủ hoặc Menu trông khác so với hiện tại.
- Mất chức năng đang chạy: thêm vào giỏ, thanh toán COD, VNPay sandbox và MoMo test, đăng nhập/đăng ký, xem đơn, toàn bộ trang quản trị và thống kê.
- Mất dữ liệu trong database `bakery`.
- Đưa vào framework hay thư viện lớn khiến dự án không còn là "PHP thuần của mình".

## 3. Hiện trạng (những điểm ảnh hưởng tới thiết kế)

- **Định tuyến**: `index.php?quanly=<x>` dùng chuỗi `if/elseif` để `include` file trong `frontend/`. Trang admin làm tương tự với `admin/index.php?qladmin=<x>`.
- **Truy cập DB**: có ba bộ helper trùng nhau: `dbhelper.php` ở gốc, `db/dbhelper.php` (mysqli) và `db/connectdb.php` + `db/user.php` (PDO). SQL được ghép chuỗi thẳng trong file trang.
- **Giỏ hàng**: lưu trong cookie `cart` dạng JSON `[{id, num}]`, được sửa qua `cookie.php` bằng AJAX (jQuery `$.post`).
- **Thanh toán**: `api/checkout-form.php` lưu đơn trước, rồi tuỳ phương thức: tiền mặt (`tienmat`) → xong; `vnpay` → chuyển sang VNPay sandbox (cấu hình trong `api/config_vnp.php`); `momo` → gọi API MoMo test (khoá test viết thẳng trong file). Không có trang nào đọc kết quả thanh toán; URL trả về của VNPay đang trỏ về trang chủ cũ. Không in giá trị khoá ra màn hình/log.
- **Carbon**: thư viện chép tay vào `carbon/` (hàng nghìn file), chỉ để lấy "bây giờ theo giờ Việt Nam" và trừ số ngày trong thống kê.
- **Cách chạy**: project nằm ở `E:\`, không thuộc `htdocs` của XAMPP. Admin có đường dẫn cứng `/ChuyenDeThucTap/public/...`, cho thấy trước đây web được chạy dưới thư mục `htdocs/ChuyenDeThucTap`.
- **Database**: MariaDB 10.4 (XAMPP), 10 bảng, đã xuất ra `db/bakery.sql`. Mật khẩu trong bảng `user` là `varchar(32)`, đang lưu dạng chữ thường (chưa mã hoá).
- **Môi trường**: PHP 8.2.12 tại `D:/xampp/php/php.exe`. Chưa cài Composer.
- **Git**: chưa có commit nào.

## 4. Các hướng đã cân nhắc

| Hướng | Mô tả | Được | Mất |
|---|---|---|---|
| A. Dọn tại chỗ | Giữ cấu trúc, gộp helper, xoá code thừa, làm lại CSS | Nhanh, ít rủi ro | Cấu trúc `if/elseif` + trang trộn SQL/HTML vẫn còn, chưa "sạch" thật |
| **B. MVC gọn nhẹ, PHP thuần** ✅ | Một cửa vào + bảng định tuyến, Controller / Repository / View tách riêng | Code sạch thật, ôn lại nền tảng mà framework xây lên, vẫn là dự án của mình | Tốn công hơn A |
| C. Laravel | Viết lại bằng framework | Chuẩn sẵn, bảo mật gần như miễn phí | Gần như viết lại từ đầu, học framework lớn, mất "dấu" dự án cũ |

**Chủ dự án chọn B.**

## 5. Kiến trúc mới

### 5.1 Cấu trúc thư mục

```
public/                 ← thư mục gốc web (chỉ thư mục này được truy cập từ trình duyệt)
  index.php             ← cửa vào duy nhất
  router.php            ← dùng cho `php -S` (chuyển mọi request không phải file tĩnh vào index.php)
  assets/css/bakery.css ← CSS trang khách (đổi từ public/frontend/Bakery.css)
  assets/css/admin.css  ← CSS admin (đổi từ public/admin/css/styles.css)
  assets/js/…
  images/…              ← đổi từ image/
app/
  bootstrap.php         ← nạp config, autoloader, múi giờ, session
  Core/                 ← Router, Database (PDO), View, Request, Response/redirect, helper e()
  Controllers/          ← Home, Menu, Product, Cart, Checkout, Auth, Account, Feedback, Order
  Controllers/Admin/    ← Dashboard, Category, Product, Order, User, Feedback, Statistics
  Repositories/         ← Category, Product, Order, User, Feedback, Statistics
  Services/             ← Cart (đọc/ghi cookie), VnPay (dựng URL thanh toán), MoMo (gọi API tạo thanh toán)
config/
  config.php            ← DB, base URL, múi giờ
  vnpay.php             ← chuyển từ api/config_vnp.php (giữ nguyên khoá, chỉ đổi URL trả về – mục 5.5)
  momo.php              ← khoá test MoMo tách ra từ api/checkout-form.php (giữ nguyên giá trị)
views/
  layouts/site.php, layouts/admin.php
  partials/             ← header, footer, page-hero, form-field…
  site/…                ← một file view cho mỗi trang khách
  admin/…               ← một file view cho mỗi trang admin
db/bakery.sql
tools/smoke.php         ← script kiểm tra nhanh mọi đường dẫn (mục 7)
```

Các file cũ (`frontend/`, `admin/`, `api/`, `db/*.php`, `dbhelper.php`, `utility.php`, `cookie.php`, `header.php`, `footer.php`, `dashboard.txt`, `carbon/`) được **xoá ở mốc cuối**, sau khi trang mới thay thế xong và đã kiểm tra.

### 5.2 Luồng một request

```
Trình duyệt → public/index.php → bootstrap → Router tìm route
   → Controller gọi Repository (SQL, prepared statement) và Service
   → View::render('site/cart', [...dữ liệu]) bên trong layout
```

- **Router**: một bảng khai báo `method + path → [Controller, action]`, hỗ trợ tham số dạng `{id}`. Không tìm thấy thì trả trang 404 theo đúng layout.
- **Database**: một lớp bọc PDO, kết nối một lần cho mỗi request, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, charset `utf8mb4`. Repository chỉ dùng prepared statement. Đây không phải để làm bảo mật mà là cách viết chuẩn của PDO, và nhờ đó lỗi SQL injection cũng hết luôn.
- **View**: file PHP thuần dùng làm template. Dữ liệu in ra đi qua helper `e()` (htmlspecialchars). View không chứa SQL hay logic nghiệp vụ.
- **Autoload**: tự viết một autoloader PSR-4 nhỏ (`App\` → `app/`) bằng `spl_autoload_register`. *(Quyết định của Claude: chưa có Composer, và một autoloader 10 dòng cũng là bài ôn kiến thức tốt. Muốn chuyển sang Composer sau này cũng dễ.)*
- **Thời gian**: bỏ Carbon. Dùng `DateTimeImmutable` có sẵn trong PHP, kèm `date_default_timezone_set('Asia/Ho_Chi_Minh')` trong bootstrap. *(Quyết định của Claude: Carbon chỉ được dùng cho "bây giờ" và "trừ N ngày", không đáng kéo theo hàng nghìn file.)*
- **JavaScript**: bỏ Bootstrap JS, Popper và jQuery ở trang khách. Phần thêm/xoá giỏ hàng chuyển sang `fetch()` hoặc form POST bình thường. Script menu/header hiện có trong `Bakery.js` giữ nguyên. Trang admin giữ các thư viện mà SB Admin đang dùng.

### 5.3 Đường dẫn (URL)

Dùng URL gọn, không còn `?quanly=`. *(Quyết định của Claude: không ai còn dùng link cũ, và URL gọn dễ đọc hơn.)*

| Cũ | Mới |
|---|---|
| `?quanly=home` / trống | `/` |
| `?quanly=menu`, `menusorted&id=…` | `/menu`, `/menu?category={id}` |
| `?quanly=product&id=…` | `/product/{id}` |
| `?quanly=cart`, `cookie.php` | `/cart`, `POST /cart/add`, `POST /cart/remove` |
| `?quanly=checkout`, `api/checkout-form.php` | `/checkout` (GET form, POST đặt hàng), `/checkout/result` (trang khách quay về sau VNPay/MoMo) |
| `?quanly=prelogin`, `login`, `logout` | `/login` (GET/POST), `POST /logout` |
| `?quanly=signup` | `/signup` |
| `?quanly=userinfo` | `/account` |
| `?quanly=orderdetail&id=…` | `/orders/{id}` |
| `?quanly=feedback` | `/feedback` |
| `?quanly=1235134613` | bỏ (bản sao thử nghiệm của trang sản phẩm) |
| `admin/index.php?qladmin=…` | `/admin`, `/admin/categories`, `/admin/products`, `/admin/orders`, `/admin/users`, `/admin/feedback`, `/admin/statistics?range=7d\|30d\|90d\|1y` |
| `admin/delproduct.php`, `admin/ajax.php` | gộp vào các action POST của controller admin tương ứng |

Bốn trang thống kê 7/30/90/365 ngày gộp thành **một** controller action nhận tham số `range`, giao diện giữ như cũ.

Trang admin **News** (`qladmin=news`) **không chuyển sang**. *(Quyết định của Claude: link tới trang này trong menu admin đã bị comment, bảng `news` đang trống, nút "Add News" lại trỏ nhầm sang trang thêm danh mục. Đây là phần làm dở chứ không phải chức năng đang chạy.)*

### 5.4 Chỗ chừa sẵn cho phần bảo mật sau này

Router hỗ trợ gắn "middleware" (một hàm chạy trước controller) cho cả nhóm route `/admin/*`. Ở đợt này nhóm đó **chưa gắn** middleware kiểm tra quyền nào, nên hành vi giống hệt hiện tại. Sau này bật lên chỉ cần thêm một dòng.

Đăng nhập giữ nguyên logic hiện tại: so khớp `name` + mật khẩu đúng như đang lưu (hiện là chữ thường, chưa mã hoá), `role_id = 1` thì vào `/admin`. Có một điểm đổi nhỏ vì thuộc chuyện code sạch: session chỉ lưu `user_id`, `role_id` và `name`, không lưu mật khẩu nữa. Trang tài khoản đọc thông tin từ DB.

### 5.5 Chạy dự án

```
D:/xampp/php/php.exe -S localhost:8000 -t public public/router.php
```

Chạy kèm MySQL của XAMPP. Không cần cấu hình Apache. *(Quyết định của Claude: project không nằm trong `htdocs`, và cách này chạy được ngay.)*

### 5.6 Sau khi thanh toán online (chủ dự án đã chọn)

- URL trả về của VNPay (và `redirectUrl` của MoMo) đổi thành `http://localhost:8000/checkout/result`. Chủ dự án đã đồng ý đổi giá trị này. Các khoá giữ nguyên.
- Trang `/checkout/result` dùng phong cách A và chỉ **hiển thị** kết quả theo mã trả về: VNPay `vnp_ResponseCode == '00'`, MoMo `resultCode == 0` → "Payment successful"; còn lại → "Payment failed or cancelled", kèm mã đơn và link xem đơn. Trang này **không** đổi trạng thái đơn trong DB, vì chưa xác minh chữ ký (để dành cho phần bảo mật).
- MoMo được chuyển sang giống VNPay: tách thành Service, giữ nguyên luồng gọi API test và chuyển khách sang `payUrl`.

## 6. Giao diện

### 6.1 Nguyên tắc
- **Trang chủ và Menu**: giữ nguyên giao diện. Chỉ đổi cách tạo HTML (view và partial) và đường dẫn ảnh/CSS.
- **Các trang còn lại** dùng **phong cách A** (chủ dự án đã chọn trên mockup):
  - Phần đầu trang có ảnh nền (`hero background 2.jpg`), dòng chữ viết tay màu cam (Shadows Into Light) và tiêu đề hai màu (hồng nhạt + cam saffron), giống trang chủ.
  - Nội dung nằm trong **thẻ trắng** có bóng nhẹ (`--shadow-1`).
  - **Trang có form** (Góp ý, Đăng nhập, Đăng ký, Tài khoản): thẻ form nằm giữa ảnh nền.
  - **Trang có bảng** (Giỏ hàng, Thanh toán, Chi tiết đơn): ảnh nền là một dải ngắn phía trên, thẻ trắng chứa bảng nằm đè lên một chút, nền trang màu kem (`--isabelline`).
- Trang Góp ý giữ **đủ các ô** như hiện tại: First name, Last name, Email, Phone, Subject, Message.
- Mockup tham khảo: `.superpowers/brainstorm/531-1796700977/content/feedback-layout.html` (phương án A) và `style-applied.html`.

### 6.2 CSS
- Bỏ Bootstrap CSS, W3.CSS và mọi `style="..."` viết thẳng trong HTML ở trang khách.
- Thêm vào `bakery.css` một nhóm thành phần dùng chung, xây trên các biến màu, font và spacing **sẵn có** (không thêm màu mới): `.page-hero` (+ biến thể dải ngắn), `.card`, `.form-field` (label + input/textarea/select + radio), `.form-row` (2 cột, gộp thành 1 cột trên màn hình nhỏ), `.table` (gồm ảnh thumbnail và cột số căn phải), `.btn` (dùng lại kiểu có sẵn) + `.btn-link-danger` cho nút xoá, khối tổng tiền.
- Responsive: dùng đúng các mốc breakpoint `Bakery.css` đang dùng. Bảng giỏ hàng cuộn ngang trên điện thoại.

### 6.3 Chữ hiển thị
- Giữ **tiếng Anh** cho toàn web. Sửa lỗi chữ ("Contract Us" → "Contact Us", nút "Sent" → "Send"…).
- Giá thống nhất định dạng `35.000đ` qua một helper `money()`.
- Thông báo lỗi và thành công (đặt hàng xong, gửi góp ý xong, sai mật khẩu) hiển thị trong thẻ trắng. Hiện nay các thao tác này chỉ chuyển trang mà không báo gì. *(Quyết định của Claude: dùng "flash message" trong session, chỉ cần làm một lần cho cả web.)*

### 6.4 Trang quản trị
Giữ giao diện SB Admin. Chỉ chuyển sang layout và view mới, bỏ đường dẫn cứng `/ChuyenDeThucTap/...`, bỏ các thư viện CDN bị nạp trùng (Bootstrap 4 nạp chồng lên Bootstrap 5 của SB Admin) nếu bỏ đi mà giao diện không đổi.

## 7. Kiểm tra

Chưa có framework test, và cũng không cần thêm cho mục tiêu này.
- `tools/smoke.php`: chạy bằng PHP CLI, gọi lần lượt mọi route GET trên server `php -S` đang chạy. Mỗi route phải trả về mã 200 (hoặc redirect đúng chỗ), không có chữ "Warning"/"Fatal"/"Notice", và có một đoạn chữ đặc trưng của trang đó.
- Bật hiển thị lỗi PHP (`E_ALL`) trong môi trường dev.
- Kiểm tra bằng trình duyệt ở cuối mỗi mốc: các luồng mua hàng (thêm giỏ → thanh toán COD → xem đơn; VNPay sandbox và MoMo test tới trang của cổng thanh toán, rồi quay về `/checkout/result`), đăng ký/đăng nhập, các thao tác thêm/sửa/xoá ở admin, thống kê.
- So sánh Trang chủ và Menu với ảnh chụp **trước khi** làm lại (chụp ở mốc 0).
- Kiểm tra trên khung điện thoại (375px) cho các trang phong cách A.

## 8. Thứ tự làm và điểm duyệt

Mỗi mốc kết thúc khi web vẫn chạy được, kèm một commit. Chủ dự án duyệt trước khi sang mốc sau.

0. **Chốt mốc ban đầu**: commit toàn bộ dự án gốc (kèm `db/bakery.sql` và tài liệu này) làm điểm quay lại, rồi push lên repo GitHub `CauVangIsGone/Chuyen-De` (nhánh `main`, repo đang trống). Chụp ảnh Trang chủ và Menu để so sánh. Các mốc sau cũng push lên GitHub sau khi chủ dự án duyệt.
1. **Khung**: `public/`, bootstrap, autoloader, Router, Database, View, layout khách. Chuyển **Trang chủ và Menu** sang cấu trúc mới, giao diện không đổi.
2. **Mua hàng**: Sản phẩm, Giỏ hàng, Thanh toán (COD + VNPay), Chi tiết đơn, cùng các thành phần CSS của phong cách A.
3. **Tài khoản và góp ý**: Đăng nhập/Đăng xuất/Đăng ký, Tài khoản, Góp ý.
4. **Quản trị**: layout admin và mọi trang quản trị, thống kê gộp.
5. **Dọn dẹp**: xoá file cũ và `carbon/`, cập nhật README (cách chạy, import DB) và `.claude/skills/project-conventions` cho đúng cấu trúc mới.

## 9. Git và khoá thanh toán

Chủ dự án quyết định **để nguyên khoá trong code và push tất cả lên GitHub**. Đây đều là khoá sandbox/test của VNPay và MoMo. Không tách file cấu hình bí mật, `.gitignore` giữ như hiện tại (đã bỏ qua `.superpowers/` và `.claude/settings.local.json`).

## 10. Những việc người làm tự quyết, và những việc phải hỏi

**Người làm tự quyết**: tên lớp và tên hàm cụ thể, chia nhỏ partial, tên class CSS chi tiết, nội dung các dòng chữ phụ dưới tiêu đề (tiếng Anh, giọng như trang chủ), cách viết `tools/smoke.php`.

**Phải hỏi chủ dự án trước khi làm**:
- Đổi khoá trong `config/vnpay.php` / `config/momo.php` (URL trả về đã được duyệt ở mục 5.6).
- Bất kỳ thay đổi nào khiến Trang chủ/Menu trông khác, hoặc làm đổi cấu trúc database.
- Bất kỳ việc gì phải tải thư viện mới về.

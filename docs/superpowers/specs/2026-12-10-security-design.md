# Thiết kế: Giai đoạn bảo mật cho CauVang Bakery

Ngày: 2026-12-10 · Trạng thái: chờ duyệt · Nối tiếp: `2026-12-08-bakery-refactor-design.md` (mục 2, phần "Ngoài phạm vi")

## 1. Mục đích

Refactor đã xong, nhưng các việc bảo mật được cố ý để lại. Giai đoạn này vá những lỗ hổng mà một người dùng bình thường hoặc người tò mò có thể khai thác ngay, để site đủ an toàn trước khi đưa lên mạng. Cách làm việc vẫn như cũ: mỗi mốc được mô tả trước, chủ dự án duyệt, làm xong dừng chờ duyệt rồi mới push.

## 2. Phạm vi (chủ dự án đã chọn ngày 2026-12-10)

| # | Việc | Quyết định |
|---|---|---|
| 1 | Chặn quyền `/admin` | Chưa đăng nhập → về `/login` kèm thông báo; đã đăng nhập nhưng không phải admin → trang 403. Quyền được đọc lại từ DB ở mỗi request |
| 2 | Chống CSRF | Mọi form POST có token ẩn; thiếu hoặc sai token → trang 419 "Page expired" |
| 3 | Băm mật khẩu | **Băm dần khi đăng nhập**: nới cột `password` lên 255 ký tự. Mật khẩu cũ (chữ thường) vẫn đăng nhập được và được băm lại ngay lần đăng nhập thành công đầu tiên; mật khẩu mới băm luôn |
| 4 | Chữ ký thanh toán | Trang kết quả chỉ báo thành công khi chữ ký VNPay/MoMo hợp lệ và số tiền khớp đơn. Khi đó **đơn chuyển sang trạng thái mới `Paid`** (chỉ từ `Pending`, làm nhiều lần cũng chỉ đổi một lần). Admin có thêm lựa chọn `Paid` |
| 5 | Xem đơn `/orders/{id}` | Chỉ **admin, chủ tài khoản đặt đơn, hoặc trình duyệt vừa đặt đơn đó** mới xem được; người khác thấy 404 |
| 6 | Không lộ lỗi | Tắt debug mặc định; lỗi bất ngờ → ghi log + trang 500 thân thiện |
| 7 | File `.env` | Khoá VNPay/MoMo, thông tin DB và cờ debug chuyển ra `.env` (không đẩy lên git), kèm `.env.example` mẫu |
| 8 | Header & cookie | Cookie phiên và cookie giỏ hàng đặt `HttpOnly` + `SameSite=Lax`; thêm header chống nhúng trang và chống đoán kiểu nội dung |

**Không làm đợt này:** giới hạn số lần đăng nhập sai; gỡ `.mcp.json`; nhận IPN từ VNPay/MoMo (cổng thanh toán không gọi được về `localhost`, nên ta tin trang khách được chuyển về sau khi đã kiểm chữ ký); Content-Security-Policy (admin còn dùng CDN và script inline); viết lại lịch sử git để xoá khoá cũ (khoá sandbox, chấp nhận được).

## 3. Điều cần tránh

- Khoá tài khoản cũ khỏi hệ thống (mọi tài khoản trong `db/bakery.sql` phải vẫn đăng nhập được bằng mật khẩu cũ).
- Trang chủ và Menu trông khác đi.
- Đơn bị đánh dấu `Paid` khi khách chưa trả tiền (URL bị sửa tay, số tiền lệch, hoặc mở lại trang kết quả).
- In khoá thanh toán ra màn hình, log, test hay commit.
- Mất dữ liệu ở DB thật `bakery`: thay đổi cấu trúc DB chỉ là nới cột, viết trong một file migration chủ dự án tự chạy.

## 4. Các quyết định người làm tự chốt (chủ dự án có thể đổi)

- Mật khẩu mới: tối thiểu 6, tối đa 64 ký tự. Mật khẩu cũ ngắn hơn 6 vẫn đăng nhập được; giới hạn chỉ áp dụng khi đặt mật khẩu mới.
- Người lạ mở đơn của người khác nhận 404, không phải 403, để không lộ đơn đó có tồn tại.
- Trình duyệt nhớ tối đa 20 đơn vừa đặt gần nhất.
- Token CSRF được tạo mới khi đăng nhập và đăng xuất.
- Thiếu khoá VNPay/MoMo trong `.env` → chọn phương thức đó sẽ báo "Online payment is not configured." thay vì lỗi.
- URL trả về của cổng thanh toán = `APP_URL` + `/checkout/result`.
- Trạng thái đơn: `Pending`, `Paid`, `Shipping`, `Complete`.

## 5. Kiểm tra

Test tự động cho từng phần, smoke qua HTTP. Cuối mỗi mốc kiểm tra thêm: chụp Trang chủ và Menu so với bản cũ; đăng nhập bằng tài khoản cũ; thanh toán thử MoMo sandbox để kiểm tra chữ ký thật.

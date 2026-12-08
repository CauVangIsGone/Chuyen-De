---
name: fix-sql
description: Chuyển các câu SQL nối chuỗi trong một file PHP sang prepared statement để chống SQL injection. Dùng: /fix-sql <đường-dẫn-file>
disable-model-invocation: true
argument-hint: <file.php>
---

# /fix-sql – sửa SQL injection cho một file

File cần sửa: `$ARGUMENTS`

Nếu `$ARGUMENTS` trống: liệt kê các file còn nối biến vào SQL bằng cách tìm
`\$_(GET|POST|REQUEST|COOKIE)` hoặc `'\$` / `"\$` nằm trong chuỗi chứa `select|insert|update|delete`
(bỏ qua `carbon/`), xếp theo số chỗ vi phạm, rồi hỏi người dùng muốn sửa file nào. Dừng lại.

## Các bước
1. Đọc skill `project-conventions` để biết file này dùng helper nào (root `dbhelper.php`, `db/dbhelper.php` hay PDO `db/connectdb.php`).
2. Đọc toàn bộ file. Liệt kê **từng** câu SQL có biến người dùng/biến chưa ép kiểu, kèm số dòng.
3. Với mỗi câu:
   - Giá trị số (id, quantity, price…) → ép `(int)`/`(float)` **và** dùng placeholder.
   - Chuỗi → placeholder `?`.
   - Tên cột/bảng/ORDER BY động → whitelist (`in_array($col, [...], true)`), không dùng placeholder.
4. Nếu helper hiện tại không hỗ trợ tham số, thêm hàm mới vào **cả** `dbhelper.php` (root) **và** `db/dbhelper.php`, không đổi hàm cũ (tránh vỡ trang khác):
   ```php
   function executeParams($sql, $types = '', $params = []) { /* mysqli_prepare + bind_param + execute */ }
   function executeResultParams($sql, $types = '', $params = []) { /* ... trả về mảng assoc */ }
   function executeSingleResultParams($sql, $types = '', $params = []) { /* ... trả về 1 dòng hoặc null */ }
   ```
5. Trong lúc sửa, nếu thấy output không escape (`echo $row[...]`) trên cùng dữ liệu đó, bọc `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
6. Hook sẽ tự chạy `php -l`; ngoài ra chạy lại `D:/xampp/php/php.exe -l <file>` cho mọi file đã đụng tới.
7. Báo cáo: bảng `dòng | trước | sau`, các hàm helper đã thêm, và URL cần người dùng mở để test thủ công
   (ví dụ `http://localhost/<thư-mục>/index.php?quanly=product&id=1` và thử `id=1' OR '1'='1`).

Không commit. Không sửa `carbon/` hay `api/config_vnp.php`.

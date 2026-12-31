# Bài tập về nhà 5: CRUD & Tìm kiếm bảng `users`

- **Link chạy local:** `http://localhost/lap-trinh-web-canhan/buoi-5/user_crud.php`

## Bảng 5 Test Case nhập dữ liệu đúng / sai

| STT | Kịch bản kiểm thử | Dữ liệu đầu vào | Kết quả mong đợi | Trạng thái |
| :--- | :--- | :--- | :--- | :--- |
| **TC1** | Thêm tài khoản hợp lệ (Đúng) | Họ tên: `Phạm Văn Nam`<br>Email: `nampham@hnmu.edu.vn`<br>Mật khẩu: `123456` | Hiển thị thông báo *"Đã thêm tài khoản mới thành công"* và hiện bản ghi mới trên bảng. | Đạt |
| **TC2** | Thêm trùng Email đã có (Sai) | Họ tên: `Trần Linh`<br>Email: `linhtran@hnmu.edu.vn`<br>Mật khẩu: `123456` | Báo lỗi *"Email này đã tồn tại trong hệ thống"*, không lưu trùng vào CSDL. | Đạt |
| **TC3** | Nhập Email sai đuôi trường (Sai) | Họ tên: `Lê Văn An`<br>Email: `anle@gmail.com`<br>Mật khẩu: `123456` | Báo lỗi *"Email phải hợp lệ và có đuôi @hnmu.edu.vn"*, từ chối lưu. | Đạt |
| **TC4** | Nhập thiếu tên & mật khẩu ngắn (Sai) | Họ tên: `A`<br>Email: `test@hnmu.edu.vn`<br>Mật khẩu: `123` | Báo 2 lỗi validation (tên < 2 ký tự, mật khẩu < 6 ký tự). | Đạt |
| **TC5** | Tìm kiếm tiếng Việt có dấu (Đúng) | Từ khóa tìm kiếm: `Trần` | Lọc và hiển thị chính xác các tài khoản có chữ `Trần` trong họ tên. | Đạt |

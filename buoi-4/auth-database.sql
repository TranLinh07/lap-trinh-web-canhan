-- 1. Tạo bảng users (Lưu thông tin đăng nhập / đăng ký)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Thêm dữ liệu mẫu tiếng Việt vào bảng users
INSERT INTO users (full_name, email, password_hash) VALUES
('Trần Thị Khánh Linh', 'linhtran@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Nguyễn Thị Như Quỳnh', 'quynhnguyen@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Lê Minh Hoàng', 'hoangle@hnmu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 3. Thêm dữ liệu mẫu lịch sử thi của các sinh viên trên (để test lệnh JOIN)
INSERT INTO quiz_attempts (user_id, topic, score_pct, correct_q, total_q)
SELECT id, 'Lập trình Web', 100, 3, 3 FROM users WHERE email = 'linhtran@hnmu.edu.vn'
UNION ALL
SELECT id, 'Cơ sở dữ liệu', 67, 2, 3 FROM users WHERE email = 'quynhnguyen@hnmu.edu.vn';

-- 4. Các câu lệnh truy vấn SELECT (WHERE & JOIN)
-- Câu 1: Kiểm tra tài khoản đăng nhập theo email
SELECT id, full_name, email, created_at
FROM users
WHERE email = 'linhtran@hnmu.edu.vn';

-- Câu 2: Tìm kiếm sinh viên theo họ tiếng Việt có dấu
SELECT id, full_name, email
FROM users
WHERE full_name LIKE '%Trần%' OR full_name LIKE '%Nguyễn%';

-- Câu 3: Lấy danh sách tài khoản kèm điểm thi (INNER JOIN)
SELECT u.id, u.full_name, u.email, a.topic, a.score_pct, a.created_at
FROM users u
INNER JOIN quiz_attempts a ON u.id = a.user_id
WHERE a.score_pct >= 50
ORDER BY a.created_at DESC;

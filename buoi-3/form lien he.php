<?php
// Khởi tạo biến lưu giá trị form, mảng lỗi và thông báo
$fullname = $email = $subject = $content = "";
$errors = [];
$success_msg = "";
$submitted_data = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form và xóa khoảng trắng thừa
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $subject  = $_POST['subject'] ?? '';
    $content  = trim($_POST['content'] ?? '');

    // 2. Kiểm tra họ tên và nội dung không rỗng (nội dung 10 - 500 ký tự)
    if (empty($fullname)) {
        $errors['fullname'] = "Vui lòng nhập họ tên.";
    }

    if (empty($content)) {
        $errors['content'] = "Vui lòng nhập nội dung liên hệ.";
    } elseif (mb_strlen($content) < 10 || mb_strlen($content) > 500) {
        $errors['content'] = "Nội dung phải từ 10 đến 500 ký tự.";
    }

    // 3. Kiểm tra email đúng định dạng
    if (empty($email)) {
        $errors['email'] = "Vui lòng nhập địa chỉ email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email không đúng định dạng.";
    }

    // 1. Kiểm tra Upload ảnh đại diện (3 kiểm tra bắt buộc)
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] == UPLOAD_ERR_NO_FILE) {
        // Kiểm tra 1: Không được để trống file
        $errors['avatar'] = "Vui lòng chọn ảnh đại diện.";
    } else {
        $file = $_FILES['avatar'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $max_size = 2 * 1024 * 1024; // 2MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['avatar'] = "Lỗi khi tải file lên.";
        } elseif (!in_array($ext, $allowed_ext)) {
            // Kiểm tra 2: Đúng định dạng ảnh cho phép
            $errors['avatar'] = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG hoặc GIF.";
        } elseif ($file['size'] > $max_size) {
            // Kiểm tra 3: Dung lượng không vượt quá 2MB
            $errors['avatar'] = "Dung lượng ảnh tối đa là 2MB.";
        }
    }

    // 5. Xử lý lưu ảnh và hiển thị thông báo thành công nếu không có lỗi
    if (empty($errors)) {
        // Tự động tạo thư mục uploads nếu chưa có
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $new_filename = 'avatar_' . time() . '.' . $ext;
        $upload_path = 'uploads/' . $new_filename;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
            $success_msg = "Gửi liên hệ thành công! Cảm ơn bạn đã phản hồi.";
            
            // Lưu dữ liệu vừa gửi để hiển thị lại kết quả
            $submitted_data = [
                'fullname' => $fullname,
                'email'    => $email,
                'subject'  => $subject,
                'content'  => $content,
                'avatar'   => $upload_path
            ];

            // Xóa trắng form sau khi gửi thành công
            $fullname = $email = $subject = $content = "";
        } else {
            $errors['avatar'] = "Không thể lưu file vào thư mục uploads.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Liên Hệ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            padding: 30px 15px;
            margin: 0;
        }
        .contact-box {
            background: #fff;
            width: 100%;
            max-width: 480px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .contact-box h2 {
            text-align: center;
            margin: 0 0 5px;
            color: #333;
        }
        .contact-box p.subtitle {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin: 0 0 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        .input-error {
            border-color: #dc3545 !important;
            background-color: #fff8f8;
        }
        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }
        .success-alert {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            text-align: center;
            font-weight: bold;
        }
        .result-box {
            background: #f8f9fa;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        .result-box p {
            margin: 5px 0;
        }
        .result-box img {
            max-width: 100px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #1967d2;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #1557b0;
        }
    </style>
</head>
<body>

<div class="contact-box">
    <h2>Liên hệ</h2>
    <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <!-- Thông báo thành công -->
    <?php if (!empty($success_msg)): ?>
        <div class="success-alert"><?= $success_msg ?></div>
    <?php endif; ?>

    <!-- Hiển thị lại dữ liệu đã gửi -->
    <?php if (!empty($submitted_data)): ?>
        <div class="result-box">
            <p><strong>Họ tên:</strong> <?= htmlspecialchars($submitted_data['fullname']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($submitted_data['email']) ?></p>
            <p><strong>Chủ đề:</strong> <?= htmlspecialchars($submitted_data['subject']) ?></p>
            <p><strong>Nội dung:</strong> <?= nl2br(htmlspecialchars($submitted_data['content'])) ?></p>
            <p><strong>Ảnh đại diện:</strong><br>
                <img src="<?= htmlspecialchars($submitted_data['avatar']) ?>" alt="Ảnh đại diện">
            </p>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" novalidate>
        
        <!-- Họ tên -->
        <div class="form-group">
            <label for="fullname">Họ tên</label>
            <!-- 4. Giữ lại dữ liệu đã nhập nếu có lỗi -->
            <input type="text" id="fullname" name="fullname" placeholder="Nhập họ tên..."
                   value="<?= htmlspecialchars($fullname) ?>"
                   class="<?= isset($errors['fullname']) ? 'input-error' : '' ?>">
            <?php if (isset($errors['fullname'])): ?>
                <span class="error-text"><?= $errors['fullname'] ?></span>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="example@edu.vn"
                   value="<?= htmlspecialchars($email) ?>"
                   class="<?= isset($errors['email']) ? 'input-error' : '' ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="error-text"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>

        <!-- Chủ đề -->
        <div class="form-group">
            <label for="subject">Chủ đề</label>
            <select id="subject" name="subject">
                <option value="Hỗ trợ kỹ thuật" <?= $subject == 'Hỗ trợ kỹ thuật' ? 'selected' : '' ?>>Hỗ trợ kỹ thuật</option>
                <option value="Tư vấn dịch vụ" <?= $subject == 'Tư vấn dịch vụ' ? 'selected' : '' ?>>Tư vấn dịch vụ</option>
                <option value="Góp ý / Khiếu nại" <?= $subject == 'Góp ý / Khiếu nại' ? 'selected' : '' ?>>Góp ý / Khiếu nại</option>
            </select>
        </div>

        <!-- Upload ảnh đại diện -->
        <div class="form-group">
            <label for="avatar">Ảnh đại diện (JPG, PNG, GIF - Tối đa 2MB)</label>
            <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.gif"
                   class="<?= isset($errors['avatar']) ? 'input-error' : '' ?>">
            <?php if (isset($errors['avatar'])): ?>
                <span class="error-text"><?= $errors['avatar'] ?></span>
            <?php endif; ?>
        </div>

        <!-- Nội dung -->
        <div class="form-group">
            <label for="content">Nội dung</label>
            <textarea id="content" name="content" placeholder="Nhập nội dung liên hệ..."
                      class="<?= isset($errors['content']) ? 'input-error' : '' ?>"><?= htmlspecialchars($content) ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <span class="error-text"><?= $errors['content'] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>

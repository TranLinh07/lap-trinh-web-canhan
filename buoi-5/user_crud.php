<?php

$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=quizz_btl;charset=utf8mb4';
try {
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Lỗi kết nối CSDL: ' . htmlspecialchars($e->getMessage()));
}

function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$msg = '';
$editUser = ['id' => 0, 'full_name' => '', 'email' => ''];

// 1. XỬ LÝ THÊM / SỬA / XÓA (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // Xóa người dùng
    if ($act === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
            $msg = "Đã xóa tài khoản #{$id}.";
        }
    } 
    // Thêm hoặc Cập nhật người dùng
    elseif ($act === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['full_name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');

        $editUser = ['id' => $id, 'full_name' => $name, 'email' => $email];

        // Validation đầu vào
        if (mb_strlen($name, 'UTF-8') < 2) {
            $errors[] = 'Họ và tên phải có ít nhất 2 ký tự.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@hnmu\.edu\.vn$/i', $email)) {
            $errors[] = 'Email phải hợp lệ và có đuôi @hnmu.edu.vn.';
        }
        if ($id === 0 && strlen($pass) < 6) {
            $errors[] = 'Mật khẩu khi thêm mới phải có ít nhất 6 ký tự.';
        }

        // Kiểm tra trùng email (Prepared Statement)
        if (empty($errors)) {
            $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $chk->execute([$email, $id]);
            if ($chk->fetch()) {
                $errors[] = 'Email này đã tồn tại trong hệ thống.';
            }
        }

        if (empty($errors)) {
            if ($id > 0) {
                // Cập nhật
                if ($pass !== '') {
                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?');
                    $stmt->execute([$name, $email, $hash, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
                    $stmt->execute([$name, $email, $id]);
                }
                $msg = "Đã cập nhật thông tin tài khoản #{$id}.";
            } else {
                // Thêm mới
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
                $stmt->execute([$name, $email, $hash]);
                $msg = 'Đã thêm tài khoản mới thành công.';
            }
            $editUser = ['id' => 0, 'full_name' => '', 'email' => ''];
        }
    }
}

// 2. LẤY DỮ LIỆU ĐỂ SỬA (GET ?edit=id)
$editId = (int)($_GET['edit'] ?? 0);
if ($editId > 0 && empty($errors)) {
    $stmt = $pdo->prepare('SELECT id, full_name, email FROM users WHERE id = ?');
    $stmt->execute([$editId]);
    if ($row = $stmt->fetch()) {
        $editUser = $row;
    }
}

// 3. TÌM KIẾM & HIỂN THỊ DANH SÁCH (GET ?q=...)
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT id, full_name, email, created_at FROM users WHERE full_name LIKE ? OR email LIKE ? ORDER BY id DESC');
    $like = "%{$q}%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->prepare('SELECT id, full_name, email, created_at FROM users ORDER BY id DESC');
    $stmt->execute();
}
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng (CRUD + Tìm kiếm)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 24px auto; padding: 0 16px; background: #f4f6f9; }
        .box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        h2 { margin-top: 0; color: #1e3a5f; }
        input { padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; width: 100%; box-sizing: border-box; margin-top: 4px; }
        .row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        .btn { padding: 8px 14px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; font-size: 13px; }
        .btn-primary { background: #1e3a5f; color: #fff; }
        .btn-edit { background: #f0ad4e; color: #fff; }
        .btn-del { background: #d9534f; color: #fff; }
        .btn-gray { background: #6c757d; color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #1e3a5f; color: #fff; }
        .alert-ok { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
        .alert-err { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
    </style>
</head>
<body>

<div class="box">
    <h2><?= $editUser['id'] > 0 ? 'Sửa thông tin sinh viên #' . $editUser['id'] : 'Thêm tài khoản sinh viên mới' ?></h2>

    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert-err">
            <?php foreach ($errors as $err): ?><div>• <?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="user_crud.php">
        <input type="hidden" name="act" value="save">
        <input type="hidden" name="id" value="<?= (int)$editUser['id'] ?>">
        <div class="row">
            <div>
                <label>Họ và tên *</label>
                <input type="text" name="full_name" value="<?= e($editUser['full_name']) ?>" placeholder="Trần Thị Khánh Linh" required>
            </div>
            <div>
                <label>Email (@hnmu.edu.vn) *</label>
                <input type="email" name="email" value="<?= e($editUser['email']) ?>" placeholder="linh@hnmu.edu.vn" required>
            </div>
            <div>
                <label>Mật khẩu <?= $editUser['id'] > 0 ? '(Để trống nếu không đổi)' : '*' ?></label>
                <input type="password" name="password" placeholder="Ít nhất 6 ký tự">
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $editUser['id'] > 0 ? 'Cập nhật' : 'Thêm mới' ?></button>
        <?php if ($editUser['id'] > 0): ?>
            <a href="user_crud.php" class="btn btn-gray">Hủy sửa</a>
        <?php endif; ?>
    </form>
</div>

<div class="box">
    <h2>Danh sách sinh viên (<?= count($users) ?>)</h2>
    <form method="get" action="user_crud.php" style="display:flex; gap:8px; margin-bottom:12px;">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm kiếm theo họ tên hoặc email..." style="margin-top:0;">
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        <?php if ($q !== ''): ?><a href="user_crud.php" class="btn btn-gray">Xóa lọc</a><?php endif; ?>
    </form>

    <table>
        <thead>
            <tr><th>ID</th><th>Họ và tên</th><th>Email</th><th>Ngày tạo</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="5">Không tìm thấy dữ liệu phù hợp.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= (int)$u['id'] ?></td>
                        <td><?= e($u['full_name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['created_at']) ?></td>
                        <td>
                            <a href="user_crud.php?edit=<?= (int)$u['id'] ?>" class="btn btn-edit">Sửa</a>
                            <form method="post" action="user_crud.php" style="display:inline;" onsubmit="return confirm('Xóa tài khoản này?');">
                                <input type="hidden" name="act" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                <button type="submit" class="btn btn-del">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

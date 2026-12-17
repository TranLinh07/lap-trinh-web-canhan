<?php
// 1. Mảng 5 sinh viên
$students = [
    ["name" => "Nguyễn Phương Thu",   "class" => "CNTTA", "A11" => 8,   "A12" => 9,   "A2" => 7],
    ["name" => "Lê Thị Thanh Huyền",  "class" => "CNTTA", "A11" => 6,   "A12" => 9,   "A2" => 8],
    ["name" => "Nguyễn Văn Anh",      "class" => "CNTTA", "A11" => 8.5, "A12" => 7,   "A2" => 10],
    ["name" => "Nguyễn Huy Quý",      "class" => "CNTTB", "A11" => 7.5, "A12" => 8.5, "A2" => 6],
    ["name" => "Lưu Quang Trung",     "class" => "CNTTB", "A11" => 8,   "A12" => 4.8, "A2" => 5]
];

// 2. Hàm tính điểm tổng kết
function tinhdiemtk($A11, $A12, $A2) {
    return ($A11 * 0.3) + ($A12 * 0.3) + ($A2 * 0.4);
}

// 3. Hàm phân loại điểm tổng kết
function phanloaidiemtk($diemtk) {
    if ($diemtk >= 8) {
        return "giỏi";
    } elseif ($diemtk >= 6.5) {
        return "khá";
    } elseif ($diemtk >= 5) {
        return "trung bình";
    } else {
        return "không đạt";
    }
}

// 4. Xử lý & Validate Form nhập thông tin sinh viên
$errors = [];
$ketquanhap = null;
$name = $class = $A11 = $A12 = $A2 = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $A11   = trim($_POST["A11"] ?? "");
    $A12   = trim($_POST["A12"] ?? "");
    $A2    = trim($_POST["A2"] ?? "");

    if ($name === "") {
        $errors[] = "Vui lòng nhập họ tên sinh viên.";
    }
    if ($class === "") {
        $errors[] = "Vui lòng nhập tên lớp.";
    }

    $dsDiem = ["Điểm A11" => $A11, "Điểm A12" => $A12, "Điểm A2" => $A2];
    foreach ($dsDiem as $tenDiem => $giaTri) {
        if ($giaTri === "") {
            $errors[] = "Vui lòng nhập $tenDiem.";
        } elseif (!is_numeric($giaTri) || $giaTri < 0 || $giaTri > 10) {
            $errors[] = "$tenDiem phải là số từ 0 đến 10.";
        }
    }

    if (empty($errors)) {
        $diemtk = tinhdiemtk((float)$A11, (float)$A12, (float)$A2);
        $xeploai = phanloaidiemtk($diemtk);

        $ketquanhap = [
            "name"    => $name,
            "diemtk"  => $diemtk,
            "xeploai" => $xeploai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm 5 sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 850px; margin: 20px auto; line-height: 1.6; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: center; }
        th { background-color: #1976d2; color: white; }
        .box { border: 1px solid #ccc; padding: 20px; border-radius: 6px; background: #f9f9f9; }
        .form-group { margin-bottom: 12px; }
        label { display: inline-block; width: 140px; font-weight: bold; }
        input[type="text"] { padding: 6px; width: 250px; }
        button { padding: 8px 16px; background: #2e7d32; color: white; border: none; cursor: pointer; font-weight: bold; }
        .error { color: #d32f2f; background: #ffebee; padding: 10px; border-left: 4px solid #d32f2f; margin-bottom: 15px; }
        .success { color: #1b5e20; background: #e8f5e9; padding: 15px; border-left: 4px solid #2e7d32; margin-top: 15px; }
    </style>
</head>
<body>

    <!-- YÊU CẦU 1: IN RA THÔNG TIN 5 SINH VIÊN -->
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>Họ và tên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $sv): ?>
                <?php 
                    $tk = tinhdiemtk($sv["A11"], $sv["A12"], $sv["A2"]);
                    $loai = phanloaidiemtk($tk);
                ?>
                <tr>
                    <td><?= htmlspecialchars($sv["name"], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv["class"], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $sv["A11"] ?></td>
                    <td><?= $sv["A12"] ?></td>
                    <td><?= $sv["A2"] ?></td>
                    <td><strong><?= number_format($tk, 2) ?></strong></td>
                    <td><?= $loai ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- YÊU CẦU 2: FORM NHẬP THÔNG TIN SINH VIÊN -->
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <div class="box">
        <?php if (!empty($errors)): ?>
            <div class="error">
                <strong>Lỗi nhập liệu:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Tên sinh viên:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Lớp:</label>
                <input type="text" name="class" value="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A11 (30%):</label>
                <input type="text" name="A11" value="<?= htmlspecialchars($A11, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A12 (30%):</label>
                <input type="text" name="A12" value="<?= htmlspecialchars($A12, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Điểm A2 (40%):</label>
                <input type="text" name="A2" value="<?= htmlspecialchars($A2, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit">Tính kết quả</button>
        </form>

        <?php if ($ketquanhap !== null): ?>
            <div class="success">
                <h3>Kết quả sinh viên vừa nhập:</h3>
                <p><strong>Tên sinh viên:</strong> <?= htmlspecialchars($ketquanhap["name"], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Điểm tổng kết:</strong> <?= number_format($ketquanhap["diemtk"], 2) ?></p>
                <p><strong>Phân loại:</strong> <?= $ketquanhap["xeploai"] ?></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>

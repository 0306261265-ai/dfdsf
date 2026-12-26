<?php
// Trang kiểm tra môi trường
$host = getenv('DB_HOST'); $db = getenv('DB_NAME');
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", getenv('DB_USER'), getenv('DB_PASS'));
    $ver = $pdo->query('SELECT VERSION()')->fetchColumn();
    $msg = "Kết nối MySQL thành công (phiên bản $ver)";
} catch (PDOException $e) {
    $msg = 'Lỗi kết nối CSDL: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">c xzbcvxzcg
<head><meta charset="UTF-8"><title>WS Training</title></head>
<body>
  <h1>Môi trường luyện thi WorldSkills đã sẵn sàng</h1>
  <p>PHP <?= PHP_VERSION ?></p>
  <p><?= htmlspecialchars($msg) ?></p>
</body>
</html>

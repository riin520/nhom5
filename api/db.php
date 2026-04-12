<?php
// Cấu hình Database
$host = '127.0.0.1';
$db = 'comnhaongbay';
$user = 'root';
$pass = ''; // XAMPP mặc định pass rỗng
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(["status" => "error", "message" => "Lỗi kết nối CSDL: Lỗi Database (Kiểm tra xem XAMPP và MySQL đã chạy chưa, và đã tạo DB comnhaongbay chưa)"]);
    exit;
}

// Bật CORS để cho phép fetch từ frontend
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
?>

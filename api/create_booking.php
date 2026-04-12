<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (empty($data['name']) || empty($data['phone']) || empty($data['date']) || empty($data['time']) || empty($data['people'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Vui lòng điền đủ thông tin!"]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (customer_name, customer_phone, booking_date, booking_time, number_of_people) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'], 
            $data['phone'], 
            $data['date'], 
            $data['time'], 
            (int)$data['people']
        ]);

        echo json_encode(["status" => "success", "message" => "Đặt bàn thành công!"]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Lỗi hệ thống: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>

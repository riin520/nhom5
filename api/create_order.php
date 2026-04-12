<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (empty($data['name']) || empty($data['phone']) || empty($data['address']) || empty($data['paymentMethod']) || empty($data['cart'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Thiếu thông tin đơn hàng hoặc giỏ hàng trống!"]);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Tạo Orders
        $stmtOrder = $pdo->prepare("INSERT INTO orders (customer_name, customer_phone, customer_address, payment_method, total_price) VALUES (?, ?, ?, ?, ?)");
        $stmtOrder->execute([
            $data['name'],
            $data['phone'],
            $data['address'],
            $data['paymentMethod'],
            (int)$data['totalPrice']
        ]);
        $orderId = $pdo->lastInsertId();

        // 2. Tạo Order Details
        $stmtDetail = $pdo->prepare("INSERT INTO order_details (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($data['cart'] as $item) {
            $stmtDetail->execute([
                $orderId,
                $item['id'], // Cần đảm bảo frontend gửi id của món ăn
                $item['quantity'],
                $item['price']
            ]);
        }

        $pdo->commit();
        echo json_encode(["status" => "success", "message" => "Đặt hàng thành công!", "orderId" => $orderId]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Lỗi hệ thống: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
?>

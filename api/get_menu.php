<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

try {
    // Lấy tất cả món ăn cùng tên danh mục
    $stmt = $pdo->query("
        SELECT m.*, c.name as category_name 
        FROM menu_items m 
        JOIN categories c ON m.category_id = c.id
        WHERE m.is_available = 1
    ");
    $items = $stmt->fetchAll();

    // Parse lại dữ liệu cho front-end dễ dùng
    $result = array_map(function($item) {
        // Front-end yêu cầu một thuộc tính category trùng với text filter
        // "Cơm", "Canh", "Cá", "Thịt", "Rau", "Đồ Uống", "Tráng miệng" (Tráng miệng hiện viết là trángmiệng hoặc Tráng miệng tuỳ frontend)
        return [
            "id" => $item['id'],
            "name" => $item['name'],
            "price" => $item['price'],
            "category" => $item['category_name'],
            "image" => $item['image_url'] ? $item['image_url'] : '../img/2.1.png'
        ];
    }, $items);

    echo json_encode(["status" => "success", "data" => $result]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>

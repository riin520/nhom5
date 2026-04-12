CREATE DATABASE IF NOT EXISTS comnhaongbay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comnhaongbay;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    image_url VARCHAR(255),
    description TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    number_of_people INT NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    payment_method VARCHAR(100) NOT NULL,
    total_price INT NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    menu_item_id INT,
    quantity INT NOT NULL,
    price INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- Dữ liệu Mẫu (Seed Data)
INSERT INTO categories (name) VALUES 
('Cơm'), ('Canh'), ('Cá'), ('Thịt'), ('Rau'), ('Đồ Uống'), ('Tráng miệng');

-- id category: 1=Cơm, 2=Canh, 3=Cá, 4=Thịt, 5=Rau, 6=Đồ Uống, 7=Tráng miệng
INSERT INTO menu_items (category_id, name, price, image_url, description) VALUES
(4, 'Thịt luộc cà pháo', 65000, '../img/thitluoccaphao.png', 'Thịt heo luộc mềm kèm mắm tôm và cà pháo giòn.'),
(3, 'Cá bống kho tiêu', 85000, '../img/cabongkhotieu.png', 'Cá bống kho rim tiêu thơm ngon đậm đà truyền thống.'),
(2, 'Canh cua rau đay', 45000, '../img/img-monan/canh-cua-rau-day.png', 'Canh cua đồng mồng tơi rau đay giải nhiệt mùa hè.'),
(1, 'Cơm niêu', 20000, '../img/2.1.png', 'Cơm niêu truyền thống dẻo thơm.'),
(5, 'Rau muống xào tỏi', 35000, '', 'Rau muống tươi xào tỏi thơm lừng.'),
(6, 'Trà đá', 5000, '', 'Trà đá giải khát.'),
(7, 'Chè khúc bạch', 30000, '', 'Chè khúc bạch thanh mát ngọt nhẹ.');

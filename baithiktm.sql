-- Xóa database cũ nếu tồn tại
DROP DATABASE IF EXISTS baithiktm;

-- Tạo database mới
CREATE DATABASE baithiktm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE baithiktm;

-- =====================================================
-- 1. Bảng users (Người dùng)
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    password VARCHAR(100) NOT NULL,
    role INT DEFAULT 0 COMMENT '0: khách hàng, 1: admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 2. Bảng categories (Loại sản phẩm)
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) DEFAULT NULL,
    status INT DEFAULT 1 COMMENT '1: hiển thị, 0: ẩn',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. Bảng products (Sản phẩm)
-- =====================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) DEFAULT NULL,
    price DECIMAL(12,0) NOT NULL,
    price_sale DECIMAL(12,0) DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    category_id INT DEFAULT NULL,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =====================================================
-- 4. Bảng slides (Ảnh slide trang chủ)
-- =====================================================
CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(200) DEFAULT NULL,
    link VARCHAR(255) DEFAULT NULL,
    status INT DEFAULT 1 COMMENT '1: hiển thị, 0: ẩn',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 5. Bảng orders (Đơn hàng)
-- =====================================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT NOT NULL,
    total DECIMAL(12,0) NOT NULL,
    status ENUM('mới', 'đang giao', 'đã giao', 'đã hủy') DEFAULT 'mới',
    note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 6. Bảng order_details (Chi tiết đơn hàng)
-- =====================================================
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(12,0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- =====================================================
-- 7. Bảng contacts (Liên hệ khách hàng)
-- =====================================================
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    status INT DEFAULT 0 COMMENT '0: chưa liên hệ, 1: đã liên hệ',
    reply TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 8. Bảng wishlist (Sản phẩm yêu thích)
-- =====================================================
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
);

-- =====================================================
-- 9. Bảng coupons (Mã giảm giá)
-- =====================================================
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount INT NOT NULL COMMENT 'Giảm giá theo %',
    expiry_date DATE NOT NULL,
    status INT DEFAULT 1 COMMENT '1: còn hiệu lực, 0: hết hiệu lực',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 10. Bảng shipping_fees (Phí vận chuyển theo khu vực)
-- =====================================================
CREATE TABLE shipping_fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(50) NOT NULL,
    fee DECIMAL(10,0) NOT NULL,
    status INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- ================ INSERT DỮ LIỆU MẪU ================
-- =====================================================

-- Thêm tài khoản admin và khách hàng mẫu
INSERT INTO users (fullname, email, phone, address, password, role) VALUES
('Quản trị viên', 'admin@gmail.com', '0988888888', '123 Đường ABC, Quận 1, TP.HCM', MD5('123456'), 1),
('Nguyễn Văn An', 'khach1@gmail.com', '0912345678', '456 Đường XYZ, Quận 2, TP.HCM', MD5('123456'), 0),
('Trần Thị Bích', 'khach2@gmail.com', '0923456789', '789 Đường DEF, Quận 3, TP.HCM', MD5('123456'), 0),
('Lê Văn Cường', 'khach3@gmail.com', '0934567890', '321 Đường GHI, Quận 4, TP.HCM', MD5('123456'), 0);

-- Thêm loại sản phẩm
INSERT INTO categories (name, slug, status) VALUES
('Dép Nam', 'dep-nam', 1),
('Dép Nữ', 'dep-nu', 1),
('Dép Trẻ Em', 'dep-tre-em', 1),
('Dép Thể Thao', 'dep-the-thao', 1),
('Dép Văn Phòng', 'dep-van-phong', 1),
('Dép Đi Biển', 'dep-di-bien', 1),
('Dép Cao Cấp', 'dep-cao-cap', 1),
('Dép Giá Rẻ', 'dep-gia-re', 1);

-- Thêm sản phẩm
INSERT INTO products (name, slug, price, price_sale, image, description, category_id, view_count) VALUES
('Dép Nam Cao Cấp Đế Bánh Mì', 'dep-nam-cao-cap-de-banh-mi', 350000, 279000, 'dep1.jpg', 'Dép nam cao cấp với đế bánh mì siêu êm, chống trơn trượt tốt. Chất liệu cao su tự nhiên, bền bỉ theo thời gian. Phù hợp đi chơi, đi làm, đi biển.', 1, 150),
('Dép Nam Thể Thao Chống Trơn', 'dep-nam-the-thao-chong-tron', 280000, 199000, 'dep2.jpg', 'Dép nam thể thao với đế chống trơn đặc biệt, thích hợp đi chơi thể thao, dã ngoại. Thiết kế thể thao năng động, trẻ trung.', 4, 98),
('Dép Nữ Thời Trang Đế Xu', 'dep-nu-thoi-trang-de-xu', 320000, 259000, 'dep3.jpg', 'Dép nữ thời trang với đế xu cao cấp, thiết kế thanh lịch, tinh tế. Phối màu đẹp mắt, phù hợp với nhiều phong cách thời trang.', 2, 210),
('Dép Nữ Đế Bánh Mì Cao Cấp', 'dep-nu-de-banh-mi-cao-cap', 380000, 299000, 'dep4.jpg', 'Dép nữ đế bánh mì cao cấp, êm chân, chống mỏi. Màu sắc đa dạng, phong cách Hàn Quốc đang được ưa chuộng.', 2, 312),
('Dép Trẻ Em Họa Tiết Hoạt Hình', 'dep-tre-em-hoa-tiet-hoat-hinh', 150000, 99000, 'dep5.jpg', 'Dép trẻ em với họa tiết hoạt hình dễ thương, chất liệu an toàn cho bé. Đế mềm, nhẹ, thoải mái khi mang.', 3, 76),
('Dép Nữ Xinh Xắn Nơ Nơ', 'dep-nu-xinh-xan-no-no', 220000, 169000, 'dep6.jpg', 'Dép nữ với thiết kế nơ xinh xắn, chất liệu simili cao cấp. Êm chân, nhẹ nhàng, phù hợp đi dạo phố.', 2, 88),
('Dép Nam Văn Phòng Lịch Lãm', 'dep-nam-van-phong-lich-lam', 450000, 349000, 'dep7.jpg', 'Dép nam phong cách văn phòng, thiết kế lịch lãm, sang trọng. Đế da cao cấp, thoáng khí, thích hợp mang trong môi trường công sở.', 5, 45),
('Dép Đi Biển Chống Nước', 'dep-di-bien-chong-nuoc', 180000, 129000, 'dep8.jpg', 'Dép đi biển chống nước tốt, nhẹ, nhanh khô. Thiết kế đơn giản nhưng bắt mắt, nhiều màu sắc.', 6, 67),
('Dép Cao Cấp Hàng Hiệu', 'dep-cao-cap-hang-hieu', 890000, 690000, 'dep9.jpg', 'Dép cao cấp hàng hiệu, chất liệu da thật 100%. Sang trọng, đẳng cấp, khẳng định phong cách của bạn.', 7, 34),
('Dép Giá Rẻ Sinh Viên', 'dep-gia-re-sinh-vien', 99000, 69000, 'dep10.jpg', 'Dép giá rẻ dành cho sinh viên, học sinh. Chất lượng tốt, giá cả phải chăng, nhiều mẫu mã đẹp.', 8, 123),
('Dép Nam Da Thật Cao Cấp', 'dep-nam-da-that-cao-cap', 550000, 429000, 'dep11.jpg', 'Dép nam da thật cao cấp, thoải mái, sang trọng. Đế chống trơn, êm chân.', 1, 56),
('Dép Nữ Công Sở Thanh Lịch', 'dep-nu-cong-so-thanh-lich', 350000, 279000, 'dep12.jpg', 'Dép nữ công sở thanh lịch, thiết kế tinh tế, phù hợp với môi trường văn phòng.', 2, 89);

-- Thêm slide
INSERT INTO slides (image, title, link, status) VALUES
('slide1.jpg', 'Siêu sale - Giảm đến 50%', 'sanpham.php', 1),
('slide2.jpg', 'Miễn phí vận chuyển', 'sanpham.php', 1),
('slide3.jpg', 'Dép mới về - Chất lượng cao', 'sanpham.php', 1),
('slide4.jpg', 'Black Friday - Giá sốc', 'sanpham.php', 1);

-- Thêm mã giảm giá
INSERT INTO coupons (code, discount, expiry_date, status) VALUES
('SALE10', 10, DATE_ADD(NOW(), INTERVAL 30 DAY), 1),
('SALE20', 20, DATE_ADD(NOW(), INTERVAL 15 DAY), 1),
('SALE50', 50, DATE_ADD(NOW(), INTERVAL 7 DAY), 1),
('WELCOME', 15, DATE_ADD(NOW(), INTERVAL 90 DAY), 1),
('FREESHIP', 5, DATE_ADD(NOW(), INTERVAL 60 DAY), 1);

-- Thêm phí vận chuyển
INSERT INTO shipping_fees (city, fee, status) VALUES
('Hồ Chí Minh', 20000, 1),
('Hà Nội', 25000, 1),
('Đà Nẵng', 30000, 1),
('Cần Thơ', 35000, 1),
('Hải Phòng', 30000, 1),
('Khác', 50000, 1);

-- Thêm đơn hàng mẫu
INSERT INTO orders (user_id, fullname, email, phone, address, total, status, note, created_at) VALUES
(2, 'Nguyễn Văn An', 'khach1@gmail.com', '0912345678', '456 Đường XYZ, Quận 2, TP.HCM', 478000, 'đã giao', 'Giao hàng giờ hành chính', '2024-01-15 10:30:00'),
(2, 'Nguyễn Văn An', 'khach1@gmail.com', '0912345678', '456 Đường XYZ, Quận 2, TP.HCM', 279000, 'đang giao', NULL, '2024-01-20 14:15:00'),
(3, 'Lê Văn Viên', 'khach2@gmail.com', '0923456789', '789 Đường DEF, Quận 3, TP.HCM', 598000, 'mới', 'Gọi trước khi giao', '2024-01-18 09:45:00'),
(4, 'Lê Văn Cường', 'khach3@gmail.com', '0934567890', '321 Đường GHI, Quận 4, TP.HCM', 129000, 'đã hủy', 'Đã hủy vì khách đổi ý', '2024-01-10 16:20:00');

-- Thêm chi tiết đơn hàng mẫu
INSERT INTO order_details (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 279000),
(1, 3, 1, 199000),
(2, 4, 1, 279000),
(3, 6, 2, 169000),
(3, 10, 2, 69000),
(3, 8, 1, 129000),
(4, 5, 2, 99000);

-- Thêm sản phẩm yêu thích mẫu
INSERT INTO wishlist (user_id, product_id) VALUES
(2, 1),
(2, 4),
(2, 8),
(3, 2),
(3, 6),
(4, 5),
(4, 10);

-- Thêm liên hệ mẫu
INSERT INTO contacts (email, content, status, reply, created_at) VALUES
('khach1@gmail.com', 'Cho hỏi shop có ship đi tỉnh không ạ?', 1, 'Dạ shop ship toàn quốc ạ. Phí ship 30k-50k tùy khu vực.', '2024-01-05 08:30:00'),
('khach2@gmail.com', 'Sản phẩm dép nữ size 36 còn không ạ?', 1, 'Dạ còn ạ. Bạn có thể đặt online nhé.', '2024-01-08 10:15:00'),
('khach3@gmail.com', 'Shop ơi, đổi hàng thế nào ạ?', 0, NULL, '2024-01-20 14:45:00'),
('nguyenvana@gmail.com', 'Cảm ơn shop, dép đẹp lắm ạ!', 0, NULL, '2024-01-19 09:20:00');

-- =====================================================
-- ==================== KIỂM TRA ======================
-- =====================================================

-- Hiển thị thông báo hoàn tất
SELECT '✅ Database baithiktm đã được tạo thành công!' as message;
SELECT '📊 Số bảng: 10' as info;
SELECT '👥 Số user: 4' as info;
SELECT '📁 Số loại SP: 8' as info;
SELECT '👟 Số sản phẩm: 12' as info;
SELECT '🛒 Số đơn hàng: 4' as info;

-- Hiển thị danh sách bảng
SHOW TABLES;
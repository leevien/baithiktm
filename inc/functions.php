<?php
require_once 'config.php';

// Lấy danh sách loại sản phẩm cho menu
function getCategories() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM categories WHERE status = 1 ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy sản phẩm mới
function getNewProducts($limit = 8) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy sản phẩm khuyến mãi
function getSaleProducts($limit = 8) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE price_sale > 0 ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy tất cả sản phẩm
function getAllProducts($limit = 12, $offset = 0) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT $limit OFFSET $offset");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Tìm kiếm sản phẩm
function searchProducts($keyword) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE :keyword");
    $stmt->execute(['keyword' => "%$keyword%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy sản phẩm theo loại
function getProductsByCategory($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = :category_id");
    $stmt->execute(['category_id' => $category_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy chi tiết sản phẩm
function getProductDetail($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Lấy slide
function getSlides() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM slides WHERE status = 1 ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Gửi email
function sendEmail($to, $subject, $message) {
    require_once 'PHPMailer/PHPMailer.php';
    require_once 'PHPMailer/SMTP.php';
    require_once 'PHPMailer/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@gmail.com'; // Thay email của bạn
        $mail->Password = 'your_password'; // Thay mật khẩu
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        
        $mail->setFrom('your_email@gmail.com', 'Shop Bán Dép');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        
        $mail->send();
        return true;
    } catch(Exception $e) {
        return false;
    }
}

// Kiểm tra đăng nhập admin
function isAdmin() {
    return isset($_SESSION['user_id']) && $_SESSION['role'] == 1;
}

function isLogin() {
    return isset($_SESSION['user_id']);
}

// Chuyển hướng
function redirect($url) {
    header("Location: $url");
    exit();
}
?>
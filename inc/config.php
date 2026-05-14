<?php
// ==================== CẤU HÌNH HỆ THỐNG ====================

// Bật hiển thị lỗi (tắt khi deploy)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cấu hình thời gian
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Cấu hình database
define('DB_HOST', 'localhost');
define('DB_NAME', 'baithiktm');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Cấu hình website
define('SITE_NAME', 'Shop Bán Dép');
define('SITE_URL', 'http://localhost/baithiktm/');
define('ADMIN_EMAIL', 'admin@shopbandep.com');

// Kết nối database bằng PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $conn = new PDO($dsn, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("❌ Kết nối database thất bại: " . $e->getMessage());
}

// Khởi tạo session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================== HÀM KIỂM TRA ====================

function isLogin() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] == 1;
}

function isUser() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] == 0;
}

function getCurrentUser() {
    if(isLogin()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

// ==================== HÀM LẤY DỮ LIỆU ====================

function getCategories() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM categories WHERE status = 1 ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getNewProducts($limit = 8) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getSaleProducts($limit = 8) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE price_sale > 0 ORDER BY created_at DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllProducts($limit = 12) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function searchProducts($keyword) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE :keyword ORDER BY id DESC");
    $keyword = "%$keyword%";
    $stmt->bindParam(':keyword', $keyword);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getProductsByCategory($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = :category_id ORDER BY id DESC");
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getSlides() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM slides WHERE status = 1 ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCategoryName($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT name FROM categories WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $cat = $stmt->fetch();
    return $cat ? $cat['name'] : 'Chưa phân loại';
}

function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, fullname, email, phone, address, role, created_at FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getWishlist($user_id) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT p.*, w.created_at as wishlist_date 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        WHERE w.user_id = :user_id 
        ORDER BY w.created_at DESC
    ");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getOrdersByUser($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getOrderDetails($order_id) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT od.*, p.name, p.image 
        FROM order_details od 
        JOIN products p ON od.product_id = p.id 
        WHERE od.order_id = :order_id
    ");
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ==================== HÀM GIỎ HÀNG ====================

function getCart() {
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function addToCart($product_id, $quantity = 1) {
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function removeFromCart($product_id) {
    unset($_SESSION['cart'][$product_id]);
}

function updateCart($product_id, $quantity) {
    if($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function getCartItems() {
    $items = [];
    $total = 0;
    
    if(!empty($_SESSION['cart'])) {
        global $conn;
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $price = $product['price_sale'] > 0 ? $product['price_sale'] : $product['price'];
            $subtotal = $price * $qty;
            $total += $subtotal;
            
            $items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'image' => $product['image'],
                'price' => $price,
                'quantity' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
    
    return ['items' => $items, 'total' => $total];
}

function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// ==================== HÀM XỬ LÝ ====================

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

function back() {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

function formatPrice($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

function createSlug($string) {
    $string = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $string);
    $string = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $string);
    $string = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $string);
    $string = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $string);
    $string = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $string);
    $string = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $string);
    $string = preg_replace("/(đ)/", 'd', $string);
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function getFlash($key) {
    if(isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}
?>
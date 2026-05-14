<?php
require_once 'inc/config.php';

// Khởi tạo giỏ hàng
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Thêm sản phẩm vào giỏ
if(isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
    
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    
    setFlash('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    header("Location: giohang.php");
    exit();
}

// Cập nhật giỏ hàng
if(isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        if($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    setFlash('success', 'Đã cập nhật giỏ hàng!');
    header("Location: giohang.php");
    exit();
}

// Xóa sản phẩm
if(isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    header("Location: giohang.php");
    exit();
}

// Lấy sản phẩm trong giỏ
$cart_items = [];
$total = 0;

if(!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $price = $product['price_sale'] > 0 ? $product['price_sale'] : $product['price'];
        $subtotal = $price * $qty;
        $total += $subtotal;
        
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'image' => $product['image'],
            'price' => $price,
            'old_price' => $product['price'],
            'quantity' => $qty,
            'subtotal' => $subtotal
        ];
    }
}

// Lấy sản phẩm gợi ý (có thể bạn cũng thích) - KHÔNG TRÙNG VỚI SẢN PHẨM TRONG GIỎ
$suggestions = [];
if(!empty($cart_items)) {
    $cart_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($cart_ids), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id NOT IN ($placeholders) ORDER BY RAND() LIMIT 4");
    $stmt->execute($cart_ids);
    $suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY RAND() LIMIT 4");
    $stmt->execute();
    $suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Shop Bán Dép</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo a {
            color: white;
            font-size: 24px;
            text-decoration: none;
            font-weight: bold;
        }
        
        .logo a i {
            color: #ff6600;
        }
        
        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            transition: 0.3s;
        }
        
        .nav a:hover {
            color: #ff6600;
        }
        
        /* Cart Page */
        .page-title {
            margin: 30px 0;
        }
        
        .page-title h2 {
            font-size: 28px;
            color: #1a1a2e;
        }
        
        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        
        /* Cart Table */
        .cart-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .cart-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .cart-table th {
            padding: 15px;
            text-align: center;
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .cart-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: left;
        }
        
        .product-info img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-info h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .product-info h4 a {
            color: #2c3e50;
            text-decoration: none;
        }
        
        .product-info h4 a:hover {
            color: #ff6600;
        }
        
        .quantity-input {
            width: 70px;
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        
        .price-current {
            color: #ff6600;
            font-weight: bold;
            font-size: 16px;
        }
        
        .price-old {
            text-decoration: line-through;
            color: #999;
            font-size: 12px;
            margin-left: 5px;
        }
        
        .btn-remove {
            color: #dc3545;
            font-size: 18px;
            transition: 0.3s;
        }
        
        .btn-remove:hover {
            color: #c82333;
        }
        
        /* Cart Summary */
        .cart-summary {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .cart-summary h3 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff6600;
            display: inline-block;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            font-size: 18px;
            font-weight: bold;
            color: #ff6600;
            border-top: 2px solid #eee;
            margin-top: 10px;
        }
        
        .btn-checkout {
            width: 100%;
            background: #ff6600;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }
        
        .btn-checkout:hover {
            background: #e55a00;
            transform: translateY(-2px);
        }
        
        .btn-update {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .btn-update:hover {
            background: #1a1a2e;
        }
        
        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 12px;
        }
        
        .empty-cart i {
            font-size: 70px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-cart h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .empty-cart p {
            color: #666;
            margin-bottom: 20px;
        }
        
        /* Suggestions Section */
        .suggestions-section {
            margin-top: 50px;
        }
        
        .suggestions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .suggestions-header h3 {
            font-size: 22px;
            color: #1a1a2e;
        }
        
        .suggestions-header h3 i {
            color: #ff6600;
            margin-right: 8px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-info h4 {
            font-size: 14px;
            margin-bottom: 8px;
            height: 40px;
            overflow: hidden;
        }
        
        .product-info h4 a {
            color: #2c3e50;
            text-decoration: none;
        }
        
        .product-info h4 a:hover {
            color: #ff6600;
        }
        
        .product-price {
            margin-bottom: 10px;
        }
        
        .product-price .price {
            color: #ff6600;
            font-size: 16px;
            font-weight: bold;
        }
        
        .product-price .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 12px;
            margin-left: 5px;
        }
        
        .btn-add-cart {
            display: inline-block;
            background: #ff6600;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
            width: 100%;
            text-align: center;
        }
        
        .btn-add-cart:hover {
            background: #e55a00;
        }
        
        /* Alert */
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }
        
        .alert-success {
            background: #28a745;
            color: white;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Footer */
        .footer {
            background: #1a1a2e;
            color: #aaa;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .cart-table {
                overflow-x: auto;
            }
            .cart-table table {
                min-width: 600px;
            }
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="container flex-between">
        <div class="logo">
            <a href="index.php"><i class="fas fa-shoe-prints"></i> Shop Bán Dép</a>
        </div>
        <div class="nav">
            <a href="index.php">Trang chủ</a>
            <a href="sanpham.php">Sản phẩm</a>
            <a href="yeuthich.php">Yêu thích</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="dangnhap.php">Đăng nhập</a>
            <?php endif; ?>
            <a href="giohang.php">Giỏ hàng (<span id="cartCount"><?php echo getCartCount(); ?></span>)</a>
        </div>
    </div>
</header>

<main>
    <div class="container">
        <div class="page-title">
            <h2><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h2>
        </div>
        
        <!-- Flash message -->
        <?php if(hasFlash('success')): ?>
            <div class="alert alert-success" id="flashMessage">
                <i class="fas fa-check-circle"></i> <?php echo getFlash('success'); ?>
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('flashMessage')?.remove();
                }, 3000);
            </script>
        <?php endif; ?>
        
        <?php if(empty($cart_items)): ?>
            <!-- Giỏ hàng trống -->
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Giỏ hàng trống</h3>
                <p>Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="sanpham.php" class="btn-checkout" style="display: inline-block; width: auto; padding: 12px 30px;">
                    <i class="fas fa-shopping-bag"></i> Mua sắm ngay
                </a>
            </div>
        <?php else: ?>
            <!-- Có sản phẩm trong giỏ -->
            <div class="cart-container">
                <div class="cart-table">
                    <form method="POST">
                        <table>
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cart_items as $item): ?>
                                <tr>
                                    <td class="product-info">
                                        <img src="uploads/<?php echo $item['image']; ?>" onerror="this.src='https://via.placeholder.com/70'">
                                        <div>
                                            <h4><a href="chitiet.php?id=<?php echo $item['id']; ?>"><?php echo $item['name']; ?></a></h4>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-current"><?php echo number_format($item['price']); ?>đ</span>
                                        <?php if($item['price'] < $item['old_price']): ?>
                                            <span class="price-old"><?php echo number_format($item['old_price']); ?>đ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0" max="99" class="quantity-input">
                                    </td>
                                    <td class="price-current"><?php echo number_format($item['subtotal']); ?>đ</td>
                                    <td>
                                        <a href="?remove=<?php echo $item['id']; ?>" class="btn-remove" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div style="padding: 15px; text-align: right;">
                            <button type="submit" name="update_cart" class="btn-update">
                                <i class="fas fa-sync-alt"></i> Cập nhật giỏ hàng
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="cart-summary">
                    <h3>Thông tin đơn hàng</h3>
                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($total); ?>đ</span>
                    </div>
                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span>30.000đ</span>
                    </div>
                    <div class="summary-total">
                        <span>Tổng cộng:</span>
                        <span><?php echo number_format($total + 30000); ?>đ</span>
                    </div>
                    <a href="thanhtoan.php" class="btn-checkout">
                        <i class="fas fa-credit-card"></i> Tiến hành thanh toán
                    </a>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Có thể bạn cũng thích - SẢN PHẨM GỢI Ý -->
        <?php if(!empty($suggestions)): ?>
        <div class="suggestions-section">
            <div class="suggestions-header">
                <h3><i class="fas fa-heart"></i> Có thể bạn cũng thích</h3>
                <a href="sanpham.php" style="color: #ff6600;">Xem tất cả →</a>
            </div>
            <div class="product-grid">
                <?php foreach($suggestions as $sp): ?>
                <div class="product-card">
                    <a href="chitiet.php?id=<?php echo $sp['id']; ?>">
                        <img src="uploads/<?php echo $sp['image']; ?>" onerror="this.src='https://via.placeholder.com/200'">
                    </a>
                    <div class="product-info">
                        <h4><a href="chitiet.php?id=<?php echo $sp['id']; ?>"><?php echo $sp['name']; ?></a></h4>
                        <div class="product-price">
                            <?php if($sp['price_sale'] > 0): ?>
                                <span class="price"><?php echo number_format($sp['price_sale']); ?>đ</span>
                                <span class="old-price"><?php echo number_format($sp['price']); ?>đ</span>
                            <?php else: ?>
                                <span class="price"><?php echo number_format($sp['price']); ?>đ</span>
                            <?php endif; ?>
                        </div>
                        <a href="?add=<?php echo $sp['id']; ?>" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; 2024 Shop Bán Dép - All rights reserved.</p>
    </div>
</footer>

</body>
</html>
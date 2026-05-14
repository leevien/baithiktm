<?php
require_once 'inc/config.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'yeuthich.php';
    header("Location: dangnhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Thêm vào yêu thích
if(isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    
    // Kiểm tra đã có chưa
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = :user_id AND product_id = :product_id");
    $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
    
    if($stmt->rowCount() == 0) {
        $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (:user_id, :product_id)");
        if($stmt->execute(['user_id' => $user_id, 'product_id' => $product_id])) {
            $message = "Đã thêm vào danh sách yêu thích!";
        }
    } else {
        $message = "Sản phẩm đã có trong danh sách yêu thích!";
    }
    header("Location: yeuthich.php");
    exit();
}

// Xóa khỏi yêu thích
if(isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = :user_id AND product_id = :product_id");
    $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
    header("Location: yeuthich.php");
    exit();
}

// Lấy danh sách yêu thích
$stmt = $conn->prepare("
    SELECT p.*, w.created_at as wishlist_date 
    FROM wishlist w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = :user_id 
    ORDER BY w.created_at DESC
");
$stmt->execute(['user_id' => $user_id]);
$wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm yêu thích - Shop Bán Dép</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        /* Header */
        header {
            background: #2c3e50;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo a {
            color: white;
            text-decoration: none;
            font-size: 24px;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 10px;
        }
        nav ul li a:hover {
            color: #ff6600;
        }
        .cart-count {
            background: #ff6600;
            padding: 2px 6px;
            border-radius: 50%;
            font-size: 12px;
            margin-left: 5px;
        }
        .search-box input {
            padding: 8px;
            border: none;
            border-radius: 5px;
        }
        .search-box button {
            padding: 8px 15px;
            background: #ff6600;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        /* Main Content */
        main {
            min-height: 500px;
            padding: 30px 0;
        }
        .page-title {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title h2 {
            color: #2c3e50;
        }
        .page-title a {
            color: #666;
            text-decoration: none;
        }
        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .product-info {
            padding: 15px;
        }
        .product-info h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .product-info h3 a {
            color: #2c3e50;
            text-decoration: none;
        }
        .product-price {
            margin-bottom: 10px;
        }
        .sale-price {
            color: #ff6600;
            font-size: 18px;
            font-weight: bold;
        }
        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 14px;
            margin-left: 10px;
        }
        .price {
            color: #ff6600;
            font-size: 18px;
            font-weight: bold;
        }
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .btn-view, .btn-cart, .btn-remove {
            flex: 1;
            text-align: center;
            padding: 8px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-view {
            background: #f0f0f0;
            color: #333;
        }
        .btn-cart {
            background: #ff6600;
            color: white;
        }
        .btn-remove {
            background: #dc3545;
            color: white;
        }
        .empty-wishlist {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 10px;
        }
        .empty-wishlist i {
            font-size: 80px;
            color: #ccc;
            margin-bottom: 20px;
        }
        .empty-wishlist h3 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .empty-wishlist p {
            color: #666;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: #ff6600;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }
        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="container">
        <div class="logo">
            <a href="index.php"><i class="fas fa-shoe-prints"></i> Shop Bán Dép</a>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="sanpham.php">Sản phẩm</a></li>
                <li><a href="yeuthich.php">Yêu thích</a></li>
                <li><a href="lienhe.php">Liên hệ</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="khachhang/donhang.php">Đơn hàng</a></li>
                    <li><a href="khachhang/thongtin.php">Tài khoản</a></li>
                    <li><a href="logout.php">Đăng xuất</a></li>
                <?php else: ?>
                    <li><a href="dangnhap.php">Đăng nhập</a></li>
                    <li><a href="dangky.php">Đăng ký</a></li>
                <?php endif; ?>
                <li><a href="giohang.php">Giỏ hàng <span class="cart-count"><?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?></span></a></li>
            </ul>
        </nav>
        <div class="search-box">
            <form action="index.php" method="GET">
                <input type="text" name="keyword" placeholder="Tìm kiếm...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</header>

<main>
    <div class="container">
        <div class="page-title">
            <h2><i class="fas fa-heart" style="color: #ff4444;"></i> Sản phẩm yêu thích</h2>
            <p><a href="index.php">Trang chủ</a> / Yêu thích</p>
        </div>
        
        <?php if(empty($wishlist)): ?>
            <div class="empty-wishlist">
                <i class="fas fa-heart-broken"></i>
                <h3>Chưa có sản phẩm yêu thích</h3>
                <p>Hãy khám phá và thêm những sản phẩm bạn yêu thích vào đây nhé!</p>
                <a href="sanpham.php" class="btn-primary"><i class="fas fa-shopping-bag"></i> Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach($wishlist as $item): ?>
                    <div class="product-card">
                        <a href="chitiet.php?id=<?php echo $item['id']; ?>">
                            <?php if($item['image'] && file_exists('uploads/'.$item['image'])): ?>
                                <img src="uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x300?text=No+Image" alt="<?php echo $item['name']; ?>">
                            <?php endif; ?>
                        </a>
                        <div class="product-info">
                            <h3><a href="chitiet.php?id=<?php echo $item['id']; ?>"><?php echo $item['name']; ?></a></h3>
                            <div class="product-price">
                                <?php if($item['price_sale'] > 0): ?>
                                    <span class="sale-price"><?php echo number_format($item['price_sale']); ?>đ</span>
                                    <span class="old-price"><?php echo number_format($item['price']); ?>đ</span>
                                <?php else: ?>
                                    <span class="price"><?php echo number_format($item['price']); ?>đ</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="chitiet.php?id=<?php echo $item['id']; ?>" class="btn-view"><i class="fas fa-eye"></i> Xem</a>
                                <a href="giohang.php?add=<?php echo $item['id']; ?>" class="btn-cart"><i class="fas fa-shopping-cart"></i> Mua</a>
                                <a href="yeuthich.php?remove=<?php echo $item['id']; ?>" class="btn-remove" onclick="return confirm('Bạn có muốn xóa khỏi danh sách yêu thích?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <div class="container">
        <p>&copy; 2024 Shop Bán Dép - All rights reserved.</p>
    </div>
</footer>

</body>
</html>
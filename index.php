<?php
require_once 'inc/config.php';

// Lấy dữ liệu cho trang chủ
$stmt = $conn->prepare("SELECT * FROM slides WHERE status = 1 ORDER BY id DESC LIMIT 3");
$stmt->execute();
$slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM products WHERE price_sale > 0 ORDER BY id DESC LIMIT 8");
$stmt->execute();
$saleProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 8");
$stmt->execute();
$newProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM products ORDER BY view_count DESC LIMIT 8");
$stmt->execute();
$featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Trang chủ - Shop Bán Dép';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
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
        
        /* ========== HEADER ========== */
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .header-top {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 8px 0;
            font-size: 13px;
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
        
        .header-top a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            margin: 0 10px;
            transition: 0.3s;
        }
        
        .header-top a:hover {
            color: #ff6600;
        }
        
        .header-main {
            padding: 15px 0;
        }
        
        .logo a {
            font-size: 28px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .logo a i {
            color: #ff6600;
            margin-right: 8px;
        }
        
        .logo span {
            font-size: 11px;
            color: #ff6600;
            display: block;
            margin-top: -5px;
        }
        
        /* Menu */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .nav-menu li a {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            font-weight: 500;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .nav-menu li a:hover {
            background: rgba(255,102,0,0.2);
            color: #ff6600;
        }
        
        /* Cart */
        .cart-icon a {
            background: #ff6600;
            padding: 10px 18px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cart-icon a:hover {
            background: #e55a00;
        }
        
        .cart-count {
            background: white;
            color: #ff6600;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Search */
        .search-form {
            display: flex;
        }
        
        .search-form input {
            padding: 10px 15px;
            border: none;
            border-radius: 30px 0 0 30px;
            width: 250px;
            font-size: 14px;
        }
        
        .search-form button {
            padding: 10px 18px;
            background: #ff6600;
            border: none;
            border-radius: 0 30px 30px 0;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .search-form button:hover {
            background: #e55a00;
        }
        
        /* ========== SLIDER ========== */
        .slider {
            position: relative;
            height: 500px;
            overflow: hidden;
            margin-bottom: 50px;
        }
        
        .slider-container {
            display: flex;
            transition: transform 0.5s ease;
            height: 100%;
        }
        
        .slide {
            min-width: 100%;
            position: relative;
        }
        
        .slide img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }
        
        .slide-content {
            position: absolute;
            top: 50%;
            left: 10%;
            transform: translateY(-50%);
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .slide-content h2 {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .slide-content p {
            font-size: 20px;
            margin-bottom: 25px;
        }
        
        .slide-content .btn {
            background: #ff6600;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .slide-content .btn:hover {
            background: #e55a00;
            transform: scale(1.05);
        }
        
        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s;
            z-index: 10;
        }
        
        .slider-btn:hover {
            background: #ff6600;
        }
        
        .slider-btn.prev {
            left: 20px;
        }
        
        .slider-btn.next {
            right: 20px;
        }
        
        /* ========== SECTIONS ========== */
        .section {
            margin-bottom: 60px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-header h2 {
            font-size: 32px;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .section-header .line {
            width: 60px;
            height: 3px;
            background: #ff6600;
            margin: 0 auto;
        }
        
        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }
        
        .badge-sale {
            background: #ff4444;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-hot {
            background: #ff6600;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }
        
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: 0.5s;
        }
        
        .product-card:hover img {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 18px;
        }
        
        .product-info h3 {
            font-size: 16px;
            margin-bottom: 10px;
            height: 42px;
            overflow: hidden;
        }
        
        .product-info h3 a {
            color: #2c3e50;
            text-decoration: none;
        }
        
        .product-info h3 a:hover {
            color: #ff6600;
        }
        
        .product-price {
            margin-bottom: 12px;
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
            margin-left: 8px;
        }
        
        .price {
            color: #ff6600;
            font-size: 18px;
            font-weight: bold;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-cart {
            flex: 1;
            background: #ff6600;
            color: white;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }
        
        .btn-cart:hover {
            background: #e55a00;
        }
        
        .btn-wishlist {
            background: #f0f0f0;
            color: #ff4444;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .btn-wishlist:hover {
            background: #ffe0e0;
        }
        
        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin: 50px 0;
            text-align: center;
        }
        
        .feature {
            background: white;
            padding: 30px;
            border-radius: 12px;
            transition: 0.3s;
        }
        
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature i {
            font-size: 40px;
            color: #ff6600;
            margin-bottom: 15px;
        }
        
        .feature h3 {
            margin-bottom: 8px;
            color: #1a1a2e;
        }
        
        .feature p {
            color: #666;
            font-size: 14px;
        }
        
        /* Banner */
        .banner {
            background: linear-gradient(135deg, #ff6600, #ff9933);
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            color: white;
            margin: 50px 0;
        }
        
        .banner h2 {
            font-size: 36px;
            margin-bottom: 15px;
        }
        
        .banner p {
            margin-bottom: 25px;
            font-size: 18px;
        }
        
        .banner .btn {
            background: white;
            color: #ff6600;
            padding: 12px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        
        .banner .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Footer */
        .footer {
            background: #1a1a2e;
            color: #aaa;
            margin-top: 60px;
            padding: 50px 0 20px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-col h4 {
            color: white;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 10px;
        }
        
        .footer-col ul li a {
            color: #aaa;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .footer-col ul li a:hover {
            color: #ff6600;
            padding-left: 5px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-links a {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .social-links a:hover {
            background: #ff6600;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .features {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .search-form input {
                width: 180px;
            }
        }
        
        @media (max-width: 576px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
            .features {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .slider {
                height: 300px;
            }
            .slide img {
                height: 300px;
            }
            .slide-content h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<!-- ========== HEADER ========== -->
<header class="header">
    <div class="header-top">
        <div class="container flex-between">
            <div>
                <i class="fas fa-phone-alt"></i> Hotline: 0123 456 789
                <i class="fas fa-envelope" style="margin-left: 15px;"></i> support@shopbandep.com
            </div>
            <div>
                <a href="#"><i class="fas fa-truck"></i> Tra cứu đơn hàng</a>
                <a href="lienhe.php"><i class="fas fa-headset"></i> Liên hệ</a>
            </div>
        </div>
    </div>
    
    <div class="header-main">
        <div class="container flex-between">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-shoe-prints"></i> Shop Bán Dép
                </a>
                <span>Chất lượng - Uy tín - Giá tốt</span>
            </div>
            
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="sanpham.php"><i class="fas fa-shopping-bag"></i> Sản phẩm</a></li>
                <li><a href="yeuthich.php"><i class="fas fa-heart"></i> Yêu thích</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất (<?php echo $_SESSION['user_name']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="dangnhap.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                    <li><a href="dangky.php"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
                <?php endif; ?>
                <li class="cart-icon">
                    <a href="giohang.php">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng
                        <span class="cart-count"><?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?></span>
                    </a>
                </li>
            </ul>
            
            <div class="search-form">
                <form action="index.php" method="GET">
                    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</header>

<!-- ========== MAIN CONTENT ========== -->
<main>

<!-- Slider -->
<div class="slider">
    <div class="slider-container" id="sliderContainer">
        <?php if(!empty($slides)): ?>
            <?php foreach($slides as $index => $slide): ?>
            <div class="slide">
                <img src="uploads/<?php echo $slide['image']; ?>" alt="<?php echo $slide['title']; ?>">
                <div class="slide-content">
                    <h2><?php echo $slide['title']; ?></h2>
                    <p>Giảm giá sốc - Giao hàng miễn phí</p>
                    <a href="sanpham.php" class="btn">Mua ngay →</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="slide">
                <img src="https://via.placeholder.com/1200x500?text=Shop+Ban+Dep" alt="Slide">
                <div class="slide-content">
                    <h2>Chào mừng đến với Shop Bán Dép</h2>
                    <p>Sản phẩm chất lượng - Giá tốt nhất</p>
                    <a href="sanpham.php" class="btn">Mua ngay →</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <button class="slider-btn prev" onclick="prevSlide()">❮</button>
    <button class="slider-btn next" onclick="nextSlide()">❯</button>
</div>

<div class="container">

    <!-- Features -->
    <div class="features">
        <div class="feature">
            <i class="fas fa-shipping-fast"></i>
            <h3>Miễn phí vận chuyển</h3>
            <p>Cho đơn hàng từ 500.000đ</p>
        </div>
        <div class="feature">
            <i class="fas fa-undo-alt"></i>
            <h3>Đổi trả trong 7 ngày</h3>
            <p>Miễn phí đổi trả</p>
        </div>
        <div class="feature">
            <i class="fas fa-shield-alt"></i>
            <h3>Hàng chính hãng</h3>
            <p>Cam kết 100% chính hãng</p>
        </div>
        <div class="feature">
            <i class="fas fa-headset"></i>
            <h3>Hỗ trợ 24/7</h3>
            <p>Tư vấn nhiệt tình</p>
        </div>
    </div>
    
    <!-- Sản phẩm khuyến mãi -->
    <?php if(!empty($saleProducts)): ?>
    <div class="section">
        <div class="section-header">
            <h2>🔥 Sản phẩm khuyến mãi</h2>
            <div class="line"></div>
        </div>
        <div class="product-grid">
            <?php foreach($saleProducts as $sp): ?>
            <div class="product-card">
                <div class="product-badge">
                    <span class="badge-sale">-<?php echo round(($sp['price'] - $sp['price_sale']) / $sp['price'] * 100); ?>%</span>
                </div>
                <img src="uploads/<?php echo $sp['image']; ?>" onerror="this.src='https://via.placeholder.com/300'">
                <div class="product-info">
                    <h3><a href="chitiet.php?id=<?php echo $sp['id']; ?>"><?php echo $sp['name']; ?></a></h3>
                    <div class="product-price">
                        <span class="sale-price"><?php echo number_format($sp['price_sale']); ?>đ</span>
                        <span class="old-price"><?php echo number_format($sp['price']); ?>đ</span>
                    </div>
                    <div class="product-actions">
                        <a href="giohang.php?add=<?php echo $sp['id']; ?>" class="btn-cart"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
                        <a href="yeuthich.php?add=<?php echo $sp['id']; ?>" class="btn-wishlist"><i class="fas fa-heart"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Banner -->
    <div class="banner">
        <h2>Giảm giá lên đến 50%</h2>
        <p>Ưu đãi đặc biệt cho khách hàng đăng ký hôm nay</p>
        <a href="sanpham.php" class="btn">Khám phá ngay →</a>
    </div>
    
    <!-- Sản phẩm mới -->
    <div class="section">
        <div class="section-header">
            <h2>✨ Sản phẩm mới</h2>
            <div class="line"></div>
        </div>
        <div class="product-grid">
            <?php foreach($newProducts as $sp): ?>
            <div class="product-card">
                <img src="uploads/<?php echo $sp['image']; ?>" onerror="this.src='https://via.placeholder.com/300'">
                <div class="product-info">
                    <h3><a href="chitiet.php?id=<?php echo $sp['id']; ?>"><?php echo $sp['name']; ?></a></h3>
                    <div class="product-price">
                        <span class="price"><?php echo number_format($sp['price']); ?>đ</span>
                    </div>
                    <div class="product-actions">
                        <a href="giohang.php?add=<?php echo $sp['id']; ?>" class="btn-cart"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
                        <a href="yeuthich.php?add=<?php echo $sp['id']; ?>" class="btn-wishlist"><i class="fas fa-heart"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Sản phẩm nổi bật -->
    <?php if(!empty($featuredProducts)): ?>
    <div class="section">
        <div class="section-header">
            <h2>⭐ Sản phẩm nổi bật</h2>
            <div class="line"></div>
        </div>
        <div class="product-grid">
            <?php foreach($featuredProducts as $sp): ?>
            <div class="product-card">
                <?php if($sp['view_count'] > 50): ?>
                <div class="product-badge">
                    <span class="badge-hot">HOT</span>
                </div>
                <?php endif; ?>
                <img src="uploads/<?php echo $sp['image']; ?>" onerror="this.src='https://via.placeholder.com/300'">
                <div class="product-info">
                    <h3><a href="chitiet.php?id=<?php echo $sp['id']; ?>"><?php echo $sp['name']; ?></a></h3>
                    <div class="product-price">
                        <span class="price"><?php echo number_format($sp['price']); ?>đ</span>
                    </div>
                    <div class="product-actions">
                        <a href="giohang.php?add=<?php echo $sp['id']; ?>" class="btn-cart"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
                        <a href="yeuthich.php?add=<?php echo $sp['id']; ?>" class="btn-wishlist"><i class="fas fa-heart"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Xem thêm -->
    <div style="text-align: center; margin: 30px 0;">
        <a href="sanpham.php" style="background: #2c3e50; color: white; padding: 12px 35px; text-decoration: none; border-radius: 30px; font-weight: bold; display: inline-block;">
            Xem tất cả sản phẩm <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    
</div>
</main>

<!-- ========== FOOTER ========== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4><i class="fas fa-shoe-prints"></i> Shop Bán Dép</h4>
                <p>Chuyên cung cấp dép thời trang, dép thể thao, dép đi biển chất lượng cao.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Liên kết nhanh</h4>
                <ul>
                    <li><a href="index.php">Trang chủ</a></li>
                    <li><a href="sanpham.php">Sản phẩm</a></li>
                    <li><a href="yeuthich.php">Yêu thích</a></li>
                    <li><a href="lienhe.php">Liên hệ</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Hỗ trợ</h4>
                <ul>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Hướng dẫn mua hàng</a></li>
                    <li><a href="#">Phương thức thanh toán</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Thông tin liên hệ</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận 1, TP.HCM</li>
                    <li><i class="fas fa-phone"></i> 0123 456 789</li>
                    <li><i class="fas fa-envelope"></i> support@shopbandep.com</li>
                    <li><i class="fas fa-clock"></i> 8:00 - 21:00 (T2-CN)</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 Shop Bán Dép - All rights reserved. Designed with <i class="fas fa-heart" style="color: #ff6600;"></i></p>
        </div>
    </div>
</footer>

<!-- Slider Script -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
    
    function updateSlider() {
        const container = document.getElementById('sliderContainer');
        if(container) {
            container.style.transform = `translateX(-${currentSlide * 100}%)`;
        }
    }
    
    function nextSlide() {
        if(currentSlide < totalSlides - 1) {
            currentSlide++;
        } else {
            currentSlide = 0;
        }
        updateSlider();
    }
    
    function prevSlide() {
        if(currentSlide > 0) {
            currentSlide--;
        } else {
            currentSlide = totalSlides - 1;
        }
        updateSlider();
    }
    
    // Auto slide
    if(totalSlides > 1) {
        setInterval(nextSlide, 5000);
    }
</script>

</body>
</html>
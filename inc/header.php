<?php
// Không cần require config ở đây vì file nào cũng đã require rồi
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo isset($page_title) ? $page_title : 'Thời trang giày dép cao cấp'; ?></title>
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
        
        .header-top .container {
            display: flex;
            justify-content: space-between;
        }
        
        .header-top a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            margin: 0 10px;
        }
        
        .header-top a:hover {
            color: #ff6600;
        }
        
        .header-main {
            padding: 15px 0;
        }
        
        .header-main .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            font-size: 12px;
            color: #ff6600;
            display: block;
        }
        
        /* Menu */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .nav-menu li {
            position: relative;
        }
        
        .nav-menu li a {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            display: block;
            font-weight: 500;
            transition: 0.3s;
            border-radius: 8px;
        }
        
        .nav-menu li a:hover,
        .nav-menu li.active a {
            background: rgba(255,102,0,0.2);
            color: #ff6600;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 220px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            z-index: 100;
            list-style: none;
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
        }
        
        .dropdown-menu li a {
            color: #2c3e50;
            padding: 12px 20px;
            border-bottom: 1px solid #eee;
        }
        
        .dropdown-menu li:last-child a {
            border-bottom: none;
        }
        
        .dropdown-menu li a:hover {
            background: #f8f9fa;
            color: #ff6600;
            padding-left: 25px;
        }
        
        /* Cart */
        .cart-icon {
            position: relative;
        }
        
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
        
        /* Mobile menu */
        .mobile-menu-btn {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Footer */
        .footer {
            background: #1a1a2e;
            color: #aaa;
            margin-top: 60px;
            padding: 50px 0 20px;
        }
        
        .footer-content {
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
            .nav-menu {
                display: none;
            }
            .mobile-menu-btn {
                display: block;
            }
            .search-form input {
                width: 180px;
            }
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .search-form {
                display: none;
            }
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
        
        /* Flash messages */
        .flash-message {
            position: fixed;
            top: 80px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 10px;
            color: white;
            z-index: 1001;
            animation: slideIn 0.3s ease;
        }
        
        .flash-success {
            background: #28a745;
        }
        
        .flash-error {
            background: #dc3545;
        }
        
        .flash-warning {
            background: #ffc107;
            color: #333;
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
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="hotline">
                <i class="fas fa-phone-alt"></i> Hotline: 0123 456 789
            </div>
            <div>
                <a href="#"><i class="fas fa-truck"></i> Tra cứu đơn hàng</a>
                <a href="lienhe.php"><i class="fas fa-envelope"></i> Liên hệ</a>
            </div>
        </div>
    </div>
    
    <div class="header-main">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-shoe-prints"></i> <?php echo SITE_NAME; ?>
                </a>
                <span>Chất lượng - Uy tín - Giá tốt</span>
            </div>
            
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li class="dropdown">
                    <a href="sanpham.php"><i class="fas fa-shopping-bag"></i> Sản phẩm <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="sanpham.php">📦 Tất cả sản phẩm</a></li>
                        <?php if(function_exists('getCategories')): 
                            $cats = getCategories();
                            foreach($cats as $cat): ?>
                            <li><a href="sanpham.php?loai=<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></a></li>
                        <?php endforeach; endif; ?>
                    </ul>
                </li>
                <li><a href="yeuthich.php"><i class="fas fa-heart"></i> Yêu thích</a></li>
                <li><a href="lienhe.php"><i class="fas fa-envelope"></i> Liên hệ</a></li>
                <?php if(isLogin()): ?>
                    <li class="dropdown">
                        <a href="#"><i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?> <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="khachhang/donhang.php"><i class="fas fa-truck"></i> Đơn hàng của tôi</a></li>
                            <li><a href="khachhang/thongtin.php"><i class="fas fa-user-edit"></i> Thông tin tài khoản</a></li>
                            <li><a href="yeuthich.php"><i class="fas fa-heart"></i> Sản phẩm yêu thích</a></li>
                            <li><hr style="margin: 5px 0;"></li>
                            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="dangnhap.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                    <li><a href="dangky.php"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
                <?php endif; ?>
                <li class="cart-icon">
                    <a href="giohang.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo getCartCount(); ?></span>
                    </a>
                </li>
            </ul>
            
            <div class="search-form">
                <form action="index.php" method="GET">
                    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </div>
</header>

<!-- Flash messages -->
<?php if(hasFlash('success')): ?>
    <div class="flash-message flash-success">
        <i class="fas fa-check-circle"></i> <?php echo getFlash('success'); ?>
    </div>
    <script>
        setTimeout(() => {
            document.querySelector('.flash-message')?.remove();
        }, 3000);
    </script>
<?php endif; ?>

<?php if(hasFlash('error')): ?>
    <div class="flash-message flash-error">
        <i class="fas fa-exclamation-circle"></i> <?php echo getFlash('error'); ?>
    </div>
    <script>
        setTimeout(() => {
            document.querySelector('.flash-message')?.remove();
        }, 3000);
    </script>
<?php endif; ?>

<main>
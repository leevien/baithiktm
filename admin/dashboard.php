<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

// Thống kê
$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role = 0");
$totalUsers = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM products");
$totalProducts = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();

$stmt = $conn->query("SELECT SUM(total) FROM orders WHERE status = 'đã giao'");
$revenue = $stmt->fetchColumn() ?: 0;

// Đơn hàng mới
$stmt = $conn->query("SELECT * FROM orders WHERE status = 'mới' ORDER BY id DESC LIMIT 5");
$newOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sản phẩm bán chạy
$stmt = $conn->query("
    SELECT p.id, p.name, p.image, SUM(od.quantity) as total_sold 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    GROUP BY p.id 
    ORDER BY total_sold DESC 
    LIMIT 5
");
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
        }
        
        .sidebar-header .logo i {
            color: #ff6600;
        }
        
        .sidebar-header .version {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-top: 5px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu .menu-item {
            padding: 12px 25px;
            margin: 5px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu .menu-item.active {
            background: rgba(255,102,0,0.2);
            border-left-color: #ff6600;
            color: #ff6600;
        }
        
        .sidebar-menu .menu-item i {
            width: 22px;
            font-size: 18px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 20px;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .page-title h1 {
            font-size: 24px;
            color: #1a1a2e;
        }
        
        .page-title p {
            color: #666;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            background: #ff6600;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stat-info h3 {
            font-size: 28px;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #666;
            font-size: 14px;
        }
        
        .stat-icon {
            width: 55px;
            height: 55px;
            background: rgba(255,102,0,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon i {
            font-size: 28px;
            color: #ff6600;
        }
        
        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .chart-card h3 {
            margin-bottom: 15px;
            color: #1a1a2e;
        }
        
        /* Tables */
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .table-header h3 {
            color: #1a1a2e;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .badge-moi { background: #ffeaa7; color: #d63031; }
        .badge-dang-giao { background: #74b9ff; color: #0984e3; }
        .badge-da-giao { background: #55efc4; color: #00b894; }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            color: #666;
            font-weight: 600;
            font-size: 13px;
        }
        
        .product-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .btn-link {
            color: #ff6600;
            text-decoration: none;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .charts-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-shoe-prints"></i> Shop Bán Dép
            </div>
            <div class="version">Admin Panel v1.0</div>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-chart-line"></i> <span>Dashboard</span>
            </a>
            <a href="product.php" class="menu-item">
                <i class="fas fa-box"></i> <span>Sản phẩm</span>
            </a>
            <a href="category.php" class="menu-item">
                <i class="fas fa-tags"></i> <span>Danh mục</span>
            </a>
            <a href="order.php" class="menu-item">
                <i class="fas fa-truck"></i> <span>Đơn hàng</span>
            </a>
            <a href="user.php" class="menu-item">
                <i class="fas fa-users"></i> <span>Người dùng</span>
            </a>
            <a href="slide.php" class="menu-item">
                <i class="fas fa-images"></i> <span>Slide</span>
            </a>
            <a href="../logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Tổng quan hệ thống</p>
            </div>
            <div class="user-info">
                <span><i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i'); ?></span>
                <div class="user-avatar">
                    <?php echo substr($_SESSION['user_name'], 0, 1); ?>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Khách hàng</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $totalProducts; ?></h3>
                    <p>Sản phẩm</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $totalOrders; ?></h3>
                    <p>Đơn hàng</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo number_format($revenue); ?>đ</h3>
                    <p>Doanh thu</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <!-- Đơn hàng mới -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-clock"></i> Đơn hàng mới</h3>
                <a href="order.php" class="btn-link">Xem tất cả →</a>
            </div>
            <table>
                <thead>
                    <tr><th>Mã ĐH</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày</th></tr>
                </thead>
                <tbody>
                    <?php foreach($newOrders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo $order['fullname']; ?></td>
                        <td><?php echo number_format($order['total']); ?>đ</td>
                        <td><span class="badge badge-<?php echo str_replace(' ', '-', $order['status']); ?>"><?php echo $order['status']; ?></span></td>
                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Sản phẩm bán chạy -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-fire"></i> Sản phẩm bán chạy</h3>
                <a href="product.php" class="btn-link">Xem tất cả →</a>
            </div>
            <table>
                <thead>
                    <tr><th>Sản phẩm</th><th>Đã bán</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach($topProducts as $product): ?>
                    <tr>
                        <td>
                            <img src="../uploads/<?php echo $product['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/40'">
                            <?php echo $product['name']; ?>
                        </td>
                        <td><?php echo $product['total_sold']; ?> cái</td>
                        <td><a href="product_edit.php?id=<?php echo $product['id']; ?>" class="btn-link">Chi tiết</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
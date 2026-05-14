<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

// Cập nhật trạng thái đơn hàng
if(isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    
    header("Location: order.php");
    exit();
}

// Lấy danh sách đơn hàng
$stmt = $conn->prepare("SELECT * FROM orders ORDER BY id DESC");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy chi tiết đơn hàng
$order_details = [];
$order_info = null;
if(isset($_GET['detail'])) {
    $order_id = (int)$_GET['detail'];
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order_info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($order_info) {
        $stmt = $conn->prepare("
            SELECT od.*, p.name, p.image 
            FROM order_details od 
            JOIN products p ON od.product_id = p.id 
            WHERE od.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            position: fixed;
            height: 100vh;
        }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header .logo { font-size: 24px; font-weight: bold; color: white; }
        .sidebar-header .logo i { color: #ff6600; }
        .sidebar-menu { padding: 20px 0; }
        .sidebar-menu .menu-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar-menu .menu-item:hover, .sidebar-menu .menu-item.active {
            background: rgba(255,102,0,0.2);
            color: #ff6600;
            border-left: 3px solid #ff6600;
        }
        
        .main-content { margin-left: 280px; padding: 20px; }
        
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
        }
        .page-title h1 { font-size: 24px; color: #1a1a2e; }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            color: #666;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-mới { background: #ffeaa7; color: #d63031; }
        .status-đang-giao { background: #74b9ff; color: #0984e3; }
        .status-đã-giao { background: #55efc4; color: #00b894; }
        .status-đã-hủy { background: #fab1a0; color: #d63031; }
        
        select {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .btn-update {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-detail {
            background: #007bff;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
        }
        .btn-close {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-shoe-prints"></i> Shop Bán Dép</div>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="product.php" class="menu-item"><i class="fas fa-box"></i> Sản phẩm</a>
            <a href="category.php" class="menu-item"><i class="fas fa-tags"></i> Danh mục</a>
            <a href="order.php" class="menu-item active"><i class="fas fa-truck"></i> Đơn hàng</a>
            <a href="user.php" class="menu-item"><i class="fas fa-users"></i> Người dùng</a>
            <a href="slide.php" class="menu-item"><i class="fas fa-images"></i> Slide</a>
            <a href="../logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-truck"></i> Quản lý Đơn hàng</h1>
            </div>
        </div>
        
        <div class="card">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-list"></i> Danh sách đơn hàng</h3>
            <table>
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>SĐT</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td>
                            <?php echo $order['fullname']; ?><br>
                            <small style="color:#999;"><?php echo $order['email']; ?></small>
                        </td>
                        <td><?php echo $order['phone']; ?></td>
                        <td><strong><?php echo number_format($order['total']); ?>đ</strong></td>
                        <td>
                            <form method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status">
                                    <option value="mới" <?php echo $order['status'] == 'mới' ? 'selected' : ''; ?>>🟡 Mới</option>
                                    <option value="đang giao" <?php echo $order['status'] == 'đang giao' ? 'selected' : ''; ?>>🔵 Đang giao</option>
                                    <option value="đã giao" <?php echo $order['status'] == 'đã giao' ? 'selected' : ''; ?>>🟢 Đã giao</option>
                                    <option value="đã hủy" <?php echo $order['status'] == 'đã hủy' ? 'selected' : ''; ?>>🔴 Đã hủy</option>
                                </select>
                                <button type="submit" name="update_status" class="btn-update"><i class="fas fa-save"></i></button>
                            </form>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="?detail=<?php echo $order['id']; ?>" class="btn-detail"><i class="fas fa-eye"></i> Chi tiết</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Chi tiết đơn hàng -->
        <?php if(isset($_GET['detail']) && $order_info): ?>
        <div class="card">
            <h3><i class="fas fa-receipt"></i> Chi tiết đơn hàng #<?php echo $order_info['id']; ?></h3>
            <div style="display: grid; grid-template-columns: repeat(2,1fr); gap: 15px; margin: 20px 0;">
                <p><strong><i class="fas fa-user"></i> Khách hàng:</strong> <?php echo $order_info['fullname']; ?></p>
                <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo $order_info['email']; ?></p>
                <p><strong><i class="fas fa-phone"></i> SĐT:</strong> <?php echo $order_info['phone']; ?></p>
                <p><strong><i class="fas fa-map-marker-alt"></i> Địa chỉ:</strong> <?php echo $order_info['address']; ?></p>
                <p><strong><i class="fas fa-calendar"></i> Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order_info['created_at'])); ?></p>
                <p><strong><i class="fas fa-tag"></i> Trạng thái:</strong> <span class="status-badge status-<?php echo str_replace(' ', '-', $order_info['status']); ?>"><?php echo $order_info['status']; ?></span></p>
            </div>
            
            <h4>Sản phẩm đã đặt:</h4>
            <table>
                <thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
                <tbody>
                    <?php foreach($order_details as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price']); ?>đ</td>
                        <td><?php echo number_format($item['price'] * $item['quantity']); ?>đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f8f9fa;">
                        <td colspan="3" style="text-align:right;"><strong>Tổng cộng:</strong></td>
                        <td><strong style="color:#ff6600;"><?php echo number_format($order_info['total']); ?>đ</strong></td>
                    </tr>
                </tfoot>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="order.php" class="btn-close"><i class="fas fa-arrow-left"></i> Quay lại</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
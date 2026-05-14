<?php
require_once '../inc/config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../dangnhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Lấy thông tin user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Cập nhật thông tin
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_info'])) {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    if(empty($fullname)) {
        $error = "Họ tên không được để trống!";
    } else {
        $stmt = $conn->prepare("UPDATE users SET fullname = ?, phone = ?, address = ? WHERE id = ?");
        if($stmt->execute([$fullname, $phone, $address, $user_id])) {
            $_SESSION['user_name'] = $fullname;
            $success = "Cập nhật thông tin thành công!";
            // Refresh data
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Cập nhật thất bại!";
        }
    }
}

// Đổi mật khẩu
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $old_password = md5($_POST['old_password']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Kiểm tra mật khẩu cũ
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND password = ?");
    $stmt->execute([$user_id, $old_password]);
    
    if($stmt->rowCount() == 0) {
        $error = "Mật khẩu cũ không đúng!";
    } elseif(strlen($new_password) < 6) {
        $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
    } elseif($new_password != $confirm_password) {
        $error = "Xác nhận mật khẩu không khớp!";
    } else {
        $new_password_hash = md5($new_password);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        if($stmt->execute([$new_password_hash, $user_id])) {
            $success = "Đổi mật khẩu thành công!";
        } else {
            $error = "Đổi mật khẩu thất bại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản - Shop Bán Dép</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 0;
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
            margin: 0 10px;
        }
        
        .nav a:hover {
            color: #ff6600;
        }
        
        .profile-container {
            display: flex;
            gap: 30px;
            margin: 30px 0;
        }
        
        .profile-sidebar {
            width: 280px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
        }
        
        .profile-avatar {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
        }
        
        .profile-avatar i {
            font-size: 60px;
            margin-bottom: 10px;
        }
        
        .profile-avatar h3 {
            margin-bottom: 5px;
        }
        
        .profile-menu {
            list-style: none;
        }
        
        .profile-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            color: #2c3e50;
            text-decoration: none;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }
        
        .profile-menu li a:hover,
        .profile-menu li.active a {
            background: #f8f9fa;
            border-left-color: #ff6600;
            color: #ff6600;
        }
        
        .profile-content {
            flex: 1;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group label i {
            color: #ff6600;
            margin-right: 6px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff6600;
        }
        
        .form-group input:disabled {
            background: #f5f5f5;
            color: #999;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-primary {
            background: #ff6600;
            color: white;
        }
        
        .btn-primary:hover {
            background: #e55a00;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-box {
            background: #f0f9ff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #bae6fd;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .profile-container {
                flex-direction: column;
            }
            .profile-sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="container flex-between">
        <div class="logo">
            <a href="../index.php"><i class="fas fa-shoe-prints"></i> Shop Bán Dép</a>
        </div>
        <div class="nav">
            <a href="../index.php">Trang chủ</a>
            <a href="../sanpham.php">Sản phẩm</a>
            <a href="../yeuthich.php">Yêu thích</a>
            <a href="donhang.php">Đơn hàng</a>
            <a href="thongtin.php">Tài khoản</a>
            <a href="../logout.php">Đăng xuất</a>
        </div>
    </div>
</header>

<main>
    <div class="container">
        <div class="profile-container">
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                    <h3><?php echo $user['fullname']; ?></h3>
                    <p style="font-size: 12px; opacity: 0.8;"><?php echo $user['email']; ?></p>
                </div>
                <ul class="profile-menu">
                    <li class="active" onclick="showTab('info')">
                        <a href="#"><i class="fas fa-user"></i> Thông tin cá nhân</a>
                    </li>
                    <li onclick="showTab('password')">
                        <a href="#"><i class="fas fa-key"></i> Đổi mật khẩu</a>
                    </li>
                    <li onclick="showTab('orders')">
                        <a href="#"><i class="fas fa-truck"></i> Đơn hàng của tôi</a>
                    </li>
                    <li onclick="showTab('wishlist')">
                        <a href="#"><i class="fas fa-heart"></i> Sản phẩm yêu thích</a>
                    </li>
                </ul>
            </div>
            
            <div class="profile-content">
                <?php if($success): ?>
                    <div class="alert alert-success">✅ <?php echo $success; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger">❌ <?php echo $error; ?></div>
                <?php endif; ?>
                
                <!-- Tab thông tin cá nhân -->
                <div id="info-tab" class="tab-content active">
                    <h3><i class="fas fa-user-edit"></i> Thông tin cá nhân</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Họ tên</label>
                            <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" value="<?php echo $user['email']; ?>" disabled>
                            <small style="color:#999;">Email không thể thay đổi</small>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Số điện thoại</label>
                            <input type="tel" name="phone" value="<?php echo $user['phone']; ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
                            <textarea name="address" rows="3"><?php echo $user['address']; ?></textarea>
                        </div>
                        <button type="submit" name="update_info" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật thông tin
                        </button>
                    </form>
                </div>
                
                <!-- Tab đổi mật khẩu -->
                <div id="password-tab" class="tab-content">
                    <h3><i class="fas fa-key"></i> Đổi mật khẩu</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mật khẩu cũ</label>
                            <input type="password" name="old_password" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mật khẩu mới</label>
                            <input type="password" name="new_password" required>
                            <small>Mật khẩu phải có ít nhất 6 ký tự</small>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Xác nhận mật khẩu mới</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-exchange-alt"></i> Đổi mật khẩu
                        </button>
                    </form>
                </div>
                
                <!-- Tab đơn hàng -->
                <div id="orders-tab" class="tab-content">
                    <h3><i class="fas fa-truck"></i> Đơn hàng gần đây</h3>
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 5");
                    $stmt->execute([$user_id]);
                    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <?php if(empty($recent_orders)): ?>
                        <div class="info-box">
                            <p>Bạn chưa có đơn hàng nào.</p>
                            <a href="../sanpham.php" class="btn btn-primary" style="margin-top: 10px;">Mua sắm ngay</a>
                        </div>
                    <?php else: ?>
                        <table style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr>
                                    <th>Mã ĐH</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                    <td><?php echo number_format($order['total']); ?>đ</td>
                                    <td>
                                        <span class="status-badge status-<?php echo str_replace(' ', '-', $order['status']); ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                    <td><a href="donhang.php?detail=<?php echo $order['id']; ?>" style="color:#ff6600;">Xem</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div style="margin-top: 15px;">
                            <a href="donhang.php" class="btn btn-primary">Xem tất cả đơn hàng</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Tab yêu thích -->
                <div id="wishlist-tab" class="tab-content">
                    <h3><i class="fas fa-heart"></i> Sản phẩm yêu thích</h3>
                    <?php
                    $stmt = $conn->prepare("
                        SELECT p.* FROM wishlist w 
                        JOIN products p ON w.product_id = p.id 
                        WHERE w.user_id = ? 
                        LIMIT 4
                    ");
                    $stmt->execute([$user_id]);
                    $wishlist_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <?php if(empty($wishlist_items)): ?>
                        <div class="info-box">
                            <p>Bạn chưa có sản phẩm yêu thích nào.</p>
                            <a href="../sanpham.php" class="btn btn-primary" style="margin-top: 10px;">Khám phá sản phẩm</a>
                        </div>
                    <?php else: ?>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                            <?php foreach($wishlist_items as $item): ?>
                            <div style="display: flex; gap: 10px; background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <img src="../uploads/<?php echo $item['image']; ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                <div>
                                    <h4 style="font-size: 14px;"><?php echo $item['name']; ?></h4>
                                    <p style="color: #ff6600;"><?php echo number_format($item['price']); ?>đ</p>
                                    <a href="../chitiet.php?id=<?php echo $item['id']; ?>" style="color: #ff6600; font-size: 12px;">Xem chi tiết</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="margin-top: 15px;">
                            <a href="../yeuthich.php" class="btn btn-primary">Xem tất cả yêu thích</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="container">
        <p>&copy; 2024 Shop Bán Dép - All rights reserved.</p>
    </div>
</footer>

<style>
.status-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: bold;
}
.status-mới { background: #ffeaa7; color: #d63031; }
.status-đang-giao { background: #74b9ff; color: #0984e3; }
.status-đã-giao { background: #55efc4; color: #00b894; }
.status-đã-hủy { background: #fab1a0; color: #d63031; }
</style>

<script>
    function showTab(tabName) {
        // Ẩn tất cả tab content
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Hiển thị tab được chọn
        document.getElementById(tabName + '-tab').classList.add('active');
        
        // Cập nhật active menu
        document.querySelectorAll('.profile-menu li').forEach(li => {
            li.classList.remove('active');
        });
        event.target.closest('li').classList.add('active');
    }
</script>

</body>
</html>
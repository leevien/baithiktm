<?php
require_once '../inc/config.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'khachhang/donhang.php';
    header("Location: ../dangnhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Xử lý hủy đơn hàng
if(isset($_GET['huy']) && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    
    // Kiểm tra đơn hàng thuộc về user này và trạng thái 'mới'
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($order && $order['status'] == 'mới') {
        $stmt = $conn->prepare("UPDATE orders SET status = 'đã hủy' WHERE id = ?");
        $stmt->execute([$order_id]);
        $_SESSION['success'] = "Đã hủy đơn hàng thành công!";
    } else {
        $_SESSION['error'] = "Không thể hủy đơn hàng này!";
    }
    header("Location: donhang.php");
    exit();
}

// Lấy danh sách đơn hàng
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy chi tiết đơn hàng nếu có
$order_details = [];
$order_info = null;
if(isset($_GET['detail'])) {
    $order_id = (int)$_GET['detail'];
    
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - Shop Bán Dép</title>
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
        
        .page-title {
            margin: 30px 0;
        }
        
        .page-title h2 {
            font-size: 28px;
            color: #2c3e50;
        }
        
        /* Order Card */
        .order-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 25px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        
        .order-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .order-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .order-id {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .order-id i {
            color: #ff6600;
        }
        
        .order-date {
            color: #666;
            font-size: 14px;
        }
        
        .order-total {
            font-weight: bold;
            color: #ff6600;
            font-size: 18px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-moi { background: #ffeaa7; color: #d63031; }
        .status-dang-giao { background: #74b9ff; color: #0984e3; }
        .status-da-giao { background: #55efc4; color: #00b894; }
        .status-da-huy { background: #fab1a0; color: #d63031; }
        
        .order-body {
            padding: 20px;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .order-info p {
            color: #666;
        }
        
        .order-info strong {
            color: #2c3e50;
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary {
            background: #ff6600;
            color: white;
        }
        
        .btn-primary:hover {
            background: #e55a00;
        }
        
        .btn-outline {
            border: 1px solid #ff6600;
            color: #ff6600;
            background: transparent;
        }
        
        .btn-outline:hover {
            background: #ff6600;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        /* Modal chi tiết */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            width: 90%;
            max-width: 800px;
            border-radius: 12px;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
        }
        
        .modal-header .close {
            font-size: 24px;
            cursor: pointer;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .detail-table th, .detail-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .detail-table th {
            background: #f8f9fa;
        }
        
        .tracking-steps {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            position: relative;
        }
        
        .tracking-steps:before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #ddd;
            z-index: 1;
        }
        
        .step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
            background: white;
        }
        
        .step .circle {
            width: 40px;
            height: 40px;
            background: #ddd;
            border-radius: 50%;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
        
        .step.active .circle {
            background: #28a745;
        }
        
        .step.completed .circle {
            background: #28a745;
        }
        
        .step.cancelled .circle {
            background: #dc3545;
        }
        
        .step .label {
            font-size: 12px;
            color: #666;
        }
        
        .step.active .label {
            color: #28a745;
            font-weight: bold;
        }
        
        .empty-orders {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 12px;
        }
        
        .empty-orders i {
            font-size: 60px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-orders h3 {
            margin-bottom: 10px;
            color: #2c3e50;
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
        
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                text-align: center;
            }
            .order-info {
                grid-template-columns: 1fr;
            }
            .tracking-steps {
                flex-direction: column;
                gap: 15px;
            }
            .tracking-steps:before {
                display: none;
            }
            .step {
                display: flex;
                align-items: center;
                gap: 15px;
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
        <div class="page-title">
            <h2><i class="fas fa-truck"></i> Đơn hàng của tôi</h2>
        </div>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(empty($orders)): ?>
            <div class="empty-orders">
                <i class="fas fa-box-open"></i>
                <h3>Bạn chưa có đơn hàng nào</h3>
                <p>Hãy mua sắm ngay để nhận ưu đãi hấp dẫn</p>
                <a href="../sanpham.php" class="btn btn-primary" style="margin-top: 15px;">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <?php foreach($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-id"><i class="fas fa-hashtag"></i> #<?php echo $order['id']; ?></span>
                        <span class="order-date"> | <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div>
                        <span class="order-total"><?php echo number_format($order['total']); ?>đ</span>
                    </div>
                    <div>
                        <span class="status-badge status-<?php echo str_replace(' ', '-', $order['status']); ?>">
                            <?php 
                                $status_text = [
                                    'mới' => '🟡 Đang xử lý',
                                    'đang giao' => '🚚 Đang giao hàng',
                                    'đã giao' => '✅ Đã giao hàng',
                                    'đã hủy' => '❌ Đã hủy'
                                ];
                                echo $status_text[$order['status']];
                            ?>
                        </span>
                    </div>
                </div>
                
                <div class="order-body">
                    <div class="order-info">
                        <p><strong><i class="fas fa-user"></i> Người nhận:</strong> <?php echo $order['fullname']; ?></p>
                        <p><strong><i class="fas fa-phone"></i> SĐT:</strong> <?php echo $order['phone']; ?></p>
                        <p><strong><i class="fas fa-map-marker-alt"></i> Địa chỉ:</strong> <?php echo $order['address']; ?></p>
                        <?php if($order['note']): ?>
                        <p><strong><i class="fas fa-sticky-note"></i> Ghi chú:</strong> <?php echo $order['note']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="order-actions">
                        <button onclick="viewOrderDetail(<?php echo $order['id']; ?>)" class="btn btn-outline">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </button>
                        <?php if($order['status'] == 'mới'): ?>
                            <a href="?huy=1&id=<?php echo $order['id']; ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                <i class="fas fa-times"></i> Hủy đơn hàng
                            </a>
                        <?php endif; ?>
                        <?php if($order['status'] == 'đã giao'): ?>
                            <a href="#" class="btn btn-secondary" onclick="alert('Cảm ơn bạn đã mua hàng!')">
                                <i class="fas fa-star"></i> Đánh giá
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<!-- Modal chi tiết đơn hàng -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-receipt"></i> Chi tiết đơn hàng</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body" id="orderDetailContent">
            <!-- Nội dung sẽ load bằng AJAX -->
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin"></i> Đang tải...
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <p>&copy; 2024 Shop Bán Dép - All rights reserved.</p>
    </div>
</footer>

<script>
    function viewOrderDetail(orderId) {
        const modal = document.getElementById('orderModal');
        const content = document.getElementById('orderDetailContent');
        
        modal.style.display = 'flex';
        content.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin"></i> Đang tải...</div>';
        
        fetch('ajax_order_detail.php?id=' + orderId)
            .then(response => response.text())
            .then(data => {
                content.innerHTML = data;
            })
            .catch(error => {
                content.innerHTML = '<div style="text-align: center; padding: 40px; color: red;"><i class="fas fa-exclamation-circle"></i> Lỗi tải dữ liệu!</div>';
            });
    }
    
    function closeModal() {
        document.getElementById('orderModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        if(event.target == document.getElementById('orderModal')) {
            closeModal();
        }
    }
</script>

</body>
</html>
<?php
require_once '../inc/config.php';

if(!isset($_SESSION['user_id'])) {
    die('Vui lòng đăng nhập');
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Kiểm tra đơn hàng của user
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order) {
    die('<div style="text-align:center; padding:40px;">Không tìm thấy đơn hàng!</div>');
}

// Lấy chi tiết sản phẩm
$stmt = $conn->prepare("
    SELECT od.*, p.name, p.image 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    WHERE od.order_id = ?
");
$stmt->execute([$order_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Định nghĩa các bước theo dõi
$steps = [
    'mới' => 1,
    'đang giao' => 2,
    'đã giao' => 3,
    'đã hủy' => 0
];
$current_step = $steps[$order['status']];
$step_names = ['Đã hủy', 'Đang xử lý', 'Đang giao hàng', 'Đã giao hàng'];
$step_icons = ['fa-times-circle', 'fa-clock', 'fa-truck', 'fa-check-circle'];
?>

<div>
    <div class="tracking-steps" style="display: flex; justify-content: space-between; margin-bottom: 30px; position: relative;">
        <?php if($order['status'] == 'đã hủy'): ?>
            <div class="step cancelled" style="flex:1; text-align:center;">
                <div class="circle" style="background:#dc3545; width:40px; height:40px; border-radius:50%; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; color:white;">
                    <i class="fas fa-times"></i>
                </div>
                <div class="label">Đã hủy đơn hàng</div>
            </div>
        <?php else: ?>
            <?php for($i = 1; $i <= 3; $i++): ?>
                <div class="step <?php echo $i <= $current_step ? 'active' : ''; ?>" style="flex:1; text-align:center;">
                    <div class="circle" style="background:<?php echo $i <= $current_step ? '#28a745' : '#ddd'; ?>; width:40px; height:40px; border-radius:50%; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; color:white;">
                        <?php echo $i; ?>
                    </div>
                    <div class="label" style="<?php echo $i <= $current_step ? 'color:#28a745; font-weight:bold;' : ''; ?>">
                        <?php echo $step_names[$i]; ?>
                    </div>
                </div>
            <?php endfor; ?>
        <?php endif; ?>
    </div>
    
    <table class="detail-table" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($details as $item): ?>
            <tr>
                <td>
                    <img src="../uploads/<?php echo $item['image']; ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px; vertical-align:middle; margin-right:10px;">
                    <?php echo $item['name']; ?>
                 </td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['price']); ?>đ</td>
                <td><?php echo number_format($item['price'] * $item['quantity']); ?>đ</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background:#f8f9fa;">
                <td colspan="3" style="text-align:right;"><strong>Tổng cộng:</strong></td>
                <td><strong style="color:#ff6600; font-size:18px;"><?php echo number_format($order['total']); ?>đ</strong></td>
            </tr>
        </tfoot>
    </table>
    
    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
        <p><strong><i class="fas fa-calendar"></i> Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
        <p><strong><i class="fas fa-map-marker-alt"></i> Địa chỉ giao hàng:</strong> <?php echo $order['address']; ?></p>
        <?php if($order['note']): ?>
        <p><strong><i class="fas fa-sticky-note"></i> Ghi chú:</strong> <?php echo $order['note']; ?></p>
        <?php endif; ?>
    </div>
</div>
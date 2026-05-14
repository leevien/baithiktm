<?php
require_once '../inc/functions.php';

if(!isLogin()) {
    die('Vui lòng đăng nhập');
}

$order_id = isset($_GET['id']) ? $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Kiểm tra đơn hàng của user
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = :id AND user_id = :user_id");
$stmt->execute(['id' => $order_id, 'user_id' => $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order) {
    die('Đơn hàng không tồn tại');
}

// Lấy chi tiết
$stmt = $conn->prepare("
    SELECT od.*, p.name, p.image 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    WHERE od.order_id = :order_id
");
$stmt->execute(['order_id' => $order_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="order-detail-modal">
    <h3>Chi tiết đơn hàng #<?php echo $order_id; ?></h3>
    <table class="cart-table">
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
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['price']); ?>đ</td>
                <td><?php echo number_format($item['price'] * $item['quantity']); ?>đ</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
                <td><strong><?php echo number_format($order['total']); ?>đ</strong></td>
            </tr>
        </tfoot>
    </table>
</div>
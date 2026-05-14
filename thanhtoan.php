<?php
require_once 'inc/config.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'thanhtoan.php';
    header("Location: dangnhap.php");
    exit();
}

if(empty($_SESSION['cart'])) {
    header("Location: giohang.php");
    exit();
}

// Lấy thông tin user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Lấy danh sách mã giảm giá
$stmt = $conn->prepare("SELECT * FROM coupons WHERE status = 1 AND expiry_date >= CURDATE()");
$stmt->execute();
$coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Xử lý mã giảm giá
$coupon_discount = 0;
$coupon_code = '';
if(isset($_POST['apply_coupon'])) {
    $code = $_POST['coupon_code'];
    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code = :code AND status = 1 AND expiry_date >= CURDATE()");
    $stmt->execute(['code' => $code]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
    if($coupon) {
        $_SESSION['coupon'] = $coupon;
        $coupon_discount = $coupon['discount'];
        $coupon_code = $code;
    }
}

if(isset($_POST['remove_coupon'])) {
    unset($_SESSION['coupon']);
}

// Tính phí vận chuyển
$shipping_fee = 30000;
if(isset($_POST['city'])) {
    $city = $_POST['city'];
    if($city == 'HCM' || $city == 'HN') {
        $shipping_fee = 20000;
    } elseif($city == 'other') {
        $shipping_fee = 50000;
    }
}

// Tính tổng tiền
$subtotal = 0;
foreach($_SESSION['cart'] as $id => $qty) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    $price = $product['price_sale'] > 0 ? $product['price_sale'] : $product['price'];
    $subtotal += $price * $qty;
}

$discount_amount = 0;
if(isset($_SESSION['coupon'])) {
    $discount_amount = $subtotal * $_SESSION['coupon']['discount'] / 100;
}

$final_total = $subtotal - $discount_amount + $shipping_fee;

// Xử lý đặt hàng
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $note = $_POST['note'];
    
    // Thêm đơn hàng
    $stmt = $conn->prepare("INSERT INTO orders (user_id, fullname, email, phone, address, total, note, status, created_at) VALUES (:user_id, :fullname, :email, :phone, :address, :total, :note, 'mới', NOW())");
    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'fullname' => $fullname,
        'address' => $address . ', ' . $city,
        'email' => $email,
        'phone' => $phone,
        'total' => $final_total,
        'note' => $note
    ]);
    
    $order_id = $conn->lastInsertId();
    
    // Thêm chi tiết đơn hàng
    foreach($_SESSION['cart'] as $id => $qty) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        $price = $product['price_sale'] > 0 ? $product['price_sale'] : $product['price'];
        
        $stmt = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)");
        $stmt->execute([
            'order_id' => $order_id,
            'product_id' => $id,
            'quantity' => $qty,
            'price' => $price
        ]);
    }
    
    // Xóa giỏ hàng và coupon
    unset($_SESSION['cart']);
    unset($_SESSION['coupon']);
    
    $_SESSION['order_success'] = $order_id;
    header("Location: thanhtoan.php?success=1");
    exit();
}

$order_success = isset($_GET['success']) ? $_SESSION['order_success'] ?? null : null;
?>

<?php include 'inc/header.php'; ?>

<main>
    <div class="container">
        <?php if($order_success): ?>
            <div class="order-success">
                <i class="fas fa-check-circle"></i>
                <h2>Đặt hàng thành công!</h2>
                <p>Cảm ơn bạn đã mua hàng. Mã đơn hàng của bạn là: <strong>#<?php echo $order_success; ?></strong></p>
                <p>Chúng tôi sẽ gửi email xác nhận đến bạn.</p>
                <a href="khachhang/donhang.php" class="btn-primary">Xem đơn hàng</a>
                <a href="index.php" class="btn-outline">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="checkout-wrapper">
                <div class="checkout-form">
                    <h3>Thông tin thanh toán</h3>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Họ tên *</label>
                                <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Số điện thoại *</label>
                                <input type="tel" name="phone" value="<?php echo $user['phone']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Thành phố *</label>
                                <select name="city" onchange="this.form.submit()">
                                    <option value="HCM">TP. Hồ Chí Minh</option>
                                    <option value="HN">Hà Nội</option>
                                    <option value="other">Tỉnh/Thành khác</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Địa chỉ cụ thể *</label>
                            <input type="text" name="address" value="<?php echo $user['address']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Ghi chú (tùy chọn)</label>
                            <textarea name="note" rows="3" placeholder="Ghi chú về đơn hàng..."></textarea>
                        </div>
                        
                        <div class="order-summary">
                            <h3>Đơn hàng của bạn</h3>
                            <table>
                                <?php foreach($_SESSION['cart'] as $id => $qty): 
                                    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
                                    $stmt->execute(['id' => $id]);
                                    $product = $stmt->fetch(PDO::FETCH_ASSOC);
                                    $price = $product['price_sale'] > 0 ? $product['price_sale'] : $product['price'];
                                ?>
                                <tr>
                                    <td><?php echo $product['name']; ?> x <?php echo $qty; ?></td>
                                    <td><?php echo number_format($price * $qty); ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td>Tạm tính:</td>
                                    <td><?php echo number_format($subtotal); ?>đ</td>
                                </tr>
                                <?php if($discount_amount > 0): ?>
                                <tr>
                                    <td>Giảm giá (<?php echo $_SESSION['coupon']['discount']; ?>%):</td>
                                    <td>-<?php echo number_format($discount_amount); ?>đ</td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td>Phí vận chuyển:</td>
                                    <td><?php echo number_format($shipping_fee); ?>đ</td>
                                </tr>
                                <tr class="total">
                                    <td><strong>Tổng cộng:</strong></td>
                                    <td><strong><?php echo number_format($final_total); ?>đ</strong></td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="payment-method">
                            <h3>Phương thức thanh toán</h3>
                            <label class="radio">
                                <input type="radio" name="payment" value="cod" checked> Thanh toán khi nhận hàng (COD)
                            </label>
                            <label class="radio">
                                <input type="radio" name="payment" value="bank"> Chuyển khoản ngân hàng
                            </label>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn-place-order">
                            <i class="fas fa-check"></i> Đặt hàng
                        </button>
                    </form>
                </div>
                
                <div class="checkout-sidebar">
                    <div class="coupon-box">
                        <h3>Mã giảm giá</h3>
                        <?php if(isset($_SESSION['coupon'])): ?>
                            <div class="applied-coupon">
                                <p>Đã áp dụng: <strong><?php echo $_SESSION['coupon']['code']; ?></strong></p>
                                <p>Giảm: <?php echo $_SESSION['coupon']['discount']; ?>%</p>
                                <form method="POST">
                                    <button type="submit" name="remove_coupon" class="btn-remove-coupon">Xóa</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <form method="POST">
                                <input type="text" name="coupon_code" placeholder="Nhập mã giảm giá">
                                <button type="submit" name="apply_coupon">Áp dụng</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.checkout-wrapper {
    display: flex;
    gap: 30px;
    margin: 30px 0;
}
.checkout-form {
    flex: 2;
    background: white;
    padding: 30px;
    border-radius: 10px;
}
.checkout-sidebar {
    flex: 1;
}
.form-row {
    display: flex;
    gap: 20px;
}
.form-row .form-group {
    flex: 1;
}
.order-summary {
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}
.order-summary table {
    width: 100%;
}
.order-summary tr td {
    padding: 8px 0;
}
.order-summary .total {
    border-top: 2px solid #ddd;
    font-size: 18px;
}
.payment-method {
    margin: 20px 0;
}
.radio {
    display: block;
    margin: 10px 0;
    cursor: pointer;
}
.btn-place-order {
    width: 100%;
    background: #28a745;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 5px;
    font-size: 18px;
    cursor: pointer;
}
.coupon-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
}
.coupon-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.coupon-box button {
    width: 100%;
    background: #ff6600;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
}
.order-success {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 10px;
}
.order-success i {
    font-size: 80px;
    color: #28a745;
    margin-bottom: 20px;
}
.btn-outline {
    background: transparent;
    border: 2px solid #ff6600;
    color: #ff6600;
    padding: 10px 25px;
    border-radius: 5px;
    text-decoration: none;
    margin-left: 10px;
}
</style>

<?php include 'inc/footer.php'; ?>
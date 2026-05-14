<?php
require_once 'inc/config.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy chi tiết sản phẩm
$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    header("Location: index.php");
    exit();
}

// Tăng lượt xem
$stmt = $conn->prepare("UPDATE products SET view_count = view_count + 1 WHERE id = :id");
$stmt->execute(['id' => $id]);

// Lấy sản phẩm cùng loại
$stmt = $conn->prepare("SELECT * FROM products WHERE category_id = :cat_id AND id != :id LIMIT 4");
$stmt->execute(['cat_id' => $product['category_id'], 'id' => $id]);
$related = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy tên loại SP
$stmt = $conn->prepare("SELECT name FROM categories WHERE id = :id");
$stmt->execute(['id' => $product['category_id']]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

// Kiểm tra yêu thích
$is_wishlist = false;
if(isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = :user_id AND product_id = :product_id");
    $stmt->execute(['user_id' => $_SESSION['user_id'], 'product_id' => $id]);
    $is_wishlist = $stmt->rowCount() > 0;
}
?>

<?php include 'inc/header.php'; ?>

<main>
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <div class="main-image">
                    <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" id="mainImage">
                </div>
            </div>
            
            <div class="product-info-detail">
                <h1><?php echo $product['name']; ?></h1>
                <div class="product-meta">
                    <span>Mã SP: #<?php echo $product['id']; ?></span>
                    <span>Lượt xem: <?php echo number_format($product['view_count']); ?></span>
                    <span>Danh mục: <?php echo $category['name']; ?></span>
                </div>
                
                <div class="product-price-detail">
                    <?php if($product['price_sale'] > 0): ?>
                        <div class="sale-price"><?php echo number_format($product['price_sale']); ?>đ</div>
                        <div class="old-price"><?php echo number_format($product['price']); ?>đ</div>
                        <div class="save-price">Tiết kiệm: <?php echo number_format($product['price'] - $product['price_sale']); ?>đ</div>
                    <?php else: ?>
                        <div class="price"><?php echo number_format($product['price']); ?>đ</div>
                    <?php endif; ?>
                </div>
                
                <div class="product-quantity">
                    <label>Số lượng:</label>
                    <div class="quantity-control">
                        <button onclick="decreaseQty()">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="99">
                        <button onclick="increaseQty()">+</button>
                    </div>
                </div>
                
                <div class="product-actions-detail">
                    <a href="javascript:void(0)" onclick="addToCart()" class="btn-add-cart">
                        <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                    </a>
                    <a href="giohang.php?add=<?php echo $product['id']; ?>&qty=1" class="btn-buy-now">
                        <i class="fas fa-bolt"></i> Mua ngay
                    </a>
                    <a href="yeuthich.php?add=<?php echo $product['id']; ?>" class="btn-wishlist <?php echo $is_wishlist ? 'active' : ''; ?>">
                        <i class="fas fa-heart"></i> <?php echo $is_wishlist ? 'Đã thích' : 'Yêu thích'; ?>
                    </a>
                </div>
                
                <div class="product-shipping">
                    <div class="shipping-item">
                        <i class="fas fa-truck"></i>
                        <span>Miễn phí vận chuyển cho đơn hàng > 500.000đ</span>
                    </div>
                    <div class="shipping-item">
                        <i class="fas fa-undo-alt"></i>
                        <span>Đổi trả trong 7 ngày</span>
                    </div>
                    <div class="shipping-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Hàng chính hãng 100%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="product-description-detail">
            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('desc')">Mô tả sản phẩm</button>
                <button class="tab-btn" onclick="showTab('info')">Thông tin bảo hành</button>
            </div>
            <div id="desc" class="tab-content active">
                <?php echo nl2br($product['description']); ?>
            </div>
            <div id="info" class="tab-content">
                <ul>
                    <li>✅ Bảo hành 6 tháng</li>
                    <li>✅ Đổi mới trong 7 ngày nếu lỗi</li>
                    <li>✅ Hỗ trợ tư vấn 24/7</li>
                </ul>
            </div>
        </div>
        
        <?php if(!empty($related)): ?>
        <div class="related-products">
            <h2>Sản phẩm liên quan</h2>
            <div class="product-grid">
                <?php foreach($related as $rel): ?>
                    <div class="product-card">
                        <a href="chitiet.php?id=<?php echo $rel['id']; ?>">
                            <img src="uploads/<?php echo $rel['image']; ?>" alt="<?php echo $rel['name']; ?>">
                        </a>
                        <div class="product-info">
                            <h3><a href="chitiet.php?id=<?php echo $rel['id']; ?>"><?php echo $rel['name']; ?></a></h3>
                            <div class="product-price">
                                <?php if($rel['price_sale'] > 0): ?>
                                    <span class="sale-price"><?php echo number_format($rel['price_sale']); ?>đ</span>
                                    <span class="old-price"><?php echo number_format($rel['price']); ?>đ</span>
                                <?php else: ?>
                                    <span class="price"><?php echo number_format($rel['price']); ?>đ</span>
                                <?php endif; ?>
                            </div>
                            <a href="chitiet.php?id=<?php echo $rel['id']; ?>" class="btn-view">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<style>
.product-detail {
    display: flex;
    gap: 40px;
    margin: 30px 0;
    background: white;
    padding: 30px;
    border-radius: 10px;
}
.product-gallery {
    flex: 1;
}
.main-image img {
    width: 100%;
    border-radius: 10px;
}
.product-info-detail {
    flex: 1;
}
.product-info-detail h1 {
    font-size: 24px;
    color: #2c3e50;
    margin-bottom: 10px;
}
.product-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    color: #666;
    font-size: 14px;
}
.product-price-detail {
    margin-bottom: 20px;
}
.sale-price {
    font-size: 28px;
    color: #ff6600;
    font-weight: bold;
}
.old-price {
    font-size: 18px;
    text-decoration: line-through;
    color: #999;
    margin-left: 15px;
}
.save-price {
    color: #28a745;
    margin-top: 5px;
}
.product-quantity {
    margin: 20px 0;
}
.quantity-control {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.quantity-control button {
    width: 35px;
    height: 35px;
    background: #f0f0f0;
    border: none;
    font-size: 18px;
    cursor: pointer;
}
.quantity-control input {
    width: 60px;
    height: 35px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.product-actions-detail {
    display: flex;
    gap: 15px;
    margin: 20px 0;
}
.btn-add-cart, .btn-buy-now, .btn-wishlist {
    padding: 12px 25px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 16px;
    text-align: center;
}
.btn-add-cart {
    background: #2c3e50;
    color: white;
}
.btn-buy-now {
    background: #ff6600;
    color: white;
}
.btn-wishlist {
    background: #f0f0f0;
    color: #333;
}
.btn-wishlist.active {
    background: #ff4444;
    color: white;
}
.product-shipping {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-top: 20px;
}
.shipping-item {
    margin: 10px 0;
}
.shipping-item i {
    width: 25px;
    color: #ff6600;
}
.product-description-detail {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
}
.tabs {
    display: flex;
    gap: 10px;
    border-bottom: 2px solid #ddd;
    margin-bottom: 20px;
}
.tab-btn {
    padding: 10px 20px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
}
.tab-btn.active {
    color: #ff6600;
    border-bottom: 2px solid #ff6600;
    margin-bottom: -2px;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}
.related-products {
    margin: 30px 0;
}
.related-products h2 {
    margin-bottom: 20px;
}
@media (max-width: 768px) {
    .product-detail {
        flex-direction: column;
    }
    .product-actions-detail {
        flex-direction: column;
    }
}
</style>

<script>
function decreaseQty() {
    let qty = document.getElementById('quantity');
    if(qty.value > 1) qty.value--;
}
function increaseQty() {
    let qty = document.getElementById('quantity');
    if(qty.value < 99) qty.value++;
}
function addToCart() {
    let qty = document.getElementById('quantity').value;
    window.location.href = 'giohang.php?add=<?php echo $product['id']; ?>&qty=' + qty;
}
function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tab).classList.add('active');
    event.target.classList.add('active');
}
</script>

<?php include 'inc/footer.php'; ?>
<?php
require_once 'inc/config.php';
session_start();

// Lấy danh sách loại SP cho filter
$stmt = $conn->prepare("SELECT * FROM categories WHERE status = 1");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lọc theo loại
$where = "";
$params = [];
if(isset($_GET['loai']) && $_GET['loai'] > 0) {
    $where = "WHERE category_id = :cat_id";
    $params['cat_id'] = $_GET['loai'];
    $current_cat = $_GET['loai'];
} else {
    $current_cat = 0;
}

// Lọc theo giá
if(isset($_GET['price'])) {
    $price_range = $_GET['price'];
    if($price_range == 'duoi100') {
        $where .= ($where ? " AND " : "WHERE ") . "price < 100000";
    } elseif($price_range == '100-200') {
        $where .= ($where ? " AND " : "WHERE ") . "price BETWEEN 100000 AND 200000";
    } elseif($price_range == '200-300') {
        $where .= ($where ? " AND " : "WHERE ") . "price BETWEEN 200000 AND 300000";
    } elseif($price_range == 'tren300') {
        $where .= ($where ? " AND " : "WHERE ") . "price > 300000";
    }
}

// Lấy sản phẩm
$stmt = $conn->prepare("SELECT * FROM products $where ORDER BY id DESC");
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'inc/header.php'; ?>

<main>
    <div class="container">
        <div class="page-title">
            <h2>
                <?php 
                if($current_cat > 0) {
                    $stmt = $conn->prepare("SELECT name FROM categories WHERE id = :id");
                    $stmt->execute(['id' => $current_cat]);
                    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo $cat['name'];
                } else {
                    echo "Tất cả sản phẩm";
                }
                ?>
            </h2>
            <p><a href="index.php">Trang chủ</a> / Sản phẩm</p>
        </div>
        
        <div class="shop-container">
            <!-- Sidebar filter -->
            <div class="shop-sidebar">
                <div class="filter-box">
                    <h3>Danh mục sản phẩm</h3>
                    <ul>
                        <li><a href="sanpham.php" class="<?php echo $current_cat == 0 ? 'active' : ''; ?>">📦 Tất cả sản phẩm</a></li>
                        <?php foreach($categories as $cat): ?>
                        <li><a href="?loai=<?php echo $cat['id']; ?>" class="<?php echo $current_cat == $cat['id'] ? 'active' : ''; ?>"><?php echo $cat['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="filter-box">
                    <h3>Lọc theo giá</h3>
                    <ul>
                        <li><a href="?<?php echo $current_cat ? "loai=$current_cat&" : ''; ?>price=duoi100">Dưới 100.000đ</a></li>
                        <li><a href="?<?php echo $current_cat ? "loai=$current_cat&" : ''; ?>price=100-200">100.000đ - 200.000đ</a></li>
                        <li><a href="?<?php echo $current_cat ? "loai=$current_cat&" : ''; ?>price=200-300">200.000đ - 300.000đ</a></li>
                        <li><a href="?<?php echo $current_cat ? "loai=$current_cat&" : ''; ?>price=tren300">Trên 300.000đ</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Products grid -->
            <div class="shop-products">
                <div class="products-header">
                    <p>Tìm thấy <strong><?php echo count($products); ?></strong> sản phẩm</p>
                    <select onchange="location.href='sanpham.php?sort='+this.value">
                        <option value="">Sắp xếp theo</option>
                        <option value="price_asc">Giá tăng dần</option>
                        <option value="price_desc">Giá giảm dần</option>
                        <option value="newest">Mới nhất</option>
                        <option value="name_asc">Tên A-Z</option>
                    </select>
                </div>
                
                <?php if(empty($products)): ?>
                    <div class="empty-products">
                        <i class="fas fa-search"></i>
                        <p>Không tìm thấy sản phẩm nào!</p>
                        <a href="sanpham.php" class="btn-primary">Xem tất cả sản phẩm</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid">
                        <?php foreach($products as $sp): ?>
                            <div class="product-card">
                                <div class="product-badge">
                                    <?php if($sp['price_sale'] > 0): ?>
                                        <span class="sale-badge">-<?php echo round(($sp['price'] - $sp['price_sale']) / $sp['price'] * 100); ?>%</span>
                                    <?php endif; ?>
                                    <?php if($sp['view_count'] > 100): ?>
                                        <span class="hot-badge">🔥 Hot</span>
                                    <?php endif; ?>
                                </div>
                                <a href="chitiet.php?id=<?php echo $sp['id']; ?>">
                                    <img src="uploads/<?php echo $sp['image']; ?>" alt="<?php echo $sp['name']; ?>">
                                </a>
                                <div class="product-info">
                                    <h3><a href="chitiet.php?id=<?php echo $sp['id']; ?>"><?php echo $sp['name']; ?></a></h3>
                                    <div class="product-price">
                                        <?php if($sp['price_sale'] > 0): ?>
                                            <span class="sale-price"><?php echo number_format($sp['price_sale']); ?>đ</span>
                                            <span class="old-price"><?php echo number_format($sp['price']); ?>đ</span>
                                        <?php else: ?>
                                            <span class="price"><?php echo number_format($sp['price']); ?>đ</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-actions">
                                        <a href="chitiet.php?id=<?php echo $sp['id']; ?>" class="btn-view"><i class="fas fa-eye"></i> Xem</a>
                                        <a href="giohang.php?add=<?php echo $sp['id']; ?>" class="btn-cart"><i class="fas fa-shopping-cart"></i> Mua</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.shop-container {
    display: flex;
    gap: 30px;
    margin: 30px 0;
}
.shop-sidebar {
    width: 260px;
}
.filter-box {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}
.filter-box h3 {
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ff6600;
    color: #2c3e50;
}
.filter-box ul {
    list-style: none;
}
.filter-box ul li {
    margin-bottom: 10px;
}
.filter-box ul li a {
    color: #666;
    text-decoration: none;
    display: block;
    padding: 5px 0;
}
.filter-box ul li a:hover, .filter-box ul li a.active {
    color: #ff6600;
}
.shop-products {
    flex: 1;
}
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    background: white;
    padding: 15px 20px;
    border-radius: 10px;
}
.products-header select {
    padding: 8px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.product-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}
.product-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.product-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.product-info {
    padding: 15px;
}
.product-info h3 {
    font-size: 16px;
    margin-bottom: 10px;
}
.product-info h3 a {
    color: #2c3e50;
    text-decoration: none;
}
.product-price {
    margin-bottom: 10px;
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
    margin-left: 10px;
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
.btn-view, .btn-cart {
    flex: 1;
    text-align: center;
    padding: 8px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
}
.btn-view {
    background: #f0f0f0;
    color: #333;
}
.btn-cart {
    background: #ff6600;
    color: white;
}
.product-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 1;
}
.sale-badge {
    background: #ff4444;
    color: white;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 12px;
}
.hot-badge {
    background: #ff6600;
    color: white;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 12px;
    margin-left: 5px;
}
.product-card {
    position: relative;
}
.empty-products {
    text-align: center;
    padding: 50px;
    background: white;
    border-radius: 10px;
}
.empty-products i {
    font-size: 50px;
    color: #ccc;
    margin-bottom: 20px;
}
@media (max-width: 992px) {
    .shop-container {
        flex-direction: column;
    }
    .shop-sidebar {
        width: 100%;
    }
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 576px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'inc/footer.php'; ?>
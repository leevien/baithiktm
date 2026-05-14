<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

// Xóa sản phẩm
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if($product && $product['image'] && file_exists("../uploads/" . $product['image'])) {
        unlink("../uploads/" . $product['image']);
    }
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: product.php");
    exit();
}

// Lấy danh sách sản phẩm
$stmt = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh mục
$stmt = $conn->query("SELECT * FROM categories WHERE status = 1");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title h1 { font-size: 24px; color: #1a1a2e; }
        
        .btn-add {
            background: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            overflow-x: auto;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { color: #666; font-weight: 600; background: #f8f9fa; }
        
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        
        .btn-edit {
            background: #007bff;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
        }
        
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
            width: 550px;
            border-radius: 20px;
            padding: 25px;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .btn-submit {
            background: #ff6600;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
        }
        .close { float: right; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-shoe-prints"></i> Shop Bán Dép</div>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="product.php" class="menu-item active"><i class="fas fa-box"></i> Sản phẩm</a>
            <a href="category.php" class="menu-item"><i class="fas fa-tags"></i> Danh mục</a>
            <a href="order.php" class="menu-item"><i class="fas fa-truck"></i> Đơn hàng</a>
            <a href="user.php" class="menu-item"><i class="fas fa-users"></i> Người dùng</a>
            <a href="slide.php" class="menu-item"><i class="fas fa-images"></i> Slide</a>
            <a href="../logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title"><h1><i class="fas fa-box"></i> Quản lý Sản phẩm</h1></div>
            <button onclick="showAddModal()" class="btn-add"><i class="fas fa-plus"></i> Thêm sản phẩm</button>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr><th>ID</th><th>Hình</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Giá KM</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php foreach($products as $sp): ?>
                    <tr>
                        <td><?php echo $sp['id']; ?></td>
                        <td><img src="../uploads/<?php echo $sp['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'"></td>
                        <td><?php echo $sp['name']; ?></td>
                        <td><?php echo $sp['cat_name'] ?? '—'; ?></td>
                        <td><?php echo number_format($sp['price']); ?>đ</td>
                        <td><?php echo $sp['price_sale'] > 0 ? number_format($sp['price_sale']).'đ' : '—'; ?></td>
                        <td>
                            <a href="product_edit.php?id=<?php echo $sp['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Sửa</a>
                            <a href="?delete=<?php echo $sp['id']; ?>" class="btn-delete" onclick="return confirm('Xóa sản phẩm này?')"><i class="fas fa-trash"></i> Xóa</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal thêm sản phẩm -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> Thêm sản phẩm mới</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" action="product_add.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category_id" required>
                        <option value="">Chọn danh mục</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá gốc</label>
                    <input type="number" name="price" required>
                </div>
                <div class="form-group">
                    <label>Giá khuyến mãi (để trống nếu không)</label>
                    <input type="number" name="price_sale">
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Lưu sản phẩm</button>
            </form>
        </div>
    </div>
    
    <script>
        function showAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
        }
    </script>
</body>
</html>
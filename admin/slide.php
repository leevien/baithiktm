<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

// Xóa slide
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT image FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    $slide = $stmt->fetch();
    if($slide && $slide['image'] && file_exists("../uploads/" . $slide['image'])) {
        unlink("../uploads/" . $slide['image']);
    }
    $stmt = $conn->prepare("DELETE FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: slide.php");
    exit();
}

// Thêm slide
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'];
    $link = $_POST['link'];
    $status = $_POST['status'];
    
    $target_dir = "../uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO slides (image, title, link, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$image_name, $title, $link, $status]);
    }
    header("Location: slide.php");
    exit();
}

// Lấy danh sách slide
$stmt = $conn->prepare("SELECT * FROM slides ORDER BY id DESC");
$stmt->execute();
$slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Slide</title>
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
        
        .btn-add {
            background: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        
        .slide-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .slide-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .slide-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .slide-info {
            padding: 15px;
        }
        .slide-info h4 { margin-bottom: 5px; }
        .slide-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin: 10px 0;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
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
            <a href="order.php" class="menu-item"><i class="fas fa-truck"></i> Đơn hàng</a>
            <a href="user.php" class="menu-item"><i class="fas fa-users"></i> Người dùng</a>
            <a href="slide.php" class="menu-item active"><i class="fas fa-images"></i> Slide</a>
            <a href="../logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-images"></i> Quản lý Slide</h1>
            </div>
            <button onclick="showAddForm()" class="btn-add"><i class="fas fa-plus"></i> Thêm slide</button>
        </div>
        
        <!-- Form thêm slide -->
        <div id="addForm" class="card" style="display: none;">
            <h3><i class="fas fa-plus-circle"></i> Thêm slide mới</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Tiêu đề</label>
                    <input type="text" name="title" placeholder="Ví dụ: Sale 50%">
                </div>
                <div class="form-group">
                    <label>Link (để trống nếu không)</label>
                    <input type="text" name="link" placeholder="/sanpham.php">
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="1">Hiển thị</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>
                <button type="submit" name="add" class="btn-add"><i class="fas fa-save"></i> Lưu slide</button>
                <button type="button" onclick="hideAddForm()" style="background:#6c757d; margin-left:10px;" class="btn-add">Hủy</button>
            </form>
        </div>
        
        <!-- Danh sách slide -->
        <div class="slide-grid">
            <?php foreach($slides as $slide): ?>
            <div class="slide-card">
                <img src="../uploads/<?php echo $slide['image']; ?>" onerror="this.src='https://via.placeholder.com/300x180'">
                <div class="slide-info">
                    <h4><?php echo $slide['title'] ?: 'Slide ' . $slide['id']; ?></h4>
                    <div class="slide-status <?php echo $slide['status'] == 1 ? 'status-active' : 'status-inactive'; ?>">
                        <?php echo $slide['status'] == 1 ? '✓ Hiển thị' : '✗ Ẩn'; ?>
                    </div>
                    <a href="?delete=<?php echo $slide['id']; ?>" class="btn-delete" onclick="return confirm('Xóa slide này?')"><i class="fas fa-trash"></i> Xóa</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
        function showAddForm() {
            document.getElementById('addForm').style.display = 'block';
        }
        function hideAddForm() {
            document.getElementById('addForm').style.display = 'none';
        }
    </script>
</body>
</html>
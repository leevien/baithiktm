<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$item = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$item->execute([$id]);
$cat = $item->fetch(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $status = $_POST['status'];
    $conn->prepare("UPDATE categories SET name = ?, status = ? WHERE id = ?")->execute([$name, $status, $id]);
    header("Location: category.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sửa danh mục</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial; background: #f0f2f5; }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            position: fixed;
            height: 100%;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover { background: #ff6600; }
        .content {
            margin-left: 250px;
            padding: 50px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background: #ff6600;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="color:white;">Admin Panel</h3>
        <a href="dashboard.php">Dashboard</a>
        <a href="product.php">Sản phẩm</a>
        <a href="category.php">Danh mục</a>
        <a href="order.php">Đơn hàng</a>
        <a href="user.php">Người dùng</a>
        <a href="slide.php">Slide</a>
        <a href="../logout.php">Đăng xuất</a>
    </div>
    
    <div class="content">
        <div class="card">
            <h2>✏️ Sửa danh mục</h2>
            <form method="POST">
                <input type="text" name="name" value="<?= $cat['name'] ?>" required>
                <select name="status">
                    <option value="1" <?= $cat['status'] == 1 ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= $cat['status'] == 0 ? 'selected' : '' ?>>Ẩn</option>
                </select>
                <button type="submit">Cập nhật</button>
                <a href="category.php" style="margin-left: 10px; color: #666;">Hủy</a>
            </form>
        </div>
    </div>
</body>
</html>
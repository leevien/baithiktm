<?php
require_once '../inc/config.php';
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

$message = '';
$error = '';

// Upload ảnh đơn
if(isset($_POST['upload_single'])) {
    $target_dir = "../uploads/";
    $file_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $message = "Upload ảnh thành công! Tên file: " . $file_name;
    } else {
        $error = "Upload thất bại!";
    }
}

// Upload nhiều ảnh
if(isset($_POST['upload_multiple'])) {
    $target_dir = "../uploads/";
    $uploaded = 0;
    
    foreach($_FILES["images"]["tmp_name"] as $key => $tmp_name) {
        if($_FILES["images"]["error"][$key] == 0) {
            $file_name = basename($_FILES["images"]["name"][$key]);
            $target_file = $target_dir . $file_name;
            
            if(move_uploaded_file($tmp_name, $target_file)) {
                $uploaded++;
            }
        }
    }
    $message = "Đã upload $uploaded ảnh thành công!";
}

// Lấy danh sách ảnh hiện có
$images = glob("../uploads/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload ảnh - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .admin-container { display: flex; }
        .sidebar {
            width: 260px;
            background: #2c3e50;
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .sidebar a:hover { background: #34495e; }
        .content {
            flex: 1;
            padding: 20px;
        }
        h1 { margin-bottom: 20px; color: #2c3e50; }
        .upload-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .upload-box h3 { margin-bottom: 15px; }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .image-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            text-align: center;
        }
        .image-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .image-item p {
            padding: 8px;
            font-size: 12px;
            background: #f8f9fa;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            margin: 5px;
            cursor: pointer;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="file"] {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3 style="color:white;">👑 Admin Panel</h3>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="user/index.php">👤 Quản lý User</a>
            <a href="loaisp/index.php">📁 Quản lý Loại SP</a>
            <a href="sanpham/index.php">👟 Quản lý Sản phẩm</a>
            <a href="donhang/index.php">📦 Quản lý Đơn hàng</a>
            <a href="slide/index.php">🎠 Quản lý Slide</a>
            <a href="contacts/index.php">💬 Quản lý Liên hệ</a>
            <a href="magiamgia/index.php">🏷️ Mã giảm giá</a>
            <a href="upload_images.php" style="background:#3498db;">📸 Upload ảnh</a>
            <a href="../logout.php">🚪 Đăng xuất</a>
        </div>
        
        <div class="content">
            <h1>📸 Quản lý ảnh</h1>
            
            <?php if($message): ?>
                <div class="message">✅ <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Upload ảnh đơn -->
            <div class="upload-box">
                <h3>Upload ảnh đơn</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="image" accept="image/*" required>
                    <button type="submit" name="upload_single">Upload</button>
                </form>
            </div>
            
            <!-- Upload nhiều ảnh -->
            <div class="upload-box">
                <h3>Upload nhiều ảnh cùng lúc</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="images[]" accept="image/*" multiple required>
                    <button type="submit" name="upload_multiple">Upload tất cả</button>
                </form>
            </div>
            
            <!-- Danh sách ảnh hiện có -->
            <div class="upload-box">
                <h3>📷 Thư viện ảnh (<?php echo count($images); ?> ảnh)</h3>
                <div class="image-grid">
                    <?php foreach($images as $image): 
                        $filename = basename($image);
                    ?>
                        <div class="image-item">
                            <img src="<?php echo $image; ?>" alt="<?php echo $filename; ?>">
                            <p><?php echo $filename; ?></p>
                            <button class="btn-delete" onclick="deleteImage('<?php echo $filename; ?>')">Xóa</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function deleteImage(filename) {
        if(confirm('Xóa ảnh ' + filename + '?')) {
            window.location.href = 'delete_image.php?file=' + filename;
        }
    }
    </script>
</body>
</html>
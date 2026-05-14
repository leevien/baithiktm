<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

$message = '';
$error = '';

// Tạo thư mục uploads với đường dẫn tuyệt đối
$target_dir = dirname(__DIR__) . '/uploads/';

// Kiểm tra và tạo thư mục
if(!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Upload ảnh
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    if($_FILES['image']['error'] == 0) {
        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Kiểm tra file ảnh
        $check = getimagesize($_FILES['image']['tmp_name']);
        if($check !== false) {
            if(in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $message = "Upload thành công! Tên file: " . $file_name;
                } else {
                    $error = "Không thể di chuyển file. Kiểm tra quyền thư mục!";
                }
            } else {
                $error = "Chỉ chấp nhận JPG, PNG, GIF!";
            }
        } else {
            $error = "File không phải ảnh!";
        }
    } else {
        $error = "Lỗi upload file!";
    }
}

// Xóa ảnh
if(isset($_GET['delete'])) {
    $file = $target_dir . basename($_GET['delete']);
    if(file_exists($file)) {
        unlink($file);
        $message = "Đã xóa ảnh!";
    }
    header("Location: upload_image.php");
    exit();
}

// Lấy danh sách ảnh
$images = glob($target_dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Upload ảnh - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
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
            margin: 5px 0;
        }
        .sidebar a:hover { background: #ff6600; }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .upload-area {
            border: 2px dashed #ddd;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            border-radius: 10px;
        }
        .upload-area:hover {
            border-color: #ff6600;
            background: #f8f9fa;
        }
        input[type="file"] {
            display: none;
        }
        button {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .image-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .image-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .image-item .info {
            padding: 10px;
            font-size: 12px;
            background: #f8f9fa;
            text-align: center;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
        }
        .btn-copy {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        h2 { margin-bottom: 15px; }
        .note {
            background: #fff3cd;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="color:white; margin-bottom:20px;">Admin Panel</h3>
        <a href="dashboard.php">Dashboard</a>
        <a href="product.php">Sản phẩm</a>
        <a href="category.php">Danh mục</a>
        <a href="order.php">Đơn hàng</a>
        <a href="user.php">Người dùng</a>
        <a href="slide.php">Slide</a>
        <a href="upload_image.php" style="background:#ff6600;">Upload ảnh</a>
        <a href="../logout.php">Đăng xuất</a>
    </div>
    
    <div class="content">
        <div class="card">
            <h2>📤 Upload ảnh lên website</h2>
            <?php if($message): ?>
                <div class="message">✅ <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                    <span style="font-size: 48px;">📸</span>
                    <p>Click để chọn ảnh từ máy tính</p>
                    <p style="font-size: 12px; color: #666;">Hỗ trợ: JPG, PNG, GIF (tối đa 5MB)</p>
                </div>
                <input type="file" name="image" id="fileInput" accept="image/*" onchange="document.getElementById('uploadForm').submit()">
            </form>
            
            <div class="note">
                <strong>📌 Lưu ý:</strong> Sau khi upload thành công, copy tên ảnh và vào phpMyAdmin để cập nhật vào bảng products (cột image)
            </div>
        </div>
        
        <div class="card">
            <h2>📷 Thư viện ảnh (<?php echo count($images); ?> ảnh)</h2>
            <?php if(empty($images)): ?>
                <p>Chưa có ảnh nào. Hãy upload ảnh đầu tiên!</p>
            <?php else: ?>
                <div class="image-grid">
                    <?php foreach($images as $image): 
                        $filename = basename($image);
                    ?>
                        <div class="image-item">
                            <img src="<?php echo str_replace(dirname(__DIR__), '..', $image); ?>" alt="<?php echo $filename; ?>">
                            <div class="info">
                                <p><strong><?php echo $filename; ?></strong></p>
                                <button class="btn-copy" onclick="copyToClipboard('<?php echo $filename; ?>')">📋 Copy tên</button>
                                <a href="?delete=<?php echo $filename; ?>" class="btn-delete" onclick="return confirm('Xóa ảnh này?')">🗑️ Xóa</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            alert('✅ Đã copy: ' + text);
        }
    </script>
</body>
</html>
<?php
require_once '../inc/config.php';

if(!isAdmin()) {
    header("Location: ../dangnhap.php");
    exit();
}

$message = '';
$error = '';

// Upload ảnh
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload'])) {
    $target_dir = "../uploads/";
    
    // Tạo thư mục nếu chưa có
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Kiểm tra file ảnh thật
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check !== false) {
        // Cho phép các định dạng
        if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif") {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $message = "Upload ảnh thành công! Tên file: " . $file_name;
            } else {
                $error = "Lỗi khi upload ảnh!";
            }
        } else {
            $error = "Chỉ chấp nhận file JPG, JPEG, PNG, GIF!";
        }
    } else {
        $error = "File không phải là ảnh!";
    }
}

// Xóa ảnh
if(isset($_GET['delete'])) {
    $file = "../uploads/" . basename($_GET['delete']);
    if(file_exists($file)) {
        unlink($file);
        $message = "Đã xóa ảnh!";
    }
    header("Location: upload.php");
    exit();
}

// Lấy danh sách ảnh
$images = glob("../uploads/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload ảnh - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        h1 { margin-bottom: 20px; color: #2c3e50; }
        .upload-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .upload-box h3 { margin-bottom: 15px; }
        input[type="file"] { margin: 10px 0; }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .image-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .image-item p {
            padding: 8px;
            font-size: 11px;
            word-break: break-all;
            background: #f8f9fa;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            margin: 5px;
            border-radius: 3px;
            cursor: pointer;
        }
        .btn-copy {
            background: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            margin: 5px;
            border-radius: 3px;
            cursor: pointer;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #ff6600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📸 Quản lý ảnh</h1>
        
        <div class="upload-box">
            <h3>📤 Upload ảnh mới</h3>
            <?php if($message): ?>
                <div class="message">✅ <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="image" accept="image/*" required>
                <button type="submit" name="upload">📤 Upload ảnh</button>
            </form>
            <p style="margin-top: 10px; font-size: 12px; color: #666;">
                <i class="fas fa-info-circle"></i> Hỗ trợ: JPG, PNG, GIF. Dung lượng tối đa: 5MB
            </p>
        </div>
        
        <div class="upload-box">
            <h3>📷 Thư viện ảnh (<?php echo count($images); ?> ảnh)</h3>
            <?php if(empty($images)): ?>
                <p>Chưa có ảnh nào. Hãy upload ảnh đầu tiên!</p>
            <?php else: ?>
                <div class="image-grid">
                    <?php foreach($images as $image): 
                        $filename = basename($image);
                    ?>
                        <div class="image-item">
                            <img src="<?php echo $image; ?>" alt="<?php echo $filename; ?>">
                            <p><?php echo $filename; ?></p>
                            <button class="btn-copy" onclick="copyToClipboard('<?php echo $filename; ?>')">📋 Copy tên</button>
                            <button class="btn-delete" onclick="deleteImage('<?php echo $filename; ?>')">🗑️ Xóa</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="upload-box">
            <h3>📝 Hướng dẫn đặt tên ảnh</h3>
            <ul style="margin-left: 20px; line-height: 1.8;">
                <li><strong>Ảnh sản phẩm:</strong> dep1.jpg, dep2.jpg, dep3.jpg ...</li>
                <li><strong>Ảnh slide:</strong> slide1.jpg, slide2.jpg, slide3.jpg ...</li>
                <li><strong>Sau khi upload xong</strong>, copy tên ảnh và cập nhật vào database</li>
            </ul>
        </div>
        
        <a href="../admin/dashboard.php" class="back-link">← Về trang admin</a>
    </div>
    
    <script>
        function copyToClipboard(filename) {
            navigator.clipboard.writeText(filename);
            alert('Đã copy: ' + filename);
        }
        
        function deleteImage(filename) {
            if(confirm('Xóa ảnh ' + filename + '?')) {
                window.location.href = '?delete=' + filename;
            }
        }
    </script>
</body>
</html>
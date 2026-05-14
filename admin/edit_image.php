<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

// Tạo thư mục uploads nếu chưa có
$upload_dir = dirname(__DIR__) . '/uploads/';
if(!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Lấy danh sách sản phẩm
$products = $conn->query("SELECT id, name, image FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách ảnh có sẵn trong thư mục uploads
$images = glob($upload_dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
$image_names = array_map('basename', $images);

// Cập nhật ảnh cho sản phẩm
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $image = $_POST['image'];
    $conn->prepare("UPDATE products SET image = ? WHERE id = ?")->execute([$image, $id]);
    header("Location: edit_image.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gán ảnh cho sản phẩm</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1200px; margin: auto; }
        h2 { margin-bottom: 20px; color: #2c3e50; }
        .card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        select, button { padding: 8px 12px; border-radius: 5px; }
        select { border: 1px solid #ddd; }
        button { background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; background: #f0f0f0; }
        .no-image { color: #999; font-style: italic; }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        .image-item {
            text-align: center;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
        }
        .image-item img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .image-item p {
            font-size: 11px;
            margin-top: 8px;
            word-break: break-all;
            color: #666;
        }
        .btn-back {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-back:hover { background: #5a6268; }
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
    <div class="container">
        <a href="dashboard.php" class="btn-back">← Quay lại Dashboard</a>
        
        <div class="card">
            <h2>📷 Gán ảnh cho sản phẩm</h2>
            <form method="POST">
                </table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Ảnh hiện tại</th>
                            <th>Chọn ảnh mới</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $sp): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $sp['id'] ?>">
                            <tr>
                                <td><?= $sp['id'] ?></td>
                                <td><?= htmlspecialchars($sp['name']) ?></td>
                                <td>
                                    <?php if($sp['image'] && file_exists($upload_dir . $sp['image'])): ?>
                                        <img src="../uploads/<?= $sp['image'] ?>" class="product-img">
                                    <?php else: ?>
                                        <span class="no-image">Chưa có ảnh</span>
                                    <?php endif; ?>
                                 </td>
                                <td>
                                    <select name="image">
                                        <option value="">-- Chọn ảnh --</option>
                                        <?php foreach($image_names as $img): ?>
                                            <option value="<?= $img ?>" <?= $sp['image'] == $img ? 'selected' : '' ?>><?= $img ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                 </td>
                                <td><button type="submit" name="update">Cập nhật</button></td>
                             </tr>
                        </form>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
            
            <div class="note">
                <strong>📌 Hướng dẫn:</strong> Chọn ảnh từ dropdown, sau đó click "Cập nhật".<br>
                Nếu chưa có ảnh trong dropdown, hãy upload ảnh trước vào thư mục <strong>uploads/</strong>
            </div>
        </div>
        
        <div class="card">
            <h2>📁 Danh sách ảnh có sẵn trong thư mục uploads</h2>
            <?php if(empty($images)): ?>
                <p style="color: #999;">Chưa có ảnh nào! Hãy upload ảnh vào thư mục <strong>uploads/</strong></p>
            <?php else: ?>
                <div class="image-grid">
                    <?php foreach($images as $img): 
                        $filename = basename($img);
                    ?>
                        <div class="image-item">
                            <img src="<?= str_replace(dirname(__DIR__), '..', $img) ?>" alt="<?= $filename ?>">
                            <p><?= $filename ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
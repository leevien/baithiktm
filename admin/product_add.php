<?php
session_start();
require_once '../inc/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $price_sale = $_POST['price_sale'] ?: 0;
    $description = $_POST['description'];
    
    // Upload ảnh
    $target_dir = "../uploads/";
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, price_sale, image, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category_id, $price, $price_sale, $image_name, $description]);
        header("Location: product.php");
        exit();
    } else {
        echo "Upload ảnh thất bại!";
    }
}
?>
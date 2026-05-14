<?php
require_once '../inc/config.php';
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['file'])) {
    $file = "../uploads/" . basename($_GET['file']);
    if(file_exists($file)) {
        unlink($file);
    }
}
header("Location: upload_images.php");
exit();
?>
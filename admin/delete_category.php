<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Check if category has products
    $check = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = :id");
    $check->execute(['id' => $id]);
    $count = $check->fetchColumn();

    if ($count > 0) {
        echo "<script>alert('Cannot delete category with products.'); window.location='categories.php';</script>";
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: categories.php");
exit;
?>
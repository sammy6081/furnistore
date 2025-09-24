<?php

declare(strict_types=1);

/**
 * public/cart_ajax.php
 * Handles add/remove/update cart via AJAX.
 */

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/Product.php';

session_start();

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

$prodModel = new Product();

if ($action === 'add') {
    $id = (int) ($_POST['id'] ?? 0);
    $qty = max(1, (int) ($_POST['qty'] ?? 1));
    $product = $prodModel->find($id);
    if (!$product) {
        echo json_encode(['error' => 'Product not found']);
        exit();
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    echo json_encode(['success' => true, 'cart_count' => array_sum($_SESSION['cart'])]);
    exit();
}

if ($action === 'remove') {
    $id = (int) ($_POST['id'] ?? 0);
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    echo json_encode(['success' => true, 'cart_count' => array_sum($_SESSION['cart'] ?? [])]);
    exit();
}

if ($action === 'fetch') {
    $count = array_sum($_SESSION['cart'] ?? []);
    echo json_encode(['cart_count' => $count]);
    exit();
}

echo json_encode(['error' => 'Invalid action']);
exit();

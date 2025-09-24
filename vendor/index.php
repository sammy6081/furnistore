<?php

declare(strict_types=1);

/**
 * admin/index.php - very small admin panel
 * Basic auth guard: in production, create admin user with role=admin.
 */

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Order.php';
require_once __DIR__ . '/../app/core/Auth.php';

session_start();

$userId = \Auth::userId();
if (!$userId) {
    header('Location: /login');
    exit();
}

$userModel = new User();
$user = $userModel->find($userId);
if (!$user || $user['role'] !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit();
}

$productModel = new Product();
$orderModel = new Order();
$products = $productModel->all(50, 0);
$orders = $orderModel->all();

echo '<!doctype html><html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="/assets/tailwind.css"></head><body class="p-4">';
echo '<h1 class="text-2xl font-bold">Admin Dashboard</h1>';
echo '<section class="mt-4"><h2 class="font-bold">Products</h2>';
echo '<a href="product_new.php" class="bg-furniture text-white px-3 py-1 rounded">New Product</a>';
echo '<ul>';
foreach ($products as $p) {
    echo '<li>' . htmlspecialchars($p['name'], ENT_QUOTES) . ' - $' . number_format((float) $p['price'], 2) . ' <a href="edit_product.php?id=' . (int) $p['id'] . '">Edit</a></li>';
}
echo '</ul></section>';

echo '<section class="mt-6"><h2 class="font-bold">Orders</h2>';
echo '<ul>';
foreach ($orders as $o) {
    echo '<li>Order #' . (int) $o['id'] . ' - ' . htmlspecialchars($o['email'] ?? 'Guest') . ' - ' . htmlspecialchars($o['status']) . '</li>';
}
echo '</ul></section>';
echo '</body></html>';

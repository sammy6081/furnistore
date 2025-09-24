<?php
require_once '../../config/database.php';
require_once '../../app/models/Product.php';

$productModel = new Product($pdo);
$products = $productModel->all();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="/assets/tailwind.css" rel="stylesheet">
</head>
<body class="p-8">
    <h1 class="text-2xl font-bold mb-4">Products</h1>
    <a href="create.php" class="bg-green-600 text-white px-4 py-2 rounded">Add New</a>
    <table class="table-auto w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Image</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td class="p-2 border"><?= $p['id'] ?></td>
                <td class="p-2 border"><?= htmlspecialchars($p['name']) ?></td>
                <td class="p-2 border">$<?= number_format($p['price'], 2) ?></td>
                <td class="p-2 border"><img src="/uploads/<?= $p['image'] ?>" class="h-12"></td>
                <td class="p-2 border">
                    <a href="edit.php?id=<?= $p['id'] ?>" class="text-blue-600">Edit</a> | 
                    <a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')" class="text-red-600">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

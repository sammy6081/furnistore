<?php
require_once '../../config/database.php';
require_once '../../app/models/Product.php';
require_once '../../app/helpers/ImageUpload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $uploader = new ImageUpload();
        $image = $uploader->upload($_FILES['image']);

        $product = new Product($pdo);
        $product->create($_POST['name'], $_POST['description'], $_POST['price'], $_POST['category_id'], $image);

        header("Location: list.php?success=1");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="/assets/tailwind.css" rel="stylesheet">
</head>
<body class="p-8">
    <h1 class="text-2xl font-bold mb-4">Add Product</h1>
    <?php if (isset($error)): ?>
        <p class="text-red-500"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="name" placeholder="Product Name" required class="border p-2 w-full">
        <textarea name="description" placeholder="Description" class="border p-2 w-full"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required class="border p-2 w-full">
        <input type="number" name="category_id" placeholder="Category ID" required class="border p-2 w-full">
        <input type="file" name="image" accept="image/*" required class="block">
        <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
    </form>
</body>
</html>

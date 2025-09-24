<?php
require_once '../../config/database.php';
require_once '../../app/models/Product.php';
require_once '../../app/helpers/ImageUpload.php';

$productModel = new Product($pdo);
$product = $productModel->find($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $image = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $uploader = new ImageUpload();
            $image = $uploader->upload($_FILES['image']);
        }

        $productModel->update($_GET['id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['category_id'], $image);
        header("Location: list.php?updated=1");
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
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>
    <?php if (isset($error)): ?>
        <p class="text-red-500"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="border p-2 w-full">
        <textarea name="description" class="border p-2 w-full"><?= htmlspecialchars($product['description']) ?></textarea>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required class="border p-2 w-full">
        <input type="number" name="category_id" value="<?= htmlspecialchars($product['category_id']) ?>" required class="border p-2 w-full">
        <input type="file" name="image" accept="image/*" class="block">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</body>
</html>

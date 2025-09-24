<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Get product by ID
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    require "includes/footer.php";
    exit;
}

// Update product
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $slug = strtolower(str_replace(" ", "-", $name));
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // Handle image
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../images/" . $image);
    } else {
        $image = $product['image']; // keep old image
    }

    $stmt = $pdo->prepare("UPDATE products SET 
        name = :name, 
        slug = :slug, 
        description = :description, 
        price = :price, 
        stock = :stock, 
        image = :image,
        category_id = :category_id 
        WHERE id = :id");

    $stmt->execute([
        'name' => $name,
        'slug' => $slug,
        'description' => $description,
        'price' => $price,
        'stock' => $stock,
        'image' => $image,
        'category_id' => $category_id,
        'id' => $id
    ]);

    header("Location: products.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Edit Product</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" required><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <div class="mb-3">
      <label>Price</label>
      <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Stock</label>
      <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control">
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Image</label><br>
      <img src="../images/<?= $product['image'] ?>" width="80" class="mb-2"><br>
      <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-success">Update Product</button>
    <a href="products.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php include "includes/footer.php"; ?>

<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $slug = strtolower(str_replace(" ", "-", $name));
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // Upload image
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../images/" . $image);

    $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, stock, image, category_id) 
                           VALUES (:name, :slug, :description, :price, :stock, :image, :category_id)");
    $stmt->execute([
        'name' => $name,
        'slug' => $slug,
        'description' => $description,
        'price' => $price,
        'stock' => $stock,
        'image' => $image,
        'category_id' => $category_id
    ]);

    header("Location: products.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Add Product</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>Price</label>
      <input type="number" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stock</label>
      <input type="number" name="stock" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control">
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Image</label>
      <input type="file" name="image" class="form-control" required>
    </div>
    <button type="submit" name="submit" class="btn btn-success">Save Product</button>
    <a href="products.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php include "includes/footer.php"; ?>

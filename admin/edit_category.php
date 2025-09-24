<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: categories.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
$stmt->execute(['id' => $id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    echo "<div class='alert alert-danger'>Category not found.</div>";
    require "includes/footer.php";
    exit;
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $slug = strtolower(str_replace(" ", "-", $name));

    $stmt = $pdo->prepare("UPDATE categories SET name = :name, slug = :slug WHERE id = :id");
    $stmt->execute([
        'name' => $name,
        'slug' => $slug,
        'id' => $id
    ]);

    header("Location: categories.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Edit Category</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update Category</button>
    <a href="categories.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php include "includes/footer.php"; ?>

<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $slug = strtolower(str_replace(" ", "-", $name));

    $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (:name, :slug)");
    $stmt->execute([
        'name' => $name,
        'slug' => $slug
    ]);

    header("Location: categories.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Add Category</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <button type="submit" name="submit" class="btn btn-success">Save Category</button>
    <a href="categories.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php include "includes/footer.php"; ?>

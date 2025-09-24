<?php
require "config/config.php";
require "includes/header.php";

// =======================
// Validate and Fetch Product
// =======================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}
?>

<div class="container my-5">
  <div class="row">
    <!-- Product Image -->
    <div class="col-md-6">
      <img src="<?php echo BASE_URL; ?>public/uploads/<?php echo $product['image']; ?>" 
           alt="<?php echo htmlspecialchars($product['name']); ?>" 
           class="img-fluid rounded shadow-sm"
           style="max-height: 450px; object-fit: cover; width: 100%;">
    </div>

    <!-- Product Details -->
    <div class="col-md-6">
      <h2><?php echo htmlspecialchars($product['name']); ?></h2>
      <h4 class="text-primary mb-3">
        ₦<?php echo number_format($product['price']); ?>
      </h4>

      <p class="text-muted mb-2">
        <strong>Stock:</strong> 
        <?php echo $product['stock'] > 0 ? $product['stock'] . " available" : "Out of stock"; ?>
      </p>

      <p class="mb-4"><?php echo htmlspecialchars($product['description']); ?></p>

      <?php if ($product['stock'] > 0): ?>
        <form action="cart.php" method="POST" class="mb-3">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <button type="submit" class="btn btn-primary btn-lg w-100">
            Add to Cart
          </button>
        </form>
      <?php else: ?>
        <button class="btn btn-secondary btn-lg w-100" disabled>Out of Stock</button>
      <?php endif; ?>

      <a href="products.php" class="btn btn-outline-dark w-100 mt-2">← Back to Products</a>
    </div>
  </div>

  <!-- =======================
       Related Products Section
  ======================== -->
  <div class="mt-5">
    <h3 class="mb-4">You may also like</h3>
    <div class="row">
      <?php
      $relStmt = $pdo->prepare("
        SELECT * FROM products 
        WHERE category_id = :cat_id AND id != :id 
        ORDER BY RAND() LIMIT 4
      ");
      $relStmt->execute(['cat_id' => $product['category_id'], 'id' => $product['id']]);
      $related = $relStmt->fetchAll(PDO::FETCH_ASSOC);

      if ($related):
        foreach ($related as $rel): ?>
          <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?php echo BASE_URL; ?>public/uploads/<?php echo $rel['image']; ?>" 
                   class="card-img-top" 
                   alt="<?php echo htmlspecialchars($rel['name']); ?>"
                   style="height: 200px; object-fit: cover;">
              <div class="card-body d-flex flex-column">
                <h6 class="card-title"><?php echo htmlspecialchars($rel['name']); ?></h6>
                <p class="text-primary mb-2">₦<?php echo number_format($rel['price']); ?></p>
                <a href="product_detail.php?id=<?php echo $rel['id']; ?>" 
                   class="btn btn-outline-dark btn-sm mt-auto">View</a>
              </div>
            </div>
          </div>
        <?php endforeach;
      else: ?>
        <p class="text-muted">No related products found.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require "includes/footer.php"; ?>

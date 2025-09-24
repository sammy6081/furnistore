<?php
require "config/config.php";
require "includes/header.php";

// =======================
// Fetch Categories
// =======================
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// =======================
// Handle Filter + Search
// =======================
$category_id = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// =======================
// Pagination setup
// =======================
$limit = 6; // products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// =======================
// Build Query for Count
// =======================
$countQuery = "SELECT COUNT(*) FROM products WHERE 1";
$params = [];

if ($category_id > 0) {
    $countQuery .= " AND category_id = :cat_id";
    $params['cat_id'] = $category_id;
}
if ($search !== '') {
    $countQuery .= " AND (name LIKE :search OR description LIKE :search)";
    $params['search'] = "%$search%";
}

// Count total products
$countStmt = $pdo->prepare($countQuery);
$countStmt->execute($params);
$total_products = $countStmt->fetchColumn();
$total_pages = ceil($total_products / $limit);

// =======================
// Fetch Products
// =======================
$productQuery = str_replace("COUNT(*)", "*", $countQuery) . " LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($productQuery);

foreach ($params as $key => $value) {
    $stmt->bindValue(":$key", $value);
}
$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Our Furniture Collection</h2>

  <!-- ======================= -->
  <!-- Category + Search Form -->
  <!-- ======================= -->
  <form method="GET" class="mb-4">
    <div class="row justify-content-center g-2">
      <div class="col-md-3">
        <select name="category" class="form-select" onchange="this.form.submit()">
          <option value="0">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" 
              <?php if ($category_id == $cat['id']) echo "selected"; ?>>
              <?php echo htmlspecialchars($cat['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <div class="input-group">
          <input type="text" name="search" 
                 value="<?php echo htmlspecialchars($search); ?>" 
                 class="form-control" placeholder="Search products...">
          <button class="btn btn-outline-primary" type="submit">Search</button>
        </div>
      </div>
    </div>
  </form>

  <!-- ======================= -->
  <!-- Product Grid -->
  <!-- ======================= -->
  <div class="row g-4">
    <?php foreach ($products as $product): ?>
      <div class="col-md-4 col-sm-6">
        <div class="card h-100 shadow-sm border-0">
          <img src="<?php echo BASE_URL; ?>public/uploads/<?php echo $product['image']; ?>" 
               class="card-img-top" 
               alt="<?php echo htmlspecialchars($product['name']); ?>"
               style="height: 250px; object-fit: cover; border-top-left-radius: .75rem; border-top-right-radius: .75rem;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
            <p class="card-text text-muted mb-2">
              ₦<?php echo number_format($product['price']); ?>
            </p>
            <p class="text-truncate mb-3"><?php echo htmlspecialchars($product['description']); ?></p>
            <div class="mt-auto">
              <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                 class="btn btn-outline-primary w-100 mb-2">
                 View Details
              </a>
              <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- ======================= -->
  <!-- Pagination -->
  <!-- ======================= -->
  <?php if ($total_pages > 1): ?>
  <nav aria-label="Page navigation">
    <ul class="pagination justify-content-center mt-4">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
          <a class="page-link" 
             href="?category=<?php echo $category_id; ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>">
            <?php echo $i; ?>
          </a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>

</div>

<?php require "includes/footer.php"; ?>

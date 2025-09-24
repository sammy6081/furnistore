<?php require __DIR__ . "/../layouts/header.php"; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Our Furniture Collection</h2>

  <!-- Category Filter -->
  <form method="GET" class="mb-4 text-center">
    <div class="row justify-content-center">
      <div class="col-md-4">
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
    </div>
  </form>

  <!-- Search -->
  <form method="GET" class="mb-4 text-center">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary">Search</button>
      </div>
    </div>
  </form>

  <!-- Product Grid -->
  <div class="row">
    <?php foreach ($products as $product): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <img src="public/uploads/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
          <div class="card-body">
            <h5 class="card-title"><?php echo $product['name']; ?></h5>
            <p class="card-text"><?php echo $product['description']; ?></p>
            <p class="text-primary">₦<?php echo number_format($product['price']); ?></p>
            <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . "/../layouts/footer.php"; ?>

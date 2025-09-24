<div class="p-5 mb-4 bg-light rounded-3">
  <div class="container-fluid py-5">
    <h1 class="display-5 fw-bold">Welcome to FurniStore</h1>
    <p class="col-md-8 fs-4">Find premium furniture for your home and office.</p>
    <a class="btn btn-primary btn-lg" href="/products">Shop Now</a>
  </div>
</div>

<h2>Featured Products</h2>
<div class="row">
  <?php foreach ($featured as $item): ?>
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
          <p class="card-text">₦<?= number_format($item['price']) ?></p>
          <a href="#" class="btn btn-sm btn-outline-primary">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . "/../layouts/header.php"; ?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-6">
      <img src="public/uploads/<?php echo $product['image']; ?>" class="img-fluid rounded" alt="<?php echo $product['name']; ?>">
    </div>
    <div class="col-md-6">
      <h2><?php echo $product['name']; ?></h2>
      <p><?php echo $product['description']; ?></p>
      <p class="text-primary fs-4">₦<?php echo number_format($product['price']); ?></p>

      <!-- Add to Cart Form -->
      <form action="index.php?controller=cart&action=add" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <button type="submit" class="btn btn-primary">Add to Cart</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . "/../layouts/footer.php"; ?>

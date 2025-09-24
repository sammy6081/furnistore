<?php include "includes/header.php"; ?>

<div class="container mt-4 text-center">
  <h2>🎉 Thank You!</h2>
  <p>Your order has been placed successfully.</p>
  <p><strong>Order ID:</strong> <?= htmlspecialchars($_GET['order_id'] ?? '') ?></p>
  <a href="index.php" class="btn btn-primary">Continue Shopping</a>
</div>

<?php include "includes/footer.php"; ?>

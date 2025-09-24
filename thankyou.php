<?php
session_start();

// Clear cart session just in case
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

$orderNumber = $_GET['order_number'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">

  <div class="alert alert-success shadow-sm p-4 rounded">
    <h3 class="mb-3">✅ Thank you for your order!</h3>

    <?php if ($orderNumber): ?>
      <p>Your order number is <strong><?php echo htmlspecialchars($orderNumber); ?></strong>.</p>
      <p class="text-muted">You will receive an email confirmation with details shortly.</p>
    <?php else: ?>
      <p class="text-danger">We couldn’t find an order number. Please check your orders in your account.</p>
    <?php endif; ?>

    <a href="products.php" class="btn btn-outline-primary mt-3">Continue Shopping</a>
    <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
  </div>

</body>
</html>

<?php
session_start();
require "config/config.php";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ Handle add to cart (from your form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = intval($_POST['product_id']);

    // Fetch product
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => 1,
                'image' => $product['image']
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

// ✅ Handle remove (via link)
if (isset($_GET['action']) && $_GET['action'] === "remove") {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// ✅ Handle update quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Your Shopping Cart</h2>
  <?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info">Your cart is empty.</div>
  <?php else: ?>
    <form method="POST">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $total = 0;
          foreach ($_SESSION['cart'] as $id => $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
          ?>
          <tr>
            <td><img src="<?php echo BASE_URL; ?>public/uploads/<?php echo $item['image']; ?>" width="60"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>₦<?= number_format($item['price'], 2) ?></td>
            <td>
              <input type="number" name="qty[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width:70px;">
            </td>
            <td>₦<?= number_format($subtotal, 2) ?></td>
            <td><a href="cart.php?action=remove&id=<?= $id ?>" class="btn btn-danger btn-sm">Remove</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <h4>Total: ₦<?= number_format($total, 2) ?></h4>
      <button type="submit" name="update_cart" class="btn btn-primary">Update Cart</button>
      <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </form>
  <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
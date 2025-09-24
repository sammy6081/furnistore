<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = $_GET['id'];

// Fetch order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
$stmt->execute(['id' => $id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>Order not found.</div>";
    exit;
}

// Fetch order items
$stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE order_id = :order_id");
$stmt->execute(['order_id' => $id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $stmt->execute(['status' => $status, 'id' => $id]);
    header("Location: order_detail.php?id=" . $id);
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Order #<?= $order['id'] ?></h2>
  <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
  <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($order['customer_address'])) ?></p>
  <p><strong>Total:</strong> ₦<?= number_format($order['total'], 2) ?></p>
  <p><strong>Date:</strong> <?= $order['created_at'] ?></p>

  <form method="POST" class="mb-3">
    <label for="status">Update Status:</label>
    <select name="status" class="form-control" style="max-width:200px; display:inline-block;">
      <?php 
      $statuses = ['pending','processing','shipped','completed','cancelled'];
      foreach ($statuses as $s): ?>
        <option value="<?= $s ?>" <?= $order['status'] == $s ? 'selected' : '' ?>>
          <?= ucfirst($s) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-success btn-sm">Update</button>
  </form>

  <h4>Items</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td>₦<?= number_format($item['price'], 2) ?></td>
          <td><?= $item['quantity'] ?></td>
          <td>₦<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include "includes/footer.php"; ?>

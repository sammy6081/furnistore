<?php
session_start();
require "../config/config.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch orders
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h2>Orders</h2>

  <?php if (empty($orders)): ?>
    <div class="alert alert-info">No orders yet.</div>
  <?php else: ?>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td><?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= htmlspecialchars($order['customer_email']) ?></td>
            <td><?= htmlspecialchars($order['customer_phone']) ?></td>
            <td>₦<?= number_format($order['total'], 2) ?></td>
            <td><span class="badge bg-secondary"><?= $order['status'] ?></span></td>
            <td><?= $order['created_at'] ?></td>
            <td>
              <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>

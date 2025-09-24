<?php require __DIR__ . "/../layouts/header.php"; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Your Cart</h2>

  <?php if (empty($items)): ?>
    <p class="text-center">Your cart is empty.</p>
  <?php else: ?>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td>
              <img src="public/uploads/<?php echo $item['image']; ?>" width="50" class="me-2">
              <?php echo $item['name']; ?>
            </td>
            <td>₦<?php echo number_format($item['price']); ?></td>
            <td><?php echo $item['qty']; ?></td>
            <td>₦<?php echo number_format($item['price'] * $item['qty']); ?></td>
            <td>
              <a href="index.php?controller=cart&action=remove&id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">Remove</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h4 class="text-end">Total: ₦<?php echo number_format($total); ?></h4>
    <div class="text-end">
      <a href="index.php?controller=cart&action=checkout" class="btn btn-success">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . "/../layouts/footer.php"; ?>

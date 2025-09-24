<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/app/controllers/OrderController.php';
require_once __DIR__ . '/app/models/Cart.php';
require_once __DIR__ . '/app/models/Address.php';

$cart = new Cart();
$addressModel = new Address((new Database())->getConnection());
$controller = new OrderController();

// Handle form submission
$controller->placeOrder();

// If user logged in, fetch saved addresses
$userId = $_SESSION['user_id'] ?? null;
$savedAddresses = $userId ? $addressModel->getByUser($userId) : [];
?>

<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if (empty($cart->getItems())): ?>
        <div class="alert alert-warning">Your cart is empty.</div>
        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    <?php else: ?>
        <form action="checkout.php" method="POST" class="row g-4">

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Order Summary</strong>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($cart->getItems() as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <p><?= htmlspecialchars($item['name']); ?> (x<?= $item['qty']; ?>)</p>
                                <p>₦<?= number_format($item['price'] * $item['qty'], 2); ?></p>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong>₦<?= number_format($cart->getTotal(), 2); ?></strong>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Shipping Information</strong>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($savedAddresses)): ?>
                            <div class="mb-3">
                                <label class="form-label">Choose Saved Address</label>
                                <select name="address_id" class="form-select">
                                    <?php foreach ($savedAddresses as $addr): ?>
                                        <option value="<?= $addr['id']; ?>">
                                            <?= htmlspecialchars($addr['full_name'] . ' - ' . $addr['address_line1'] . ', ' . $addr['city']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="hidden" name="address_choice" value="saved">
                            </div>
                            <hr>
                            <p>Or enter a new address below:</p>
                        <?php else: ?>
                            <input type="hidden" name="address_choice" value="new">
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email (optional)</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Line 1</label>
                            <input type="text" name="address_line1" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Line 2 (optional)</label>
                            <input type="text" name="address_line2" class="form-control">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

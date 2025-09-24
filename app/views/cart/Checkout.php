<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5">
    <h2>Checkout</h2>

    <?php if (!empty($this->cart->getItems())): ?>
        <div class="row">
            <!-- Cart summary -->
            <div class="col-md-4">
                <h5>Order Summary</h5>
                <ul class="list-group mb-3">
                    <?php foreach ($this->cart->getItems() as $item): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <?php echo htmlspecialchars($item['name']); ?>  
                                <small class="text-muted">x<?php echo $item['qty']; ?></small>
                            </div>
                            <span>
                                ₦<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong>₦<?php echo number_format($this->cart->getTotal(), 2); ?></strong>
                    </li>
                </ul>
            </div>

            <!-- Address + payment -->
            <div class="col-md-8">
                <form action="index.php?controller=order&action=placeOrder" method="POST">
                    
                    <?php if (isset($_SESSION['user'])): ?>
                        <h5>Choose Shipping Address</h5>
                        <?php if (!empty($addresses)): ?>
                            <?php foreach ($addresses as $address): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="shipping_address_id" 
                                           value="<?php echo $address['id']; ?>" required>
                                    <label class="form-check-label">
                                        <?php echo htmlspecialchars($address['full_name']); ?>,
                                        <?php echo htmlspecialchars($address['address_line1']); ?>,
                                        <?php echo htmlspecialchars($address['city']); ?>,
                                        <?php echo htmlspecialchars($address['country']); ?>
                                        (<?php echo htmlspecialchars($address['phone']); ?>)
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No saved addresses. Please add a new one below.</p>
                        <?php endif; ?>
                        <hr>
                        <h5>Or Add New Address</h5>
                    <?php else: ?>
                        <h5>Enter Shipping Address</h5>
                    <?php endif; ?>

                    <!-- New Address Form -->
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Email (optional)</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Address Line 1</label>
                        <input type="text" name="address_line1" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Address Line 2</label>
                        <input type="text" name="address_line2" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>City</label>
                            <input type="text" name="city" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <input type="text" name="state" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Postal Code</label>
                            <input type="text" name="postal_code" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Country</label>
                            <input type="text" name="country" class="form-control" value="Nigeria">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Notes (optional)</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Place Order</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <p>Your cart is empty. <a href="index.php">Shop now</a></p>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

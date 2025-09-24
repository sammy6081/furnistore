<h1><?= htmlspecialchars($product['name']) ?></h1>
<p class="text-muted">₦<?= number_format($product['price']) ?></p>
<img src="/uploads/<?= htmlspecialchars($product['image'] ?? 'placeholder.png') ?>" class="img-fluid mb-3">
<p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

<a href="/cart/add/<?= $product['id'] ?>" class="btn btn-success">Add to Cart</a>

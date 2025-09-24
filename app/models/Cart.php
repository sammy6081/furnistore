<?php
class Cart
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function add($product, $qty = 1)
    {
        $id = $product['id'];

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'    => $id,
                'name'  => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'] ?? null,
                'sku'   => $product['sku'] ?? '',   // ✅ Add SKU
                'qty'   => $qty
            ];
        }
    }

    public function getItems()
    {
        return $_SESSION['cart'];
    }

    public function remove($id)
    {
        unset($_SESSION['cart'][$id]);
    }

    public function clear()
    {
        $_SESSION['cart'] = [];
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['qty']; //  qty always exists now
        }
        return $total;
    }
}
?>
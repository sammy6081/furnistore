<?php
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Cart.php";

class CartController
{
    private $pdo;
    private $cart;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->cart = new Cart();
    }

    public function index()
    {
        $items = $this->cart->getItems();
        $total = $this->cart->getTotal();
        require __DIR__ . "/../views/cart/index.php";
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
            $productModel = new Product($this->pdo);
            $product = $productModel->getById($_POST['product_id']);

            if ($product) {
                $this->cart->add($product);
            }
        }
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    public function remove()
    {
        if (isset($_GET['id'])) {
            $this->cart->remove($_GET['id']);
        }
        header("Location: index.php?controller=cart&action=index");
        exit;
    }
}
?>
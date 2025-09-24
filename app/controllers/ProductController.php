<?php
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Category.php";

class ProductController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $productModel = new Product($this->pdo);
        $categoryModel = new Category($this->pdo);

        // Fetch categories
        $categories = $categoryModel->getAll();

        // Filters
        $category_id = isset($_GET['category']) ? (int) $_GET['category'] : 0;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        if ($search !== '') {
            $products = $productModel->search($search);
        } elseif ($category_id > 0) {
            $products = $productModel->getByCategory($category_id);
        } else {
            $products = $productModel->getAll();
        }

        // Load the view
        require __DIR__ . "/../views/products/index.php";
    }


    
    public function detail()
        {
            $productModel = new Product($this->pdo);

            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            $product = $productModel->getById($id);

            if (!$product) {
                echo "Product not found.";
                return;
            }

            // Load the detail view
            require __DIR__ . "/../views/products/detail.php";
        }

}
?>
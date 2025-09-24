<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';

switch ($controller) {
    case 'product':
        $ctrl = new ProductController($pdo);
        if ($action === 'index') {
            $ctrl->index();
        }
        break;

    default:
        echo "404 - Controller not found";


    case 'product':
        $ctrl = new ProductController($pdo);
        if ($action === 'index') {
            $ctrl->index();
        } elseif ($action === 'detail') {
            $ctrl->detail();
        }
        break;


    case 'cart':
        $ctrl = new CartController($pdo);
        if ($action === 'index') {
            $ctrl->index();
        } elseif ($action === 'add') {
            $ctrl->add();
        } elseif ($action === 'remove') {
            $ctrl->remove();
        }
        break;


}
?>
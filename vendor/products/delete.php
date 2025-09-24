<?php
require_once '../../config/database.php';
require_once '../../app/models/Product.php';

$product = new Product($pdo);
$product->delete($_GET['id']);
header("Location: list.php?deleted=1");
exit;

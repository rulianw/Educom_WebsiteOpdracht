<?php require_once __DIR__ . "/../models/ProductModel.php";
require_once __DIR__ . "/../models/Crud.php";
require_once __DIR__ . "/../models/Database.php";
$db = new Database();
$crud = new Crud($db->getConnection());

$product = new ProductModel($crud);
$product->getAllProducts();
$product->rateProduct(2459, 5);
$product->rateProduct(2459, 1);
echo $product->averageRating(2459);
?>


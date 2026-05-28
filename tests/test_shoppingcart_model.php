<?php
session_start();

require_once __DIR__ . "/../models/ShoppingCartModel.php";
require_once __DIR__ . "/../models/Crud.php";
require_once __DIR__ . "/../models/Database.php";

$db = new Database();
$crud = new Crud($db->getConnection());

$cartModel = new ShoppingCartModel($crud);

$_SESSION["user_id"] = 1;
$_SESSION["shopping_cart"] = [
    ["item_id" => 1, "amount" => 2],
    ["item_id" => 2, "amount" => 3]
];

echo "<h3>Test Get Cart Items</h3>";

echo "<h4> before: </h4>";
echo "<pre>";
print_r($_SESSION["shopping_cart"]);
echo "</pre>";

$cartModel->getCartItems();

echo "<h4> after: </h4>";
echo "<pre>";
print_r($_SESSION["shopping_cart"]);
echo "</pre>";

echo "<hr>";

echo "<h3>Test Checkout</h3>";

echo "<h4> before: </h4>";
echo "<pre>";
print_r($_SESSION["shopping_cart"]);
echo "</pre>";

$cart_content = $cartModel->checkOut($_SESSION["user_id"]);
$cartItems = $cartModel->getCartItems();

echo "<h4> after: </h4>";
echo "<pre>";
print_r($cartItems);
echo "</pre>";

echo "<hr>";

echo "<h3>Test Add Item</h3>";
$_SESSION["shopping_cart"] = [
    ["item_id" => 1, "amount" => 2],
    ["item_id" => 2, "amount" => 3]
];

echo "<h4> before: </h4>";
echo "<pre>";
print_r($_SESSION["shopping_cart"]);
echo "</pre>";

$cartModel->addItemToShoppingCart(3, 1);

echo "<h4> after: </h4>";
echo "<pre>";
print_r($_SESSION["shopping_cart"]);
echo "</pre>";
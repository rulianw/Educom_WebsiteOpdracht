<?php require_once __DIR__ . "/../views/Webshop.php";
require_once __DIR__ . "/../models/Database.php";
require_once __DIR__ . "/../models/Crud.php";
$database = new Database();
$crud = new Crud($database);
$webshop = new WebShop("Webshop", "Ru Lian Wang", $crud);  
$webshop->show();
?>


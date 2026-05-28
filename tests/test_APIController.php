<?php
require_once __DIR__ . "/../controllers/APIController.php";
    $homepage = file_get_contents('http://google.com/');
    echo $homepage; 
?>
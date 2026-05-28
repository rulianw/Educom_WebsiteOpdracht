<?php
require_once __DIR__ . "/../models/ProductModel.php";
class AjaxController{
    private $productModel;
    private $crud;

    public function __construct($crud)
    {   
        $this->crud = $crud;
        $this->productModel = new ProductModel($this->crud);
    }

    public function handleRequest()
    {
        $task = $_POST['task']??'';

        switch ($task) {
            case 'rating' :
                $this->productModel->handleRating();
                break;
        }

    }
}

?>
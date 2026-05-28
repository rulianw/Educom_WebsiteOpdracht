<?php
require_once __DIR__ ."/../Website.php";
require_once __DIR__ ."/../models/Crud.php";


class Product extends Website
{
    private $title;
    private $author;
    private $item_id;
    private $crud;
    
    public function __construct($title, $author, $item_id, $crud) {
        $this->title = $title;
        $this->author = $author;
        $this->item_id = $item_id; 
        $this->crud = $crud;
    }

    protected function showMainContent() 
    { 
        $this->showHeader("Product");
  
        $sql = "    SELECT item, description
                    FROM items
                    WHERE items.item_id = :item_id";
        $params = (new QueryParams())->add("item_id", $this->item_id, true);

        $result = $this->crud->selectOne($sql, $params);
        $item = $result["item"];
        $description = $result["description"];

        $this->showHeader("$item");
        echo "<img src='/Test/images/" . htmlspecialchars($item) . ".jpg' style='width:500px;height:auto;'>";
        echo "<br><br>";
        echo "<figcaption><b>" . htmlspecialchars($item) . "</b></figcaption>";
        echo "<div class='description'>";
        echo $description;
        echo "</div>";
        
    }
}


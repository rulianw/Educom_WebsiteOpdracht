<?php
    require_once __DIR__ . "/../Website.php";
    require_once __DIR__ . "/../models/ProductModel.php";
class WebShop extends Website {
    private $crud;
    private $loggedIn;
    private $title;
    private $author;

    public function __construct($title, $author, $crud, $loggedIn = false) {
        $this->title = $title;
        $this->author = $author;
        $this->crud = $crud;
        $this->loggedIn = $loggedIn;
    }

    protected function showMainContent()
    {
        $this->showHeader("Webshop");

        $productModel = new ProductModel($this->crud);
        $products = $productModel->getAllProducts();

        echo '</div class = "product-container">';

        foreach ($products as $row) {
            echo '<div class = "product">';
            echo '<img src="/Test/images/' . htmlspecialchars($row['item']) . '.jpg" style="width:200px;">';
            echo "<br><br>";

            echo '<a href="index.php?page=product&item_id=' . $row['item_id'] . '">'
                . '$' . number_format($row['price'], 2)
                . ' - ' . htmlspecialchars($row['item']) .
                '</a>';

            echo '<form method="post" action="index.php">';
            echo '<input type="hidden" name="page" value="addToCart">';
            echo '<input type="hidden" name="item_id" value="' . $row['item_id'] . '">';
            if ($this->loggedIn) {
                echo '<br><input type="submit" value="Buy">';
                echo '<br><br>';
                echo '<span>Rate this product:</span><br>';
                echo '<div class="buttons">';
                echo '    <button type = "button" class = "rate" data-item-id="' . $row['item_id'] . '" data-rating="1">1★</button>';
                echo '    <button type = "button" class = "rate" data-item-id="' . $row['item_id'] . '" data-rating="2">2★</button>';
                echo '    <button type = "button" class = "rate" data-item-id="' . $row['item_id'] . '" data-rating="3">3★</button>';
                echo '    <button type = "button" class = "rate" data-item-id="' . $row['item_id'] . '" data-rating="4">4★</button>';
                echo '    <button type = "button" class = "rate" data-item-id="' . $row['item_id'] . '" data-rating="5">5★</button>';
                echo '</div> ';
                echo '<br>';
                echo '<b>product average rating: </b>' . number_format($productModel->averageRating($row['item_id']) ?? 0, 2) . '★';
                echo '<br><br>';
            }
            echo '</form>';
            echo '</div>';
        }

        echo '</div>';
            echo '<script>';
            echo '  $(document).ready(function() {';
            echo '        $(".rate").click(function() {';
            echo '            let item_id = $(this).data("item-id");';
            echo '            let rating = $(this).data("rating");';
            echo '            let user_id = ' . ($_SESSION['user_id'] ?? 'null') . ';';
            echo '            console.log(item_id, rating, user_id);';

            echo '  $.ajax({';
            echo '       url: "index.php",';
            echo '       method: "POST",';
            echo '       data: {';
            echo '          action: "ajax",';
            echo '          task: "rating",';
            echo '          item_id: item_id,';
            echo '          rating: rating,';
            echo '          user_id: user_id';
            echo '        },';  
            echo '        success: function(response) {';
            echo '              console.log("Rating saved!");';
            echo '        },';
            echo '        error: function() {';
            echo '        console.log("Error saving rating.");';
            echo '        }';
            echo '    });';
            echo '});';
            echo '});';
            echo '</script>';
        echo "<br><br>";
    }
}

?>
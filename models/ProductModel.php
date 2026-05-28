<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Crud.php";
require_once __DIR__ . "/QueryParams.php";
require_once __DIR__ . "/Basemodel.php";

class ProductModel extends BaseModel {
    public function getAllProducts() {
        $sql = "SELECT item, item_id, price FROM items";
        $result = $this->crud->selectMore($sql);
        return $result ?: [];
    }

    public function userExist($user_id, $item_id){
        $sql = "SELECT user_id, item_id
                FROM item_ratings 
                WHERE user_id = :user_id AND item_id = :item_id";
        $params = (new QueryParams())->add("user_id", $user_id, true)->add("item_id", $item_id, true);
        $result = $this->crud->selectOne($sql, $params);
        return $result != null;
    }

    public function rateProduct($item_id, $rating, $user_id) {
        if ($item_id <= 0 || $rating < 1 || $rating > 5) 
        {
            throw new Exception("Invalid item ID or rating");
        }
        // Check if the user has already rated this product
        if ($this->userExist($user_id, $item_id)) {
            $sql = "UPDATE item_ratings SET rating = :rating WHERE user_id = :user_id AND item_id = :item_id";
            $params = (new QueryParams())
                ->add("user_id", $user_id, true)
                ->add("item_id", $item_id, true)
                ->add("rating", $rating, true);
            return $this->crud->doUpdate($sql, $params);
        }
        else
        {
            $sql = "INSERT INTO item_ratings (item_id, rating, user_id)
                    VALUES (:item_id, :item_rating, :user_id)";
            $params = (new QueryParams())
                ->add("item_id", $item_id, true)
                ->add("item_rating", $rating, true)
                ->add("user_id", $user_id, true);
            return $this->crud->doInsert($sql, $params);
        }
    }

    public function averageRating($item_id) {
        if ($item_id <= 0) {
            throw new Exception("Invalid item ID");
        }

        $sql = "SELECT AVG(rating) AS average_rating FROM item_ratings WHERE item_id = :item_id";
        $params = (new QueryParams())->add("item_id", $item_id, true);

        $result = $this->crud->selectOne($sql, $params);
        return $result['average_rating'] ?? null;
    }

    public function handleRating(){
        if (isset($_POST['rating']) && isset($_POST['item_id'])) 
        {
            $item_id = $_POST['item_id'];
            $rating = $_POST['rating'];
            $user_id = $_SESSION['user_id'];
            $this->rateProduct($item_id, $rating, $user_id);
            echo $rating;
            exit;
        }
    }
}
?>
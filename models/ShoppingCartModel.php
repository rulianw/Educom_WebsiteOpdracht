<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Crud.php";
require_once __DIR__ . "/QueryParams.php";
require_once __DIR__ . "/Basemodel.php"; 
class ShoppingCartModel extends BaseModel{
public function checkOut($user_id): bool{
    if ($user_id <= 0) {
        throw new Exception("Invalid user ID");
    }

    $datetime = (new DateTime())->format('Y-m-d H:i:s');
    $conn = $this->crud->getConnection(); 
    $conn->beginTransaction();

    try {
        //Insert order
        $sql = "INSERT INTO user_order(user_id, datetime)
                VALUES (:user_id, :datetime)";
        $params = (new QueryParams())
            ->add("user_id", $user_id, true)
            ->add("datetime", $datetime, false);

        $user_order_id = $this->crud->doInsert($sql, $params);

        //Insert items
        foreach ($_SESSION["shopping_cart"] as $cart_item) {

            $item_id = (int)($cart_item["item_id"] ?? 0);
            $amount  = (int)($cart_item["amount"] ?? 0);

            if ($item_id <= 0 || $amount <= 0) continue;

            $sql_item = "INSERT INTO ordered_items (user_order_id, item_id, amount)
                         VALUES (:user_order_id, :item_id, :amount)
                         ON DUPLICATE KEY UPDATE amount = amount + :amount_update";

            $params_item = (new QueryParams())
                ->add("user_order_id", $user_order_id, true)
                ->add("item_id", $item_id, true)
                ->add("amount", $amount, true)
                ->add("amount_update", $amount, true);

            $this->crud->doInsert($sql_item, $params_item);
        }

        
        $conn->commit();

        unset($_SESSION["shopping_cart"]);

        return true;

    } catch (Exception $e) {
        $conn->rollBack();
        throw $e; 
    }
}

    public function getCartItems() {
        if (empty($_SESSION["shopping_cart"])) {
            return [];
        }

        $items = [];

        foreach ($_SESSION["shopping_cart"] as $cart_item){
            if (!isset($cart_item['item_id'])) continue;

            $item_id = (int)$cart_item["item_id"];
            $amount = (int)$cart_item["amount"];

            $sql = "SELECT price, item FROM items WHERE item_id = :item_id";
            $params = (new QueryParams())->add("item_id", $item_id, true);
            $row = $this->crud->selectOne($sql, $params);

            if ($row) {
                $items[] = [
                    "name" => $row["item"],
                    "price" => (float)$row["price"],
                    "amount" => $amount
                ];
            }
        }

        return $items;
    }
    public function addItemToShoppingCart($item_id, $amount){
        if(!isset($_SESSION["shopping_cart"]) || !is_array($_SESSION["shopping_cart"])){
            $_SESSION["shopping_cart"] = [];
        }

        $amount = intval($amount);
        if ($amount <= 0) return; // skip invalid amounts

        // Check if item already exists
        foreach ($_SESSION["shopping_cart"] as $index => $cart_item){
            if (isset($cart_item["item_id"]) && $cart_item["item_id"] == $item_id){
                $_SESSION["shopping_cart"][$index]["amount"] += $amount;
                return;
            }
        }

        // Add new item
        $_SESSION["shopping_cart"][] = [
            "item_id" => $item_id,
            "amount" => $amount
        ];
    }
}
?>
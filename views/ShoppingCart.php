<?php
    require_once __DIR__ . "/../Website.php";
    require_once __DIR__ . "/../models/ShoppingCartModel.php";
    class ShoppingCart extends Website
    {
        private $conn;
        private $title;
        private $author;

        public function __construct($title, $author, $conn) {
            $this->title = $title;
            $this->author = $author;
            $this->conn = $conn;
        }
        protected function showMainContent()
        {
            $this->showHeader("Shopping Cart"); 
            $cartModel = new ShoppingCartModel($this->conn);
            $items = $cartModel->getCartItems();

            if (empty($items)) {
                echo "Shopping cart is empty.";
                return;
            }

            echo "<table border='1'>";
            echo "<tr><th>Item</th><th>Amount</th><th>Subtotal</th></tr>";

            $total = 0;

            foreach ($items as $item) {
                $subtotal = $item["price"] * $item["amount"];
                $total += $subtotal;

                echo "<tr>";
                echo "<td>" . htmlspecialchars($item["name"]) . "</td>";
                echo "<td>" . $item["amount"] . "</td>";
                echo "<td>$" . number_format($subtotal, 2) . "</td>";
                echo "</tr>";
            }

            echo "</table>";

            echo "<form action=\"" . htmlspecialchars($_SERVER["PHP_SELF"]) . "\" method=\"post\">";
                echo "<br><br>";
                    echo "<input type=\"hidden\" name=\"page\" value=\"shoppingCart\">";
                    echo "<input type=\"submit\" name=\"checkout\" value=\"Checkout\">";
                echo "<br><br>";
            echo "</form>";

                
        }
    }
?>
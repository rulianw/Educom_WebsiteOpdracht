 <?php 
require_once "HtmlDoc.php";
class Website extends HtmlDoc
{
//======================================================
// PROTECTED
//======================================================

    protected function showText($text){
        echo "<p style = \"color:black;\" height = 12px;>" . $text . " </p>"; 
    }

    protected function showHeadContent(){
        echo "<link rel='stylesheet' href='/Test/html_opmaak.css'>";
        echo "<div class = \"text_align_header\">";
            echo "<h1> " . 'Ru\'s Website' . " </h1>";
        echo "</div>";
    }

    protected function showHeader($header){
        echo '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>';
        echo "<link rel=\"stylesheet\" href=\"html_opmaak.css\">";
        echo "<div class = \"text_align_header\">";
            echo "<h2> " . $header . " </h2>";
        echo "</div>";

    }

    protected function showBodyContent()
    {
        $this->showMenu();
        $this->showMainContent();
        $this->showFooter();
    }

    protected function showMainContent(){
    }

    protected function showFooter(){
        echo "<footer class = 'footer'>";
        echo "<p> ©2026 Ru Lian Wang </p>";
        echo "</footer>";
    }
//======================================================
// PRIVATE
//======================================================
    
    private function showMenu() {
        $menu_items = [
            ["label" => "Home", "page" => "home"],
            ["label" => "About", "page" => "about"],
            ["label" => "Contact", "page" => "contact"],
        ];

        if (isset($_SESSION["user_email"])) {
            $menu_items[] = ["label" => "Webshop", "page" => "webshopLoggedIn"];
            $menu_items[] = ["label" => "Shopping Cart", "page" => "shoppingCart"];
            $menu_items[] = ["label" => "Logout (" . $_SESSION["user_name"] . ")", "page" => "logout"];
        } else {
            $menu_items[] = ["label" => "Login", "page" => "login"];
            $menu_items[] = ["label" => "Register", "page" => "register"];
            $menu_items[] = ["label" => "Webshop", "page" => "webshop"];
        }

        echo "<div class='menu'>";

        foreach ($menu_items as $item) {
            echo "<a class='menu-item' href='index.php?page={$item["page"]}'>";
            echo htmlspecialchars($item["label"], ENT_QUOTES, 'UTF-8');
            echo "</a>";
        }

        echo "</div>";
    }

}



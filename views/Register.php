<?php
    require_once __DIR__ . "/../Website.php";
    class Register extends Website
    {
        protected function showMainContent()
        {
            $this->showHeader("Register");
            echo "<form action=\"" . htmlspecialchars($_SERVER["PHP_SELF"]) . "\" method=\"post\">";
                echo "<input type=\"hidden\" name=\"page\" value=\"register\">";
                echo "<label for=\"email\"><b>Email address</b></label>&nbsp;";
                echo "<input type=\"text\" placeholder=\"Enter Email address\" name=\"email\" required>";
                echo "<br><br>";
                echo "<input type=\"hidden\" name=\"page\" value=\"register\">";
                echo "<label for=\"name\"><b>Name</b></label>&nbsp;";
                echo "<input type=\"text\" placeholder=\"Enter name\" name=\"name\" required>";
                echo "<br><br>";
                echo "<label for=\"psw\"><b>Password</b></label>&nbsp;";
                echo "<input type=\"password\" placeholder=\"Enter Password\" name=\"psw\" required>";
                echo "<br><br>";
                echo "<label for = \"psw2\"><b>Re-enter Password</b></label>&nbsp;";
                echo "<input type=\"password\" placeholder=\"Re-enter Password\" name=\"psw2\" required>";
                echo "<br><br>";
                echo "<input type=\"submit\" value=\"Register\">";
            echo "</form>";
        }
    }
?>
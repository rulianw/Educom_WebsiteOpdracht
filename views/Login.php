<?php
    require_once __DIR__ . "/../Website.php";
    class Login extends Website
    {
        protected function showMainContent()
        {
            $this->showHeader("Login");
            echo "<form action=\"" . htmlspecialchars($_SERVER["PHP_SELF"]) . "\" method=\"post\">";
                echo "<input type=\"hidden\" name=\"page\" value=\"login\">";
                echo "<label for=\"email\"><b>Email address</b></label>&nbsp;";
                echo "<input type=\"text\" placeholder=\"Enter Email address\" name=\"email\" required>";
                echo "<br><br>";
                echo "<label for=\"psw\"><b>Password</b></label>&nbsp;";
                echo "<input type=\"password\" placeholder=\"Enter Password\" name=\"psw\" required>";
                echo "<br><br>";
                echo "<input type=\"submit\" value=\"Login\">";
                echo "<input type=\"button\" value=\"Forgot Password\" onclick=\"window.location.href='index.php?page=forgot_password'\">";
            echo "</form>";   
        }
    }
?>
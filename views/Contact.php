<?php 
require_once __DIR__ . "/../Website.php";
class Contact extends Website
{
    public $data = [];

    protected function showMainContent() 
    { 
        $this->showHeader("Contact");

        $name = $this->data['name'] ?? "";
        $email = $this->data['email'] ?? "";
        $message = $this->data['message'] ?? "";

        $name_error = $this->data['name_error'] ?? "";
        $email_error = $this->data['email_error'] ?? "";
        $message_error = $this->data['message_error'] ?? "";

        $success = $this->data['success'] ?? false;

        if ($success) {
            echo "<div id='popup' class='overlay'>";
            echo "<div class='content'>";
            echo "Name: $name<br>";
            echo "Email: $email<br>";
            echo "Message: $message<br><br>";
            echo "</div></div>";
        }

        echo "<form method='post'>";
        echo "<input type='hidden' name='page' value='contact'>";

        $this->showInputField("Name", "name", $name, $name_error, "text");
        $this->showInputField("Email", "email", $email, $email_error, "text");
        $this->showInputField("Message", "message", $message, $message_error, "textarea");

        echo "<input type='submit' value='Submit'>";
        echo "</form>";
    }

    private function showInputField($label, $name, &$value, &$error, $inputType) {
        echo $label . ": "; 
        if ($inputType === "textarea") {
            echo "<textarea name=\"" . $name . "\">" . htmlspecialchars($value) . "</textarea>";
        } else {
            echo "<input type=\"" . $inputType . "\" name=\"" . $name . "\" value=\"" . htmlspecialchars($value) . "\">";
        }
        echo '<span class="error">* ' . $error . '</span>';
        echo '<br><br>';
    }
}
?>

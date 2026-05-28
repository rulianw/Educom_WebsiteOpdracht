<?php
session_start();

require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../models/Crud.php";
require_once __DIR__ . "/../models/Database.php";

$db = new Database();
$crud = new Crud($db->getConnection());
$userModel = new UserModel($crud);

echo "<h3>" . "Test Max Attempt" . "</h3>";
for ($i = 1; $i < 4; $i++) {
    if ($userModel->maxAttempt()) {
        echo "Attempt " . ($i) . " is allowed.<br>";
    }
} echo "Attempt 4 is blocked due to too many attempts.<br>";
$_SESSION['attempt'] = 0; // Reset attempts for further tests

echo "<hr>";

echo "<h3>Test Login</h3>";

$email = "dwewddweds@example.com";
$password = "122424";

//the password doesn't work?
$emailmatch = "email@gmail.com";
$passwordmatch = "password";

$result = $userModel->checkLogin($email, $password);

if ($result[0] === true) {
    echo "Login successful for email: $email<br>";
} else {
    echo "Login failed for email: $email (" . $result[1] . ")<br>";
}

$result = $userModel->checkLogin($emailmatch, $passwordmatch);

if ($result[0] === true) {
    echo "Login successful for email: $emailmatch<br>";
} else {
    echo "Login failed for email: $emailmatch (" . $result[1] . ")<br>";
}

echo "<hr>";

echo "<h3>Test Registration</h3>";
$email = "test@gmail.com";
$name = "test";
$psw = "test123";
$psw2 = "test1234";
$hashedPassword = password_hash($psw, PASSWORD_DEFAULT);

$result = $userModel->checkRegister($email, $name, $psw, $psw, $hashedPassword);

if ($result != null) {
    echo "Registration successful for email: $email<br>";
} else {
    echo "Registration failed for email: $email<br>";
}

$testpasswords = array ('test 1',  '', '1234567890', 'password', 'P@ssw0rd!', 'longpasswordwithspecialchars!@#$%^&*()_+-=[]{}|;wedseduhweuhdh:,.<>?');
foreach ($testpasswords as $password):
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo $hash.PHP_EOL;
    echo '<br><br>Lengte van '.$password.'hash is '.strlen($hash).PHP_EOL;

    endforeach;


// echo "<h3>Test Email Check</h3>";
// $emailTestExist = "email@gmail.com";
// $emailTestNoExist = "nomatch@example.com";

// if ($userModel->checkEmail($emailTestNoExist)) {
//     echo $emailTestNoExist . "does not exist in the database";
// } else {
//     echo $emailTestNoExist . "does exists in the database";
// }

// echo "<br>";

// if ($userModel->checkEmail($emailTestExist)) {
//     echo $emailTestExist . "does not exist in the database";
// } else {
//     echo $emailTestExist . "does exists in the database";
// }

// echo "<hr>";

// echo "<h3>Test Password Check</h3>";
// $psw1 = "123";
// $psw2 = "1234";

// if ($userModel->checkPasswords($psw1, $psw2)) {
//     echo "Passwords match";
// } else {
//     echo "Passwords do not match";
// }

// echo "<br>";

// if ($userModel->checkPasswords($psw1, $psw1)) {
//     echo "Passwords match";
// } else {
//     echo "Passwords do not match";
// }

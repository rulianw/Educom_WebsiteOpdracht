<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/Crud.php";
require_once __DIR__ . "/QueryParams.php";
require_once __DIR__ . "/Basemodel.php";
class UserModel extends BaseModel {
    //READ
    public function getUserById($id) {
        $sql = "SELECT user_id, email, name FROM users WHERE user_id= :id";
        $params = (new QueryParams())->add("id", $id, true);

        return $this->crud->selectOne($sql, $params);
    }

    //CREATE
    public function createUser($email, $name, $password, $password2): int|false {
        if (!$this->checkPasswords($password, $password2)) {
            return false;
        }

        if ($this->checkEmail($email)) {
            return false;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (email, name, password)
                VALUES (:email, :name, :password)";

        $params = (new QueryParams())
            ->add("email", $email, false)
            ->add("name", $name, false)
            ->add("password", $hashed, false);

        return $this->crud->doInsert($sql, $params);
    }

    //UPDATE
    public function updateUser($id, $email, $name) {
        $sql = "UPDATE users SET email= :email, name= :name WHERE user_id= :id";
        $params = (new QueryParams())
            ->add("id", $id, true)
            ->add("email", $email, false)
            ->add("name", $name, false);
        return $this->crud->doUpdate($sql, $params);
    }

    //DELETE
    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE user_id= :id";
        $params = (new QueryParams())->add("id", $id, true);
        return $this->crud->doDelete($sql, $params);
    }

    public function maxAttempt(): bool
    {
        $attempt = $_SESSION['attempt'] ?? 0;
        $attempt++;

        $_SESSION['attempt'] = $attempt;

        return ($attempt >= 3);
    }

        public function checkRegister($email, $name, $psw, $psw2) {
        if (!$this->checkPasswords($psw, $psw2)) {
            return null;
        }

        if (!$this->checkEmail($email)) {
            return null;
        }

        $hashed = password_hash($psw, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (email, name, password)
                VALUES (:email, :name, :password)";

        $params = (new QueryParams())
            ->add("email", $email, false)
            ->add("name", $name, false)
            ->add("password", $hashed, false);

        return $this->crud->doInsert($sql, $params);
    }
    

    public function checkLogin($email, $password)
        {
            $sql = "SELECT user_id, email, name, password 
                    FROM users 
                    WHERE email = :email";

            $params = (new QueryParams())
                ->add("email", $email, false);

            $user = $this->crud->selectOne($sql, $params);

            if (!$user) {
                return [false, "Invalid email"];
            }

            if (password_verify($password, $user["password"])) {
                return [true, $user["name"], $user["user_id"]];
            }

            return [false, "Invalid password"];
    }
    private function checkEmail($email): bool {
        $sql = "SELECT user_id FROM users WHERE email = :email";
        $params = (new QueryParams())->add("email", $email, false);

        return $this->crud->selectOne($sql, $params) !== false;
    }
    private function checkPasswords($psw, $psw2){
        if ($psw !== $psw2) {
            echo "<p style=\"color:red;\">Passwords do not match.</p>";
            return false;
        } 
        return true;
    }
}
?>
<?php
class Database {
    private PDO $conn;

    public function __construct() {
        $this->conn = $this->createConnection();
    }

    private function createConnection(): PDO {
        $host = "localhost";
        $dbname = "users";
        $username = "rulian";
        $password = "Reawake*Deduct*Mumbling1";
        
        try {
            return new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): PDO {
        return $this->conn;
    }
}

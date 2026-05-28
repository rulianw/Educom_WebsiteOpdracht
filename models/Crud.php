<?php
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/QueryParams.php";

class Crud {
    private $conn;
    private $stmt;
    const PARAM_VALUE = 0;
    const PARAM_TYPE = 1;

    public function __construct($conn) {
        $this->conn = $conn;
    }

//READ
    public function getConnection() {
        
        return $this->conn;
    }
    public function selectOne($sql, $params = null) : array|false
    {
        if ($this->_execute($sql, $params)){
            return $this->stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function selectMore($sql, $params = null) : array|false
    {
        if ($this->_execute($sql, $params)){
            return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }

//CREATE
    public function doInsert($sql, $params) : int|false
    {
        if ($this->_execute($sql, $params)) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
//UPDATE
    public function doUpdate($sql, $params) : int|false
    {
        if ($this->_execute($sql, $params)) {
            return $this->stmt->rowCount();
        }
        return false;
    }

//DELETE
    public function doDelete($sql, $params) : int|false
    {
        if ($this->_execute($sql, $params)) {
            return $this->stmt->rowCount();
        }
        return false;
    }   

private function _execute(string $sql, ?\QueryParams $params=null) : bool
{
    try
    {
        $this->stmt = $this->conn->prepare($sql);

        if ($params) {
            foreach ($params->getParams() as $name => $info)
            {
                $this->stmt->bindValue(
                    ":" . $name,
                    $info[self::PARAM_VALUE],
                    $info[self::PARAM_TYPE] ? PDO::PARAM_INT : PDO::PARAM_STR
                );
            }
        }

        return $this->stmt->execute();
    }    
    catch(PDOException $e)
    {
        echo "SQL Error: " . $e->getMessage();
        return false;
    }
}
}
//check php site voor de stmt conn

?>

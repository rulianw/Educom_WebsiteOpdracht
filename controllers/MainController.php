<?php
require_once __DIR__ . "/../models/Database.php";
require_once __DIR__ . "/../models/Crud.php";
require_once __DIR__ . "/../controllers/AjaxController.php";
require_once __DIR__ . "/../controllers/PageController.php";
require_once __DIR__ . "/../controllers/APIController.php";
class MainController{
    protected $_isajax;
    protected $_isapicontroller;
    protected $crud;

    public function __construct()
    {
        $database = new Database();
        $this->crud = new Crud($database->getConnection());    
        $this->_isajax = $this->_getServerVar("HTTP_X_REQUESTED_WITH") == "XMLHttpRequest"; 
        $this->_isapicontroller = str_contains(
                $this->_getServerVar("HTTP_ACCEPT", ""), 
                "application/json");
    }

    public function handleRequest()
    {
            if ($this->_isajax)
            {
                    $controller = new AjaxController($this->crud);
                    $controller->handleRequest();
            }
            else if ($this->_isapicontroller)
            {
                    $controller = new APIController($this->crud);
                    $controller->handleRequest();
            }
            else
            {
                    $controller = new PageController($this->crud);
                    $controller->handleRequest();
            }    
    } 

    protected function _getVar($name, $default="NOP")
    {
            return isset($_GET[$name])? $_GET[$name] : $default;
    }
//=============================================================================
    protected function _getServerVar($name, $default="<strong>NOT SET</strong>")
    {
            return isset($_SERVER[$name])? $_SERVER[$name] : $default;
    } 
}
?>
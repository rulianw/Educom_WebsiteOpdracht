<?php
require_once __DIR__ . "/../views/Home.php";
require_once __DIR__ . "/../views/About.php";
require_once __DIR__ . "/../views/Contact.php";
require_once __DIR__ . "/../views/Login.php";
require_once __DIR__ . "/../views/Register.php";
require_once __DIR__ . "/../views/WebShop.php";
require_once __DIR__ . "/../views/ShoppingCart.php";
require_once __DIR__ . "/../views/Product.php";
require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../models/ShoppingCartModel.php";

class PageController{
    private $request;
    private $response;
    private $userModel;
    private $shoppingCartModel;
    private $crud;

    public function __construct($crud)
    {        
        $this->crud = $crud;
        $this->userModel = new UserModel($this->crud);
        $this->shoppingCartModel = new ShoppingCartModel($this->crud);
    }

    public function handleRequest()
    {
        $this->getRequest();
        $this->validateRequest();
        $this->showResponse();
    } 

    public function test (){
        var_dump(class_exists('UserModel'));
        die();
    }

    private function getRequest()
    {
        $posted = ($_SERVER['REQUEST_METHOD']==='POST');
        $this->request = 
            [
                'posted' => $posted,
                'page'     => $this->getRequestVar('page', $posted, 'home')    
            ];
    } 

    private function validateRequest()
    {
        if ($this->request['posted'])
        {
            switch ($this->request['page'])
            {
                case 'contact':
                    $email = $_POST["email"] ?? "";
                    $name  = $_POST["name"] ?? "";
                    $psw   = $_POST["psw"] ?? "";
                    $psw2  = $_POST["psw2"] ?? "";

                    if (empty($email) || empty($name) || empty($psw) || empty($psw2)) {
                        $this->response['message'] = "Please fill all fields";
                    }
                    break;
                    
                case 'login':
                    $conn = $this->crud->getConnection();
                    $email = $_POST["email"] ?? "";
                    $psw = $_POST["psw"] ?? "";
                    $check = $this->userModel->checkLogin($email, $psw);
                    if ($check[0]) 
                    {
                        $_SESSION["user_email"] = $email;
                        $_SESSION["user_name"] = $check[1];
                        $_SESSION['user_id'] = $check[2];

                        $this->response['message'] = 'login successful';
                        $this->response['page'] = 'home';
                    }
                    else
                    {
                        $this->response['message'] = "invalid email or password";
                    }
                    break;

                case 'register':
                    $email = $_POST["email"] ?? "";
                    $name  = $_POST["name"] ?? "";
                    $psw   = $_POST["psw"] ?? "";
                    $psw2  = $_POST["psw2"] ?? "";

                    if (empty($email) || empty($name) || empty($psw) || empty($psw2)) {
                        $this->response['message'] = "Fill all fields";
                        break;
                    }

                    $userId = $this->userModel->createUser($email, $name, $psw, $psw2);

                    if ($userId) {
                        $_SESSION["user_id"] = $userId;
                        $this->response['page'] = 'home';
                    } else {
                        $this->response['message'] = "Registration failed";
                    }
                    break;
                
                case 'addToCart':
                    $item_id = $_POST['item_id'] ?? null;
                    if($item_id>0){
                        $this->shoppingCartModel->addItemToShoppingCart($item_id, 1);
                    }
                    $this->response['page'] = 'webshopLoggedIn';
                    break;
            
                case 'shoppingCart':
                    if ($_SERVER["REQUEST_METHOD"] === "POST") 
                    {
                        if (isset($_POST['checkout']) && isset($_SESSION['user_id'])) 
                        {
                            $user_id = $_SESSION['user_id'];
                            $this->shoppingCartModel->checkOut($user_id);
                        }
                    }
                    break;
            }
        }
        else
        {
            switch ($this->request['page'])
            {
                case 'logout':
                    session_destroy();
                    $this->response['page'] = 'home';
                    break;
            }
        }
    } 
        
private function showResponse(){ 
     $page = $this->response['page'] ?? $this->request['page'] ?? 'home';
        switch ($page)  {
            case 'home':
                $view = new Home("Home", "Ru");
                break;

            case 'about':
                $view = new About("About", "Ru");
                break;

            case 'contact':
                $view = new Contact("Contact", "Ru");
                $view->data = $this->response['data'] ?? [];
                break;

            case 'login':
                $view = new Login("Login", "Ru");
                break;

            case 'register':
                $view = new Register("Register", "Ru");
                break;

            case 'webshop':
                $view = new WebShop("Webshop", "Ru", $this->crud, false);
                break;

            case 'webshopLoggedIn':
                $view = new WebShop("Webshop", "Ru", $this->crud, true);
                break;

            case 'shoppingCart':
                $view = new ShoppingCart("Cart", "Ru", $this->crud);
                break;
            
            case 'product':
                $view = new Product("Webshop", "Ru", $_GET['item_id'], $this->crud);
                break;

            default:
                $view = new Home("Home", "Ru");
                break;
        }
        $view->show();
    }
    
    private function getRequestVar(string $key, bool $frompost, $default="", bool $asnumber=FALSE){
        $filter = $asnumber ? FILTER_SANITIZE_NUMBER_FLOAT : FILTER_SANITIZE_STRING;
        $result = filter_input(($frompost ? INPUT_POST : INPUT_GET), $key, $filter);
        return ($result===FALSE) ? $default : $result;
    }   

    /*is de pagewaarde meegegeven bij de request, $GET["page] hoeft niet altijd voor te komen. 
    Twee controlers: 
    wil ik de waarde terugkrijgen als een nummer of string
    Moet de waarde komen uit de POST of GET
    als een van de sleutels niet bestaat return default, zoals page "home"*/
}

?>
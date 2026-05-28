<?php
class APIController
{

    private $crud;
        
    public function __construct($crud)
    {
        $this->crud = $crud;
    }

    public function handleRequest()
    {
        $table = $_GET['file'] ?? null;
        $item_id = $_GET['item_id'] ?? null;
        $type = $_GET['type'] ?? 'json';

        if (empty($table)) {
            http_response_code(400);
            echo json_encode(["error" => "File parameter is required"]);
            return;
        }
        
        //data ophalen
        try 
        {
            if ($item_id) 
            {
                $sql = "SELECT * FROM $table WHERE item_id = :item_id";
                $params = new QueryParams();
                $params->add("item_id", $item_id, true);
                $result = $this->crud->selectOne($sql, $params);
            } 
            else 
            {
                $sql = "SELECT * FROM $table";
                $params = null;
                $result = $this->crud->selectMore($sql, $params);
            }
        } catch (Exception $e) 
        {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
            return;
        }
        //output
        header('Content-Type: application/json');
        if ($type === 'json') 
        {
            echo json_encode($result);
            return;
        } 

        else if ($type === 'xml') 
        {
            header('Content-Type: application/xml');
            $xml = new SimpleXMLElement('<items/>');

            //meerdere items 
            if (isset($result[0])) 
            {
                foreach ($result as $item) 
                {
                    echo '<item>';
                    $itemNode = $xml->addChild('item');
                    foreach ($item as $key => $value) 
                    {
                        $itemNode->addChild($key, htmlspecialchars($value));
                    }
                    echo '</item>';
                }
            } 
            //enkele item
            else 
            {
                foreach ($result as $key => $value) 
                {
                    $xml->addChild($key, htmlspecialchars($value));
                }
            }
            echo $xml->asXML();
            return;
        } 

        else if ($type === 'html')
        {
            header('Content-Type: text/html');

            echo "<div class='items'>";
            if (isset($result[0])) 
            {
                foreach ($result as $item) 
                {
                    echo '<div class="item">';
                    foreach ($item as $key => $value) 
                    {
                        echo '<p><strong>' . htmlspecialchars($key) . ':</strong> ' . htmlspecialchars($value) . '</p>';
                    }
                    echo '</div>';
                }
            } else 
            {
                echo '<div class="item">';
                foreach ($result as $key => $value) 
                {
                    echo '<p><strong>' . htmlspecialchars($key) . ':</strong> ' . htmlspecialchars($value) . '</p>';
                }
                echo '</div>';
            }

            echo "</div>";
            return;
        }
        else 
        {
            http_response_code(400);
            echo json_encode(["error" => "Invalid type parameter"]);
            return;
        }
    }   




    
    
     //$myText = file_get_contents($file);
     //echo $myText;

}
?>
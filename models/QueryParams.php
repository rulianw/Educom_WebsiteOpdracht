<?php
class QueryParams
{
    private array $params;
    
    public function __construct()
    {
        $this->params = [];
    }        
    
    public function add(string $param_name, mixed $param_value, bool $bind_as_int) : QueryParams
    {
        $this->params[$param_name] = [$param_value, $bind_as_int];
        return $this;
    }        
    
    public function getParams() : array
    {
        return $this->params;
    }    
}
?>
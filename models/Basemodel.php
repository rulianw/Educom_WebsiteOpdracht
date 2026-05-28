<?php
class BaseModel
{
    protected $crud;
    
    public function __construct($crud) {
        $this->crud = $crud;
    }
}
?>
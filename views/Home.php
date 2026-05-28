<?php 
require_once __DIR__ . "/../Website.php";
class Home extends Website
{
    protected function showMainContent()
    {
        $this->showHeader("Home");
        $this->showText("Welcome on my website!");   
    }
}

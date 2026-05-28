<?php 
require_once __DIR__ . "/../Website.php";
class About extends Website
{
    protected function showMainContent() 
    { 
        $this->showHeader("About");
        $this->showText
        (
            "I am currently finishing my Master in New Media Design, while working on this traineeship at Educom. <br>
            I am looking forward to learning more skills here! <br><br>
            Have a good day!"
        ); 
    }
}

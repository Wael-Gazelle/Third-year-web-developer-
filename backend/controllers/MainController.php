<?php
require_once "TwigBaseController.php";

class MainController extends TwigBaseController {
    public $template = "main.twig";
    public $title = "Home";
    
    
    // add the getContext() method
    public function getContext(): array
    {
        $context = parent::getContext();
        
        // prepare the SELECT * FROM space_objects query
        // it is generally not recommended to use an asterisk, but it will work for the first time
        $query = $this->pdo->query("SELECT * FROM drone_objects");
        
        // Fetch data using fetchAll() and save the result in the context
        $context["drone_objects"] = $query->fetchAll();

        return $context;
    }
}
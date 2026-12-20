<?php
require_once "BaseDroneTwigController.php";

class Controller404 extends BaseDroneTwigController {
    public $template = "404.twig";
    public $title = "Page not found";

    public function get(array $context) {
        http_response_code(404);
        parent::get($context);
    }
}
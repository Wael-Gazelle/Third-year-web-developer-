<?php
require_once "TwigBaseController.php";

class PublicController extends TwigBaseController {
    public $title = "Public";
    public $template = "__object.twig";

    public function getContext(): array {
        $context = parent::getContext(); 
        $context['image_url'] = "/public/image";
        $context['info_url'] = "/public/info";
        return $context;
    }
}
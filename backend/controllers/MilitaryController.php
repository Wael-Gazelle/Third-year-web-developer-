<?php
require_once "TwigBaseController.php";

class MilitaryController extends TwigBaseController {
    public $title = "Military";
    public $template = "__object.twig";

    public function getContext(): array {
        $context = parent::getContext(); 
        $context['image_url'] = "/military/image";
        $context['info_url'] = "/military/info";
        return $context;
    }
}
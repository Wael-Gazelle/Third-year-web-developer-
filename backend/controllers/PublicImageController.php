<?php
require_once "PublicController.php";

class PublicImageController extends PublicController {
    public $template = "base_image.twig";

    public function getContext(): array {
        $context = parent::getContext();
        $context['is_image'] = true;
        $context['image'] = "/images/dji_mavic_4_pro.jpg";
        return $context;
    }
}
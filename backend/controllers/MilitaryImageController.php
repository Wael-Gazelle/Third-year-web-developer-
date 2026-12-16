<?php
require_once "MilitaryController.php";

class MilitaryImageController extends MilitaryController {
    public $template = "base_image.twig";

    public function getContext(): array {
        $context = parent::getContext();
        $context['is_image'] = true;
        $context['image'] = "/images/MQ-9_Reaper.jpg";
        return $context;
    }
}
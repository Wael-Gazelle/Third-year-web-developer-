<?php
require_once "PublicController.php";

class PublicInfoController extends PublicController {
    public $template = "public_info.twig";

    public function getContext(): array {
        $context = parent::getContext();
        $context['is_info'] = true;
        return $context;
    }
}
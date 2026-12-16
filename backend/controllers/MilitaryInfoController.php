<?php
require_once "MilitaryController.php";

class MilitaryInfoController extends MilitaryController {
    public $template = "military_info.twig";

    public function getContext(): array {
        $context = parent::getContext();
        $context['is_info'] = true;
        return $context;
    }
}
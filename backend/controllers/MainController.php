<?php
require_once "BaseDroneTwigController.php";

class MainController extends BaseDroneTwigController {
    public $template = "main.twig";
    public $title = "Home";

    public function getContext(): array
    {
        $context = parent::getContext();

        if (isset($_GET['type'])) {
            $query = $this->pdo->prepare("SELECT * FROM drone_objects WHERE type_id = :type");
            $query->bindValue("type", $_GET['type'], PDO::PARAM_INT);
            $query->execute();
        } else {
            $query = $this->pdo->query("SELECT * FROM drone_objects");
        }

        $context['drone_objects'] = $query->fetchAll();

        return $context;
    }
}
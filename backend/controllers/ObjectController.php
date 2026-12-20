<?php
require_once "BaseDroneTwigController.php";

class ObjectController extends BaseDroneTwigController {
    public $template = "__object.twig";

    public function get(array $context) {
        if (isset($_GET['show'])) {
            if ($_GET['show'] == 'image') {
                $this->template = "base_image.twig";
            } elseif ($_GET['show'] == 'info') {
                $this->template = "base_info.twig";
            }
        }

        parent::get($context);
    }

    public function getContext(): array
    {
        $context = parent::getContext();

        $query = $this->pdo->prepare("SELECT id, title, image, description, info FROM drone_objects WHERE id = :my_id");
        $query->bindValue("my_id", $this->params["id"]);
        $query->execute();
        $data = $query->fetch();

        $context["title"] = $data["title"];
        $context["description"] = $data["description"];
        $context["image_url"] = "/drone-object/" . $data["id"] . "?show=image";
        $context["info_url"] = "/drone-object/" . $data["id"] . "?show=info";

        if (isset($_GET['show'])) {
            if ($_GET['show'] == 'image') {
                $context["is_image"] = true;
                $context["image"] = $data["image"];
            } elseif ($_GET['show'] == 'info') {
                $context["is_info"] = true;
                $context["info"] = $data["info"];
            }
        }

        return $context;
    }
}
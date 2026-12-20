<?php
require_once "BaseDroneTwigController.php";

class DroneObjectUpdateController extends BaseDroneTwigController {
    public $template = "drone_object_create.twig";
    public $title = "Edit Drone";

    public function get(array $context)
    {
        $id = $this->params["id"];

        $sql = <<<EOL
SELECT * FROM drone_objects WHERE id = :id
EOL;
        $query = $this->pdo->prepare($sql);
        $query->bindValue("id", $id);
        $query->execute();

        $data = $query->fetch();
        $context["object"] = $data;

        parent::get($context);
    }

    public function post(array $context)
    {
        $id = $this->params["id"];
        $title = $_POST["title"];
        $description = $_POST["description"];
        $type = $_POST["type"];
        $info = $_POST["info"];

        if (!empty($_FILES["image"]["name"])) {
            $tmp_name = $_FILES["image"]["tmp_name"];
            $name = $_FILES["image"]["name"];
            move_uploaded_file($tmp_name, "../public/media/$name");
            $image_url = "/media/$name";

            $sql = <<<EOL
UPDATE drone_objects
SET title = :title, description = :description, type_id = :type, info = :info, image = :image_url
WHERE id = :id
EOL;
            $query = $this->pdo->prepare($sql);
            $query->bindValue("image_url", $image_url);
        } else {
            $sql = <<<EOL
UPDATE drone_objects
SET title = :title, description = :description, type_id = :type, info = :info
WHERE id = :id
EOL;
            $query = $this->pdo->prepare($sql);
        }

        $query->bindValue("id", $id);
        $query->bindValue("title", $title);
        $query->bindValue("description", $description);
        $query->bindValue("type", $type, PDO::PARAM_INT);
        $query->bindValue("info", $info);
        $query->execute();

        $context["message"] = "You have successfully updated the object";
        $context["id"] = $id;

        $this->get($context);
    }
}
<?php
require_once "BaseDroneTwigController.php";

class DroneTypeCreateController extends BaseDroneTwigController {
    public $template = "drone_type_create.twig";
    public $title = "Add Type";

    public function post(array $context)
    {
        $name = $_POST["name"];
        $image_url = "";

        if (!empty($_FILES["image"]["name"])) {
            $tmp_name = $_FILES["image"]["tmp_name"];
            $file_name = $_FILES["image"]["name"];
            move_uploaded_file($tmp_name, "../public/media/$file_name");
            $image_url = "/media/$file_name";
        }

        $sql = <<<EOL
INSERT INTO drone_types(name, image)
VALUES(:name, :image_url)
EOL;

        $query = $this->pdo->prepare($sql);
        $query->bindValue("name", $name);
        $query->bindValue("image_url", $image_url);
        $query->execute();

        $context = $this->getContext();
        $context["message"] = "You have successfully created a type";

        $this->get($context);
    }
}
<?php
require_once "BaseDroneTwigController.php";

class SearchController extends BaseDroneTwigController {
    public $template = "search.twig";
    public $title = "Search";

    public function getContext(): array
    {
        $context = parent::getContext();

        $type = isset($_GET['type']) ? $_GET['type'] : '';
        $title = isset($_GET['title']) ? $_GET['title'] : '';
        $info = isset($_GET['info']) ? $_GET['info'] : '';

        $sql = <<<EOL
SELECT id, title
FROM drone_objects
WHERE (:title = '' OR title LIKE CONCAT('%', :title, '%'))
    AND (:info = '' OR info LIKE CONCAT('%', :info, '%'))
EOL;

        if ($type !== '') {
            $sql .= " AND type_id = :type";
        }

        $query = $this->pdo->prepare($sql);
        $query->bindValue("title", $title);
        $query->bindValue("info", $info);
        if ($type !== '') {
            $query->bindValue("type", $type, PDO::PARAM_INT);
        }
        $query->execute();

        $context['objects'] = $query->fetchAll();
        $context['selected_type'] = $type;
        $context['search_title'] = $title;
        $context['search_info'] = $info;

        return $context;
    }
}
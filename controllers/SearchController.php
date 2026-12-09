<?php
require_once "BaseFoodTwigController.php";

class SearchController extends BaseFoodTwigController {
    public $template = "search.twig";

    public function getContext(): array 
    {
        $context = parent::getContext();

        $type = $_GET['type'] ?? '';
        $title = $_GET['title'] ?? '';
        $info = $_GET['info'] ?? '';
        $context['search_type'] = $type;
        $context['search_title'] = $title;
        $context['search_info'] = $info;

        $sql = <<<EOL
        SELECT id, title, info
        FROM food_objects
        WHERE (:title = '' OR title LIKE CONCAT('%', :title, '%'))
          AND (:type = '' OR type = :type)
        AND (:info = '' OR info LIKE CONCAT('%', :info, '%'))
        EOL;
        
        $query = $this->pdo->prepare($sql);
        
        $query->bindValue("info", $info);
        $query->bindValue("title", $title);
        $query->bindValue("type", $type);
        $query->execute();


        $context['objects'] = $query->fetchAll();

        return $context;
    }
}
<?php
// главная страница 
class MainController extends BaseFoodTwigController {
    public $template = "main.twig";
    public $title = "Главная";

    // добавим метод getContext()
    public function getContext(): array
    {
        $context = parent::getContext();

        if (isset($_GET['type_id'])) { // проверка есть ли тайп 
            // в адресе есть ?type=... — показываем только этот тип
            $query = $this->pdo->prepare("SELECT * FROM food_objects WHERE type_id = :type_id");
            $query->bindValue(":type_id", $_GET['type_id']);
            $query->execute();
        } else {
            // параметра нет — показываем всё
            $query = $this->pdo->query("SELECT * FROM food_objects");
        }
        
        // стягиваем данные через fetchAll() и сохраняем результат в контекст
        $context['food_objects'] = $query->fetchAll();

        return $context;
    }
}
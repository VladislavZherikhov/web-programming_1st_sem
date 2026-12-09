<?php
// тут мы достаем из базы для каждой страницы список типов блюд для хедера меню 
class BaseFoodTwigController extends TwigBaseController {
    public function getContext(): array
    {
        $context = parent::getContext();

        // DISTINCT — без повторов, ORDER BY 1 — сортировка по первому столбцу
        $query = $this->pdo->query(
            'SELECT id, name AS type, image_url FROM food_types ORDER BY name'
        );

        $context['types'] = $query->fetchAll();

        $context['current_type'] = $_GET['type_id'] ?? null; // выбранный тип сейчас для того, чтобы подсвечивать активный пункт в меню
        
        return $context;
    }
}
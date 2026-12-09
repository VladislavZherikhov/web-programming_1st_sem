<?php

class ObjectController extends BaseFoodTwigController {
    public $template = "__object.twig";

    public function get(array $context)
    {
        // ?? — если параметра show нет, берём пустую строку
        $show = $_GET['show'] ?? '';

        if ($show == 'image') {
            $this->template = "base_image.twig";
        } elseif ($show == 'info') {
            $this->template = "object_info.twig";
        } else {
            $this->template = "__object.twig";
        }

        parent::get($context);   // дальше рендерим как обычно
    }

    public function getContext(): array
    {
        $context = parent::getContext();

        $query = $this->pdo->prepare("SELECT id, title, image, description, info FROM food_objects WHERE id = :id");
        $query->bindValue("id", $this->params['id']);
        $query->execute();
        $data = $query->fetch();

        $context['title']       = $data['title'];
        $context['description'] = $data['description'];
        $context['image']       = $data['image'];
        $context['info']        = $data['info'];
        // ссылки на вкладки теперь с GET-параметром
        $context['image_url']   = "/food-object/{$data['id']}?show=image";
        $context['info_url']    = "/food-object/{$data['id']}?show=info";

        return $context;
    }
}

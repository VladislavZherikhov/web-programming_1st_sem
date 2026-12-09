<?php

class FoodObjectUpdateController extends BaseFoodTwigController
{
    public $template = "food_object_create.twig";

    public function get(array $context)
    {
        $id = $this->params['id'];

        $query = $this->pdo->prepare(
            "SELECT * FROM food_objects WHERE id = :id"
        );
        $query->bindValue("id", $id);
        $query->execute();

        $context['object'] = $query->fetch();

        parent::get($context);
    }

    public function post(array $context)
    {
        $id = $this->params['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $type = $_POST['type'];
        $info = $_POST['info'];
        $type = $_POST['type'];

        $tmp_name = $_FILES['image']['tmp_name'];
        $name = $_FILES['image']['name'];
        move_uploaded_file($tmp_name, "../public/media/$name");
        $image_url = "/media/$name";

        $sql = <<<EOL
UPDATE food_objects
SET title = :title,
    description = :description,
    info = :info,
    type = :type,
    type_id = (SELECT id FROM food_types WHERE name = :type_name),
    image = :image_url
WHERE id = :id
EOL;

        $query = $this->pdo->prepare($sql);
        $query->bindValue("title", $title);
        $query->bindValue("description", $description);
        $query->bindValue("type", $type);
        $query->bindValue("type_name", $type);
        $query->bindValue("info", $info);
        $query->bindValue("image_url", $image_url);
        $query->bindValue("id", $id);
        $query->execute();

        $context['message'] = 'Вы успешно обновили блюдо';
        $context['id'] = $id;
        $this->get($context);
    }
}
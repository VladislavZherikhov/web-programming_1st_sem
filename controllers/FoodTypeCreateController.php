<?php

require_once "BaseFoodTwigController.php";

class FoodTypeCreateController extends BaseFoodTwigController
{
    public $template = 'food_type_create.twig';
    public function post(array $context)
    {
        $name = $_POST['name'];

        $tmp_name = $_FILES['image']['tmp_name'];
        $filename = $_FILES['image']['name'];
        move_uploaded_file($tmp_name, "../public/media/$filename");
        $image_url = "/media/$filename";

        $sql = <<<EOL
INSERT INTO food_types (name, image_url)
VALUES (:name, :image_url)
EOL;

        $query = $this->pdo->prepare($sql);
        $query->bindValue("name", $name);
        $query->bindValue("image_url", $image_url);
        $query->execute();

        $context['message'] = 'Вы успешно добавили тип блюда';
$this->get($context);
    }
}

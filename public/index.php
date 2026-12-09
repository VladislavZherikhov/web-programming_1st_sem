<?php
require_once "../vendor/autoload.php";
require_once "../framework/autoload.php";
require_once "../controllers/BaseFoodTwigController.php";
require_once "../controllers/MainController.php";
require_once "../controllers/FoodObjectCreateController.php"; 
require_once "../controllers/FoodObjectUpdateController.php";
require_once "../controllers/SearchController.php"; 
require_once "../controllers/FoodTypeCreateController.php";
require_once "../controllers/ObjectController.php";
require_once "../controllers/FoodObjectDeleteController.php";
require_once "../controllers/Controller404.php";

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();


$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader, [
    "debug" => true
]);
$twig->addExtension(new \Twig\Extension\DebugExtension());


$pdo = new PDO(
    "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8",
    $_ENV['DB_USER'],
    $_ENV['DB_PASSWORD']
);

$router = new Router($twig, $pdo); // внедрение зависимостей 
$router->add("/", MainController::class); // регистрация маршрута для главной страницы 
$router->add("/food-object/(?P<id>\d+)", ObjectController::class); // регистрация маршрута для страницы блюда 
$router->add("/food-object/search", SearchController::class); // маршрут поиска 
$router->add("/food-object/create", FoodObjectCreateController::class); // маршрут добавления
$router->add("/food-object/(?P<id>\d+)/edit", FoodObjectUpdateController::class);
$router->add('/food-type/create', FoodTypeCreateController::class);
$router->add("/food-object/delete/(?P<id>\d+)", FoodObjectDeleteController::class);
$router->get_or_default(Controller404::class); // запуск роутера и страница ошибки в случае если ни один из маршрутов не подошел 




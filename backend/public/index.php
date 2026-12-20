<?php
require_once "../vendor/autoload.php";
require_once "../framework/autoload.php";

require_once "../controllers/MainController.php";
require_once "../controllers/Controller404.php";
require_once "../controllers/ObjectController.php";
require_once "../controllers/SearchController.php";
require_once "../controllers/DroneObjectCreateController.php";
require_once "../controllers/DroneObjectDeleteController.php";
require_once "../controllers/DroneObjectUpdateController.php";
require_once "../controllers/DroneTypeCreateController.php";

$loader = new \Twig\Loader\FilesystemLoader("../views");
$twig = new \Twig\Environment($loader, [
    "debug" => true
]);
$twig->addExtension(new \Twig\Extension\DebugExtension());

$pdo = new PDO("mysql:host=localhost;dbname=drones;charset=utf8", "root", "");

$router = new Router($twig, $pdo);
$router->add("/", MainController::class);
$router->add("/drone-object/(?P<id>\d+)", ObjectController::class);
$router->add("/search", SearchController::class);
$router->add("/drone-object/create", DroneObjectCreateController::class);
$router->add("/drone-object/(?P<id>\d+)/delete", DroneObjectDeleteController::class);
$router->add("/drone-object/(?P<id>\d+)/edit", DroneObjectUpdateController::class);
$router->add("/drone-type/create", DroneTypeCreateController::class);

$router->get_or_default(Controller404::class);
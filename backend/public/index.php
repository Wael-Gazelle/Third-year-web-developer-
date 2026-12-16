<?php
require_once '../vendor/autoload.php';
require_once "../controllers/MainController.php";
require_once "../controllers/Controller404.php";
require_once "../controllers/MilitaryController.php";
require_once "../controllers/MilitaryImageController.php";
require_once "../controllers/MilitaryInfoController.php";
require_once "../controllers/PublicController.php";
require_once "../controllers/PublicImageController.php";
require_once "../controllers/PublicInfoController.php";

$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader);

// We add the menu as a global variable so all controllers can access it without extra code
$twig->addGlobal('menu', [
    [ "title" => "Home", "url" => "/" ],
    [ "title" => "Military", "url" => "/military" ],
    [ "title" => "Public", "url" => "/public" ]
]);

$url = $_SERVER["REQUEST_URI"];

$url = $_SERVER["REQUEST_URI"];

$loader = new \Twig\Loader\FilesystemLoader("../views");
$twig = new \Twig\Environment($loader, [
    "debug" => true // add debug mode here
]);
$twig->addExtension(new \Twig\Extension\DebugExtension()); // and activate the extension

// Restore the top navigation links
$twig->addGlobal('menu', [
    [ "title" => "Home", "url" => "/" ],
    [ "title" => "Military", "url" => "/military" ],
    [ "title" => "Public", "url" => "/public" ]
]);

$controller = new Controller404($twig); // Default to 404

$pdo = new PDO("mysql:host=localhost;dbname=drones;charset=utf8", "root", "");// Flat routing structure.
if ($url == "/") {
    $controller = new MainController($twig);

    
if ($controller) {
    $controller->setPDO($pdo); // and here we pass PDO to the controller
    $controller->get();
}

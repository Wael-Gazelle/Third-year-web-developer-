<?php
require_once '../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader);

$url = $_SERVER["REQUEST_URI"];
$title = "";
$template = "";
$context = [];

$menu = [
    [ "title" => "Home", "url" => "/" ],
    [ "title" => "Military", "url" => "/military" ],
    [ "title" => "Public", "url" => "/public" ]
];

if ($url == "/") {
    $title = "Home";
    $template = "main.twig";
} elseif (preg_match('#^/military#', $url)) {
    // Common variables for all Military pages
    $title = "Military";
    $template = "__object.twig"; // Default template
    $context['image_url'] = "/military/image";
    $context['info_url'] = "/military/info";

    // Nested checks for sub-pages
    if (preg_match('#^/military/image#', $url)) {
        $template = "base_image.twig";
        $context['is_image'] = true;
        $context['image'] = "/images/MQ-9_Reaper.jpg";
    } elseif (preg_match('#^/military/info#', $url)) {
        $template = "military_info.twig";
        $context['is_info'] = true;
    }
} elseif (preg_match('#^/public#', $url)) {
    // Common variables for all Public pages
    $title = "Public";
    $template = "__object.twig";
    $context['image_url'] = "/public/image";
    $context['info_url'] = "/public/info";

    // Nested checks for sub-pages
    if (preg_match('#^/public/image#', $url)) {
        $template = "base_image.twig";
        $context['is_image'] = true;
        $context['image'] = "/images/dji_mavic_4_pro.jpg";
    } elseif (preg_match('#^/public/info#', $url)) {
        $template = "public_info.twig";
        $context['is_info'] = true;
    }
}

$context['title'] = $title;
$context['menu'] = $menu;

echo $twig->render($template, $context);
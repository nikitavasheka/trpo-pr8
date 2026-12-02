<?php
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Core/View.php';
use App\Model\Page;
use App\Repository\ProductRepository;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
$page = new Page(__DIR__ . '/../data/pages.json');
$router = new Router(__DIR__ . '/../data/routes.csv');
$controllers = [
    'HomeController' => new HomeController($page),
    'CatalogController' => new CatalogController($page, new ProductRepository(__DIR__ . '/../data')),
    'ErrorController' => new ErrorController($page)
];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
[$controller, $action] = $route = $router->match($_SERVER['REQUEST_METHOD'], $path);
$controllers[$controller]->$action(...array_slice($route, 2));

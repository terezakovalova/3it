<?php

use app\App;
use Tracy\Debugger;
use app\Controller\Tabulka;

require_once 'vendor/autoload.php';

Debugger::enable(Debugger::Production, __DIR__ .'/zeta/logs/');

require_once 'DbConfig.php';
require_once 'Latte.php';

$urlPath = trim(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), '/');
$controllerClass = $urlPath ? 'app\\Controller\\' . ucfirst($urlPath) : Tabulka::class;

if (!class_exists($controllerClass) || !is_a($controllerClass, App::class, true)) {
   $controllerClass = Tabulka::class;
}

$controller = new $controllerClass();

try {
   $controller->run();
} catch (Throwable $e) {
   bdump($e->getMessage());
   echo $e->getMessage();
}
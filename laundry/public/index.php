<?php
require __DIR__.'/../config.php';
require __DIR__.'/../app/controllers/OrderController.php';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if($uri==='/'){
    include __DIR__.'/../app/views/landing.php';
} elseif($uri==='/order' && $_SERVER['REQUEST_METHOD']==='POST'){
    $c = new OrderController($pdo);
    $c->store($_POST);
    header('Location: /'); exit;
} else { http_response_code(404); echo 'Not Found'; }

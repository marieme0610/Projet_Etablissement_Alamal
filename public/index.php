<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;
use App\Core\SessionManager;
use App\Controller\AuthController;
use App\Controller\InscriptionController;
use App\Controller\NoteController;

define('WEB_ROUTE','http://localhost:8000');

SessionManager::init_session();


$routes = [
    '/'           => ['controller' => AuthController::class, 'action' => 'login'],
    '/listInscrit'           => ['controller' =>InscriptionController::class, 'action' => 'showInscrit'],
    '/saveNote'           => ['controller' =>NoteController::class, 'action' => 'saveNote']
];

$router = new Router($routes);
$router->route();

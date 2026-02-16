<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\ConversationController;
use app\controllers\HomeController;
use app\controllers\MessageController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Auth routes (public access)


// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

}, [SecurityHeadersMiddleware::class]);

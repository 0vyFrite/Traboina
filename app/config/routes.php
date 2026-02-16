<?php

use app\controllers\DashboardController;
use app\controllers\VilleController;
use app\controllers\ProduitController;
use app\controllers\BesoinController;
use app\controllers\DonController;
use app\controllers\DispatchController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// ============================================
// ROUTES DE L'APPLICATION TRABOINA
// Suivi des dons pour la gestion des sinistrés
// ============================================

// Redirection de la racine vers le dashboard
$router->get('/', function () use ($app) {
    $app->redirect('/dashboard');
});

// ---------- DASHBOARD ----------
$router->get('/dashboard', [DashboardController::class, 'index']);

// ---------- VILLES ----------
$router->get('/villes', [VilleController::class, 'index']);
$router->post('/villes/add', [VilleController::class, 'add']);

// ---------- PRODUITS ----------
$router->get('/produits', [ProduitController::class, 'index']);
$router->post('/produits/add', [ProduitController::class, 'add']);

// ---------- BESOINS ----------
$router->get('/besoins', [BesoinController::class, 'index']);
$router->post('/besoins/add', [BesoinController::class, 'add']);

// ---------- DONS ----------
$router->get('/dons', [DonController::class, 'index']);
$router->post('/dons/add', [DonController::class, 'add']);

// ---------- DISPATCH (distribution automatique) ----------
$router->post('/dispatch/run', [DispatchController::class, 'runDispatch']);

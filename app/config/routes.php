<?php

use app\controllers\DashboardController;
use app\controllers\VilleController;
use app\controllers\ProduitController;
use app\controllers\BesoinController;
use app\controllers\DonController;
use app\controllers\DispatchController;
use app\controllers\AchatController;
use app\controllers\RecapController;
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
// Détails d'une ville (AJAX / modal)
$router->get('/dashboard/ville/@id', [DashboardController::class, 'villeDetails']);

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
$router->post('/dispatch/simulate', [DispatchController::class, 'simulateDispatch']);
$router->post('/dispatch/run', [DispatchController::class, 'runDispatch']);

// ---------- ACHATS (V2 : achat via dons financiers) ----------
$router->get('/achats', [AchatController::class, 'index']);
$router->post('/achats/buy', [AchatController::class, 'buy']);
$router->post('/achats/simuler', [AchatController::class, 'simuler']);
$router->post('/achats/valider', [AchatController::class, 'validerTout']);
$router->post('/achats/valider/@id', [AchatController::class, 'validerUn']);
$router->post('/achats/annuler', [AchatController::class, 'annulerTout']);
$router->post('/achats/annuler/@id', [AchatController::class, 'annulerUn']);
$router->post('/achats/config', [AchatController::class, 'updateConfig']);

// ---------- RÉCAPITULATIF (V2 : page de récapitulation) ----------
$router->get('/recapitulatif', [RecapController::class, 'index']);

// ---------- API JSON (V2 : pour AJAX) ----------
$router->get('/api/recap', [RecapController::class, 'apiRecap']);
$router->get('/api/recapitulatif', [AchatController::class, 'apiRecapitulatif']);
$router->get('/api/simulations', [AchatController::class, 'apiSimulations']);

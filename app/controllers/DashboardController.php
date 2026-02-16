<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\DistributionModel;
use flight\Engine;

/**
 * DashboardController - Tableau de bord principal
 * 
 * Affiche un résumé de la situation :
 * - besoins totaux par ville
 * - quantités déjà distribuées
 * - besoins restants
 */
class DashboardController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher le tableau de bord
     * 
     * GET /dashboard
     */
    public function index(): void
    {
        // Créer le modèle avec la connexion PDO
        $model = new DistributionModel($this->app->db());

        // Récupérer les données du dashboard
        $data = $model->getDashboardData();

        // 1) Rendre la vue "dashboard" et stocker le résultat dans la variable "content"
        $this->app->render('dashboard', ['data' => $data], 'content');

        // 2) Rendre le layout qui utilise $content
        $this->app->render('layout', ['title' => 'Tableau de bord']);
    }
}

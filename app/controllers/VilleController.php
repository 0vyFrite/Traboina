<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\VilleModel;
use flight\Engine;

/**
 * VilleController - Gestion des villes sinistrées
 * 
 * Fonctionnalités :
 * - Afficher la liste des villes
 * - Ajouter une nouvelle ville
 */
class VilleController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la liste des villes
     * 
     * GET /villes
     */
    public function index(): void
    {
        $model = new VilleModel($this->app->db());
        $villes = $model->getAll();

        // 1) Rendre la vue et stocker dans "content"
        $this->app->render('villes', ['villes' => $villes], 'content');
        // 2) Rendre le layout
        $this->app->render('layout', ['title' => 'Gestion des villes']);
    }

    /**
     * Ajouter une nouvelle ville
     * 
     * POST /villes/add
     * Paramètres attendus : nom, region
     */
    public function add(): void
    {
        // Récupérer les données du formulaire
        $nom    = trim($this->app->request()->data->nom ?? '');
        $region = trim($this->app->request()->data->region ?? '');

        // Validation simple
        if ($nom === '' || $region === '') {
            $this->app->redirect('/villes?error=Tous les champs sont obligatoires');
            return;
        }

        // Insérer en base de données
        $model = new VilleModel($this->app->db());
        $model->add($nom, $region);

        // Rediriger avec message de succès
        $this->app->redirect('/villes?success=Ville ajoutée avec succès');
    }
}

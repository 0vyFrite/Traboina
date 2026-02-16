<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\BesoinModel;
use app\models\VilleModel;
use app\models\ProduitModel;
use flight\Engine;

/**
 * BesoinController - Gestion des besoins par ville
 * 
 * Fonctionnalités :
 * - Afficher tous les besoins (groupés par ville)
 * - Ajouter un besoin pour une ville
 */
class BesoinController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la liste des besoins
     * 
     * GET /besoins
     */
    public function index(): void
    {
        $besoinModel  = new BesoinModel($this->app->db());
        $villeModel   = new VilleModel($this->app->db());
        $produitModel = new ProduitModel($this->app->db());

        $besoins  = $besoinModel->getAll();
        $villes   = $villeModel->getAll();
        $produits = $produitModel->getAll();

        // 1) Rendre la vue et stocker dans "content"
        $this->app->render('besoins', [
            'besoins'  => $besoins,
            'villes'   => $villes,
            'produits' => $produits,
        ], 'content');
        // 2) Rendre le layout
        $this->app->render('layout', ['title' => 'Gestion des besoins']);
    }

    /**
     * Ajouter un besoin pour une ville
     * 
     * POST /besoins/add
     * Paramètres attendus : ville_id, produit_id, quantite
     */
    public function add(): void
    {
        $ville_id   = (int) ($this->app->request()->data->ville_id ?? 0);
        $produit_id = (int) ($this->app->request()->data->produit_id ?? 0);
        $quantite   = (int) ($this->app->request()->data->quantite ?? 0);

        // Validation
        if ($ville_id <= 0 || $produit_id <= 0 || $quantite <= 0) {
            $this->app->redirect('/besoins?error=Données invalides');
            return;
        }

        $model = new BesoinModel($this->app->db());
        $model->add($ville_id, $produit_id, $quantite);

        $this->app->redirect('/besoins?success=Besoin ajouté avec succès');
    }
}

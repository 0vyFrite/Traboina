<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ProduitModel;
use flight\Engine;

/**
 * ProduitController - Gestion des produits
 * 
 * Fonctionnalités :
 * - Afficher la liste des produits
 * - Ajouter un nouveau produit avec prix unitaire fixe
 */
class ProduitController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la liste des produits
     * 
     * GET /produits
     */
    public function index(): void
    {
        $model = new ProduitModel($this->app->db());
        $produits = $model->getAll();

        // 1) Rendre la vue et stocker dans "content"
        $this->app->render('produits', ['produits' => $produits], 'content');
        // 2) Rendre le layout
        $this->app->render('layout', ['title' => 'Gestion des produits']);
    }

    /**
     * Ajouter un nouveau produit
     * 
     * POST /produits/add
     * Paramètres attendus : nom, type, prix_unitaire
     */
    public function add(): void
    {
        $nom           = trim($this->app->request()->data->nom ?? '');
        $type          = trim($this->app->request()->data->type ?? '');
        $prix_unitaire = (float) ($this->app->request()->data->prix_unitaire ?? 0);

        // Validation
        $types_valides = ['nature', 'materiel', 'argent'];
        if ($nom === '' || !in_array($type, $types_valides) || $prix_unitaire < 0) {
            $this->app->redirect('/produits?error=Données invalides');
            return;
        }

        $model = new ProduitModel($this->app->db());
        $model->add($nom, $type, $prix_unitaire);

        $this->app->redirect('/produits?success=Produit ajouté avec succès');
    }
}

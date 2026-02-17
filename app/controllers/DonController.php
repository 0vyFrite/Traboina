<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\DonModel;
use app\models\ProduitModel;
use flight\Engine;

/**
 * DonController - Gestion des dons
 * 
 * Fonctionnalités :
 * - Afficher tous les dons reçus
 * - Ajouter un nouveau don avec date
 */
class DonController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la liste des dons
     * 
     * GET /dons
     */
    public function index(): void
    {
        $donModel     = new DonModel($this->app->db());
        $produitModel = new ProduitModel($this->app->db());

        $dons     = $donModel->getAll();
        $produits = $produitModel->getAll();

        // 1) Rendre la vue et stocker dans "content"
        $this->app->render('dons', [
            'dons'     => $dons,
            'produits' => $produits,
        ], 'content');
        // 2) Rendre le layout
        $this->app->render('layout', ['title' => 'Gestion des dons']);
    }

    /**
     * Ajouter un nouveau don
     * 
     * POST /dons/add
     * Paramètres attendus : 
     *   - Don produit : produit_id, quantite, date_don
     *   - Don financier : is_financier=1, montant, date_don
     */
    public function add(): void
    {
        $is_financier = (int) ($this->app->request()->data->is_financier ?? 0);
        $date_don     = trim($this->app->request()->data->date_don ?? '');

        // Formater la date (datetime-local : "2024-01-15T10:30" → "2024-01-15 10:30:00")
        $date_don = str_replace('T', ' ', $date_don);
        if (strlen($date_don) === 16) {
            $date_don .= ':00';
        }

        if ($date_don === '') {
            $this->app->redirect('/dons?error=Date invalide');
            return;
        }

        $model = new DonModel($this->app->db());

        if ($is_financier === 1) {
            // Don financier
            $montant = (float) ($this->app->request()->data->montant ?? 0);
            if ($montant <= 0) {
                $this->app->redirect('/dons?error=Montant invalide');
                return;
            }
            $model->addFinancier($montant, $date_don);
        } else {
            // Don produit
            $produit_id = (int) ($this->app->request()->data->produit_id ?? 0);
            $quantite   = (int) ($this->app->request()->data->quantite ?? 0);
            if ($produit_id <= 0 || $quantite <= 0) {
                $this->app->redirect('/dons?error=Données invalides');
                return;
            }
            $model->add($produit_id, $quantite, $date_don);
        }

        $this->app->redirect('/dons?success=Don ajouté avec succès');
    }
}

<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AchatModel;
use app\models\VilleModel;
use flight\Engine;

/**
 * RecapController - Page de récapitulation
 * 
 * Affiche les statistiques globales avec actualisation AJAX
 */
class RecapController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la page de récapitulation
     * 
     * GET /recapitulatif
     */
    public function index(): void
    {
        $achatModel = new AchatModel($this->app->db());
        $villeModel = new VilleModel($this->app->db());

        $recap = $achatModel->getRecapitulatif();
        $solde = $achatModel->getSoldeFinancier();
        $villes = $villeModel->getAll();

        // Récupérer les stats par ville
        $statsByVille = $this->getStatsByVille();

        $this->app->render('recapitulatif', [
            'recap'        => $recap,
            'solde'        => $solde,
            'villes'       => $villes,
            'statsByVille' => $statsByVille
        ], 'content');
        $this->app->render('layout', ['title' => 'Récapitulatif']);
    }

    /**
     * API JSON pour actualisation AJAX
     * 
     * GET /api/recap
     */
    public function apiRecap(): void
    {
        $achatModel = new AchatModel($this->app->db());

        $recap = $achatModel->getRecapitulatif();
        $solde = $achatModel->getSoldeFinancier();
        $statsByVille = $this->getStatsByVille();

        $this->app->json([
            'success' => true,
            'data' => [
                'recap' => $recap,
                'solde' => $solde,
                'statsByVille' => $statsByVille,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /**
     * Récupérer les statistiques par ville
     */
    private function getStatsByVille(): array
    {
        $db = $this->app->db();

        $sql = "
            SELECT 
                v.id AS ville_id,
                v.nom AS ville_nom,
                v.region,
                COALESCE(SUM(b.quantite * p.prix_unitaire), 0) AS besoins_montant,
                COALESCE(dist_ville.distribue_montant, 0) AS distribue_montant,
                COALESCE(achat_ville.achete_montant, 0) AS achete_montant,
                COALESCE(SUM(b.quantite * p.prix_unitaire), 0) 
                    - COALESCE(dist_ville.distribue_montant, 0) 
                    - COALESCE(achat_ville.achete_montant, 0) AS restant_montant
            FROM traboina_villes v
            LEFT JOIN traboina_besoins b ON b.ville_id = v.id
            LEFT JOIN traboina_produits p ON b.produit_id = p.id
            LEFT JOIN (
                SELECT 
                    dist.ville_id,
                    SUM(dist.quantite_attribuee * prod.prix_unitaire) AS distribue_montant
                FROM traboina_distributions dist
                JOIN traboina_dons d ON dist.don_id = d.id
                JOIN traboina_produits prod ON d.produit_id = prod.id
                GROUP BY dist.ville_id
            ) dist_ville ON dist_ville.ville_id = v.id
            LEFT JOIN (
                SELECT 
                    ville_id,
                    SUM(quantite * prix_unitaire) AS achete_montant
                FROM traboina_achats
                WHERE is_validated = TRUE
                GROUP BY ville_id
            ) achat_ville ON achat_ville.ville_id = v.id
            GROUP BY v.id, v.nom, v.region
            ORDER BY v.nom ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

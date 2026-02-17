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

    /**
     * Détails d'une ville (retourne un fragment HTML pour modal)
     *
     * GET /dashboard/ville/@id
     */
    public function villeDetails($id): void
    {
        $villeId = (int) $id;
        $db = $this->app->db();

        // 1) Récupérer les besoins par produit pour la ville
        $sqlBesoins = '
            SELECT b.id AS besoin_id, b.produit_id, p.nom AS produit_nom, p.type AS produit_type, b.quantite AS besoin_quantite
            FROM traboina_besoins b
            JOIN traboina_produits p ON b.produit_id = p.id
            WHERE b.ville_id = ?
            ORDER BY p.nom ASC
        ';
        $stmt = $db->prepare($sqlBesoins);
        $stmt->execute([$villeId]);
        $besoins = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // 2) Totaux déjà reçus par produit pour cette ville
        $sqlRecu = '
            SELECT p.id AS produit_id, p.nom AS produit_nom, COALESCE(SUM(dist.quantite_attribuee), 0) AS total_recu
            FROM traboina_distributions dist
            JOIN traboina_dons d ON dist.don_id = d.id
            JOIN traboina_produits p ON d.produit_id = p.id
            WHERE dist.ville_id = ?
            GROUP BY p.id, p.nom
        ';
        $stmt = $db->prepare($sqlRecu);
        $stmt->execute([$villeId]);
        $recus = [];
        foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            $recus[(int)$r['produit_id']] = (int)$r['total_recu'];
        }

        // 3) Liste des distributions (dons attribués) pour cette ville
        $sqlDons = '
            SELECT dist.id AS distribution_id, d.id AS don_id, p.nom AS produit_nom, d.quantite AS don_quantite, dist.quantite_attribuee, dist.date_dispatch
            FROM traboina_distributions dist
            JOIN traboina_dons d ON dist.don_id = d.id
            JOIN traboina_produits p ON d.produit_id = p.id
            WHERE dist.ville_id = ?
            ORDER BY dist.date_dispatch DESC
        ';
        $stmt = $db->prepare($sqlDons);
        $stmt->execute([$villeId]);
        $distributions = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // 4) Calculer les restants par produit (besoin - recu)
        foreach ($besoins as &$b) {
            $pid = (int)$b['produit_id'];
            $besoin = (int)$b['besoin_quantite'];
            $deja = $recus[$pid] ?? 0;
            $b['deja_recu'] = $deja;
            $b['restant'] = max(0, $besoin - $deja);
        }

        // Récupérer le nom de la ville pour l'affichage
        $stmt = $db->prepare('SELECT nom FROM traboina_villes WHERE id = ?');
        $stmt->execute([$villeId]);
        $vrow = $stmt->fetch(\PDO::FETCH_ASSOC);
        $villeNom = $vrow['nom'] ?? ('Ville #' . $villeId);

        // Rendre la page de détails (insertion dans le layout)
        $this->app->render('dashboard_ville', [
            'ville_id' => $villeId,
            'ville_nom' => $villeNom,
            'besoins' => $besoins,
            'distributions' => $distributions,
        ], 'content');

        $this->app->render('layout', ['title' => 'Détails — ' . $villeNom]);
    }
}

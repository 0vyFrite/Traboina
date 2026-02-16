<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * DistributionModel - Gère les distributions de dons aux villes
 * 
 * Une distribution enregistre combien de quantité d'un don
 * a été attribuée à une ville donnée.
 * L'historique n'est JAMAIS supprimé.
 */
class DistributionModel
{
    /** @var PdoWrapper Connexion PDO */
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Ajouter une ligne de distribution
     * 
     * @param int    $donId              ID du don source
     * @param int    $villeId            ID de la ville bénéficiaire
     * @param int    $quantiteAttribuee  Quantité attribuée
     * @param string $dateDispatch       Date du dispatch
     * @return bool Succès de l'insertion
     */
    public function add(int $donId, int $villeId, int $quantiteAttribuee, string $dateDispatch): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO distributions (don_id, ville_id, quantite_attribuee, date_dispatch) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$donId, $villeId, $quantiteAttribuee, $dateDispatch]);
    }

    /**
     * Récupérer toutes les distributions avec détails
     * 
     * @return array Liste des distributions
     */
    public function getAll(): array
    {
        $sql = '
            SELECT 
                dist.id,
                dist.quantite_attribuee,
                dist.date_dispatch,
                v.nom AS ville_nom,
                p.nom AS produit_nom,
                p.type AS produit_type,
                d.date_don
            FROM distributions dist
            JOIN dons d ON dist.don_id = d.id
            JOIN produits p ON d.produit_id = p.id
            JOIN villes v ON dist.ville_id = v.id
            ORDER BY dist.date_dispatch DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Calculer le total déjà distribué pour un don spécifique
     * 
     * Permet de savoir combien de quantité d'un don
     * a déjà été distribuée (pour éviter les doublons).
     * 
     * @param int $donId ID du don
     * @return int Quantité totale déjà distribuée
     */
    public function getTotalDistribueParDon(int $donId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(quantite_attribuee), 0) AS total FROM distributions WHERE don_id = ?'
        );
        $stmt->execute([$donId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    /**
     * Données du tableau de bord : résumé par ville
     * 
     * Pour chaque ville, calcule :
     * - total des besoins
     * - total reçu (distribué)
     * - besoin restant
     * 
     * @return array Données du dashboard
     */
    public function getDashboardData(): array
    {
        $sql = '
            SELECT 
                v.id AS ville_id,
                v.nom AS ville_nom,
                v.region,
                COALESCE(SUM(b.quantite), 0) AS total_besoins,
                COALESCE(
                    (SELECT SUM(dist.quantite_attribuee) 
                     FROM distributions dist 
                     WHERE dist.ville_id = v.id), 0
                ) AS total_recu
            FROM villes v
            LEFT JOIN besoins b ON b.ville_id = v.id
            GROUP BY v.id, v.nom, v.region
            ORDER BY v.nom ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Calculer le besoin restant pour chaque ville
        foreach ($rows as &$row) {
            $row['besoin_restant'] = max(0, (int) $row['total_besoins'] - (int) $row['total_recu']);
        }

        return $rows;
    }
}

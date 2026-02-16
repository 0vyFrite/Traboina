<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class DistributionModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    public function add(int $donId, int $villeId, int $quantiteAttribuee, string $dateDispatch): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_distributions (don_id, ville_id, quantite_attribuee, date_dispatch) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$donId, $villeId, $quantiteAttribuee, $dateDispatch]);
    }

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
            FROM traboina_distributions dist
            JOIN traboina_dons d ON dist.don_id = d.id
            JOIN traboina_produits p ON d.produit_id = p.id
            JOIN traboina_villes v ON dist.ville_id = v.id
            ORDER BY dist.date_dispatch DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getTotalDistribueParDon(int $donId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(quantite_attribuee), 0) AS total FROM traboina_distributions WHERE don_id = ?'
        );
        $stmt->execute([$donId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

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
                     FROM traboina_distributions dist 
                     WHERE dist.ville_id = v.id), 0
                ) AS total_recu
            FROM traboina_villes v
            LEFT JOIN traboina_besoins b ON b.ville_id = v.id
            GROUP BY v.id, v.nom, v.region
            ORDER BY v.nom ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['besoin_restant'] = max(0, (int) $row['total_besoins'] - (int) $row['total_recu']);
        }

        return $rows;
    }
}

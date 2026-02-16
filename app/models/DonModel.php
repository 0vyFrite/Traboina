<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class DonModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = '
            SELECT 
                d.id,
                d.produit_id,
                d.quantite,
                d.date_don,
                p.nom AS produit_nom,
                p.type AS produit_type,
                p.prix_unitaire
            FROM traboina_dons d
            JOIN traboina_produits p ON d.produit_id = p.id
            ORDER BY d.date_don DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllChronologique(): array
    {
        $sql = '
            SELECT 
                d.id,
                d.produit_id,
                d.quantite,
                d.date_don
            FROM traboina_dons d
            ORDER BY d.date_don ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function add(int $produitId, int $quantite, string $dateDon): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_dons (produit_id, quantite, date_don) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$produitId, $quantite, $dateDon]);
    }
}

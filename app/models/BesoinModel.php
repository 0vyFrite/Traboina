<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class BesoinModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = 'SELECT * FROM traboina_besoin_detail ORDER BY ville_id ASC, produit_nom ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByVille(int $villeId): array
    {
        $sql = 'SELECT * FROM traboina_besoin_detail WHERE ville_id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$villeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function add(int $villeId, int $produitId, int $quantite): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_besoins (ville_id, produit_id, quantite) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$villeId, $produitId, $quantite]);
    }

    public function getBesoinsNonSatisfaits(int $produitId): array
    {
        $sql = 'SELECT * FROM traboina_besoin_restant WHERE produit_id = ? ORDER BY besoin_restant DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$produitId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer tous les besoins non satisfaits de toutes les villes
     * Triés par priorité (besoin restant le plus élevé d'abord)
     */
    public function getAllBesoinsNonSatisfaits(): array
    {
        $sql = '
            SELECT 
                br.*,
                p.nom AS produit_nom
            FROM traboina_besoin_restant br
            INNER JOIN traboina_produits p ON br.produit_id = p.id
            ORDER BY br.besoin_restant DESC, br.ville_nom ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

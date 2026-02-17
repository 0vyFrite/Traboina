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
                d.montant,
                d.date_don,
                p.nom AS produit_nom,
                p.type AS produit_type,
                p.prix_unitaire
            FROM traboina_dons d
            LEFT JOIN traboina_produits p ON d.produit_id = p.id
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
                d.date_don,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_dons d
            LEFT JOIN traboina_produits p ON d.produit_id = p.id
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

    /**
     * Ajouter un don financier (sans produit)
     */
    public function addFinancier(float $montant, string $dateDon): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_dons (produit_id, quantite, montant, date_don) VALUES (NULL, 0, ?, ?)'
        );
        return $stmt->execute([$montant, $dateDon]);
    }

    /**
     * Ajouter une dépense (don financier négatif)
     */
    public function addDepense(float $montant, string $dateDon, string $description = ''): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_dons (produit_id, quantite, montant, date_don) VALUES (NULL, 0, ?, ?)'
        );
        return $stmt->execute([-$montant, $dateDon]); // Montant négatif pour déduire du solde
    }

    /**
     * Récupérer seulement les dons de produits (exclut les dons financiers)
     * Triés par ordre chronologique
     */
    public function getDonsProduits(): array
    {
        $sql = '
            SELECT 
                d.id,
                d.produit_id,
                d.quantite,
                d.date_don,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_dons d
            INNER JOIN traboina_produits p ON d.produit_id = p.id
            WHERE d.produit_id IS NOT NULL AND d.quantite > 0
            ORDER BY d.date_don ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

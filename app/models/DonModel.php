<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * DonModel - Gère les dons reçus
 * 
 * Un don est une quantité d'un produit reçue à une date donnée.
 * Les dons sont traités par ordre chronologique lors du dispatch.
 */
class DonModel
{
    /** @var PdoWrapper Connexion PDO */
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer tous les dons avec le nom du produit
     * 
     * @return array Liste de tous les dons
     */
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
            FROM dons d
            JOIN produits p ON d.produit_id = p.id
            ORDER BY d.date_don DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer tous les dons par ordre chronologique (pour le dispatch)
     * 
     * @return array Dons triés par date croissante
     */
    public function getAllChronologique(): array
    {
        $sql = '
            SELECT 
                d.id,
                d.produit_id,
                d.quantite,
                d.date_don
            FROM dons d
            ORDER BY d.date_don ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter un nouveau don
     * 
     * @param int    $produitId ID du produit donné
     * @param int    $quantite  Quantité donnée
     * @param string $dateDon   Date du don (format YYYY-MM-DD HH:MM:SS)
     * @return bool Succès de l'insertion
     */
    public function add(int $produitId, int $quantite, string $dateDon): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO dons (produit_id, quantite, date_don) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$produitId, $quantite, $dateDon]);
    }
}

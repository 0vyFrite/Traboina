<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * BesoinModel - Gère les besoins par ville
 * 
 * Un besoin lie une ville à un produit avec une quantité.
 * Exemple : "Antananarivo a besoin de 100 couvertures"
 */
class BesoinModel
{
    /** @var PdoWrapper Connexion PDO */
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer tous les besoins avec les noms de ville et produit
     * 
     * Utilise des JOIN pour afficher des données lisibles
     * au lieu de simples IDs.
     * 
     * @return array Liste des besoins enrichis
     */
    public function getAll(): array
    {
        $sql = '
            SELECT 
                b.id,
                b.ville_id,
                b.produit_id,
                b.quantite,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM besoins b
            JOIN villes v ON b.ville_id = v.id
            JOIN produits p ON b.produit_id = p.id
            ORDER BY v.nom ASC, p.nom ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les besoins pour une ville spécifique
     * 
     * @param int $villeId Identifiant de la ville
     * @return array Besoins de la ville
     */
    public function getByVille(int $villeId): array
    {
        $sql = '
            SELECT 
                b.id,
                b.quantite,
                p.nom AS produit_nom,
                p.type AS produit_type,
                p.prix_unitaire
            FROM besoins b
            JOIN produits p ON b.produit_id = p.id
            WHERE b.ville_id = ?
            ORDER BY p.nom ASC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$villeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter un besoin pour une ville
     * 
     * @param int $villeId   ID de la ville
     * @param int $produitId ID du produit
     * @param int $quantite  Quantité nécessaire
     * @return bool Succès de l'insertion
     */
    public function add(int $villeId, int $produitId, int $quantite): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO besoins (ville_id, produit_id, quantite) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$villeId, $produitId, $quantite]);
    }

    /**
     * Récupérer les besoins non satisfaits pour un produit donné
     * 
     * Calcule le besoin restant = besoin initial - ce qui a déjà été distribué
     * C'est la requête clé pour l'algorithme de dispatch.
     * 
     * @param int $produitId ID du produit
     * @return array Villes avec besoin restant > 0
     */
    public function getBesoinsNonSatisfaits(int $produitId): array
    {
        $sql = '
            SELECT 
                b.id AS besoin_id,
                b.ville_id,
                b.quantite AS besoin_total,
                v.nom AS ville_nom,
                COALESCE(SUM(d.quantite_attribuee), 0) AS deja_distribue,
                (b.quantite - COALESCE(SUM(d.quantite_attribuee), 0)) AS besoin_restant
            FROM besoins b
            JOIN villes v ON b.ville_id = v.id
            LEFT JOIN distributions d ON d.ville_id = b.ville_id 
                AND d.don_id IN (SELECT dons.id FROM dons WHERE dons.produit_id = b.produit_id)
            WHERE b.produit_id = ?
            GROUP BY b.id, b.ville_id, b.quantite, v.nom
            HAVING besoin_restant > 0
            ORDER BY besoin_restant DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$produitId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

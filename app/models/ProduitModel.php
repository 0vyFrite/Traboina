<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * ProduitModel - Gère les opérations CRUD pour les produits
 * 
 * Un produit peut être de type :
 * - 'nature'   : nourriture, vêtements, etc.
 * - 'materiel' : outils, tentes, etc.
 * - 'argent'   : dons financiers
 */
class ProduitModel
{
    /** @var PdoWrapper Connexion PDO */
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer tous les produits
     * 
     * @return array Liste de tous les produits
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM produits ORDER BY nom ASC');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un produit par son ID
     * 
     * @param int $id Identifiant du produit
     * @return array|false Les données du produit ou false
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM produits WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter un nouveau produit
     * 
     * @param string $nom           Nom du produit
     * @param string $type          Type : 'nature', 'materiel' ou 'argent'
     * @param float  $prix_unitaire Prix unitaire du produit
     * @return bool Succès de l'insertion
     */
    public function add(string $nom, string $type, float $prix_unitaire): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produits (nom, type, prix_unitaire) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$nom, $type, $prix_unitaire]);
    }
}

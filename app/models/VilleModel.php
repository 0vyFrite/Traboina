<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * VilleModel - Gère les opérations CRUD pour les villes
 * 
 * Chaque ville représente une localité sinistrée
 * qui a des besoins en produits.
 */
class VilleModel
{
    /** @var PdoWrapper Connexion PDO à la base de données */
    protected PdoWrapper $db;

    /**
     * Constructeur - reçoit la connexion PDO via injection
     */
    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer toutes les villes
     * 
     * @return array Liste de toutes les villes
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM villes ORDER BY nom ASC');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer une ville par son ID
     * 
     * @param int $id Identifiant de la ville
     * @return array|false Les données de la ville ou false
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM villes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter une nouvelle ville
     * 
     * @param string $nom    Nom de la ville
     * @param string $region Région de la ville
     * @return bool Succès de l'insertion
     */
    public function add(string $nom, string $region): bool
    {
        $stmt = $this->db->prepare('INSERT INTO villes (nom, region) VALUES (?, ?)');
        return $stmt->execute([$nom, $region]);
    }
}

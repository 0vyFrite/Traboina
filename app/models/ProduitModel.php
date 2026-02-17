<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class ProduitModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM traboina_produits ORDER BY nom ASC');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM traboina_produits WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function add(string $nom, string $type, float $prix_unitaire): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_produits (nom, type, prix_unitaire) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$nom, $type, $prix_unitaire]);
    }
}

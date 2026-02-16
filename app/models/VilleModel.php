<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class VilleModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM traboina_villes ORDER BY nom ASC');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM traboina_villes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function add(string $nom, string $region): bool
    {
        $stmt = $this->db->prepare('INSERT INTO traboina_villes (nom, region) VALUES (?, ?)');
        return $stmt->execute([$nom, $region]);
    }
}

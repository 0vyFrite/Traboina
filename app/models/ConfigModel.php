<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * ConfigModel - Gestion de la configuration système
 * 
 * Permet de gérer les paramètres configurables comme le frais d'achat
 */
class ConfigModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer une valeur de configuration
     */
    public function get(string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare(
            'SELECT config_value FROM traboina_config WHERE config_key = ?'
        );
        $stmt->execute([$key]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ? $result['config_value'] : $default;
    }

    /**
     * Définir une valeur de configuration
     */
    public function set(string $key, string $value, string $description = ''): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_config (config_key, config_value, description) 
             VALUES (?, ?, ?) 
             ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)'
        );
        return $stmt->execute([$key, $value, $description]);
    }

    /**
     * Récupérer toutes les configurations
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM traboina_config ORDER BY config_key ASC');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer le pourcentage de frais d'achat
     */
    public function getFraisAchatPourcentage(): float
    {
        return (float) $this->get('frais_achat_pourcentage', '10');
    }

    /**
     * Définir le pourcentage de frais d'achat
     */
    public function setFraisAchatPourcentage(float $pourcentage): bool
    {
        return $this->set(
            'frais_achat_pourcentage', 
            (string) $pourcentage, 
            'Pourcentage de frais d\'achat appliqué aux achats via dons financiers'
        );
    }

    /**
     * Calculer le montant total avec frais
     */
    public function calculerMontantAvecFrais(float $montantBase): array
    {
        $fraisPourcentage = $this->getFraisAchatPourcentage();
        $frais = $montantBase * ($fraisPourcentage / 100);
        $total = $montantBase + $frais;

        return [
            'montant_base' => $montantBase,
            'frais_pourcentage' => $fraisPourcentage,
            'frais_montant' => $frais,
            'montant_total' => $total
        ];
    }
}

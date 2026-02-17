<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

/**
 * AchatModel - Gestion des achats via dons financiers
 * 
 * Permet d'acheter des produits (nature/matériel) avec les dons en argent
 * selon les prix unitaires définis. Un frais d'achat configurable est appliqué.
 */
class AchatModel
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Récupérer tous les achats avec détails
     */
    public function getAll(): array
    {
        $sql = '
            SELECT 
                a.id,
                a.ville_id,
                a.produit_id,
                a.quantite,
                a.prix_unitaire,
                a.frais_pourcentage,
                a.montant_total,
                a.date_achat,
                a.is_simulation,
                a.is_validated,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_achats a
            JOIN traboina_villes v ON a.ville_id = v.id
            JOIN traboina_produits p ON a.produit_id = p.id
            ORDER BY a.date_achat DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les achats filtrés par ville
     */
    public function getByVille(int $villeId): array
    {
        $sql = '
            SELECT 
                a.id,
                a.ville_id,
                a.produit_id,
                a.quantite,
                a.prix_unitaire,
                a.frais_pourcentage,
                a.montant_total,
                a.date_achat,
                a.is_simulation,
                a.is_validated,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_achats a
            JOIN traboina_villes v ON a.ville_id = v.id
            JOIN traboina_produits p ON a.produit_id = p.id
            WHERE a.ville_id = ?
            ORDER BY a.date_achat DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$villeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les achats validés uniquement
     */
    public function getValidated(): array
    {
        $sql = '
            SELECT 
                a.id,
                a.ville_id,
                a.produit_id,
                a.quantite,
                a.prix_unitaire,
                a.frais_pourcentage,
                a.montant_total,
                a.date_achat,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_achats a
            JOIN traboina_villes v ON a.ville_id = v.id
            JOIN traboina_produits p ON a.produit_id = p.id
            WHERE a.is_validated = TRUE
            ORDER BY a.date_achat DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les simulations en cours (non validées)
     */
    public function getSimulations(): array
    {
        $sql = '
            SELECT 
                a.id,
                a.ville_id,
                a.produit_id,
                a.quantite,
                a.prix_unitaire,
                a.frais_pourcentage,
                a.montant_total,
                a.date_achat,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type
            FROM traboina_achats a
            JOIN traboina_villes v ON a.ville_id = v.id
            JOIN traboina_produits p ON a.produit_id = p.id
            WHERE a.is_simulation = TRUE AND a.is_validated = FALSE
            ORDER BY a.date_achat DESC
        ';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Créer un achat (simulation ou direct)
     */
    public function add(
        int $villeId,
        int $produitId,
        int $quantite,
        float $prixUnitaire,
        float $fraisPourcentage,
        float $montantTotal,
        string $dateAchat,
        bool $isSimulation = false,
        bool $isValidated = false
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO traboina_achats 
            (ville_id, produit_id, quantite, prix_unitaire, frais_pourcentage, montant_total, date_achat, is_simulation, is_validated) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $villeId,
            $produitId,
            $quantite,
            $prixUnitaire,
            $fraisPourcentage,
            $montantTotal,
            $dateAchat,
            $isSimulation ? 1 : 0,
            $isValidated ? 1 : 0
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Valider une simulation (transformer en achat réel)
     */
    public function validateSimulation(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE traboina_achats SET is_validated = TRUE, is_simulation = FALSE WHERE id = ?'
        );
        return $stmt->execute([$id]);
    }

    /**
     * Valider toutes les simulations en cours
     */
    public function validateAllSimulations(): int
    {
        $stmt = $this->db->prepare(
            'UPDATE traboina_achats SET is_validated = TRUE, is_simulation = FALSE 
             WHERE is_simulation = TRUE AND is_validated = FALSE'
        );
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * Supprimer toutes les simulations non validées
     */
    public function clearSimulations(): int
    {
        $stmt = $this->db->prepare(
            'DELETE FROM traboina_achats WHERE is_simulation = TRUE AND is_validated = FALSE'
        );
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * Supprimer une simulation spécifique
     */
    public function deleteSimulation(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM traboina_achats WHERE id = ? AND is_simulation = TRUE AND is_validated = FALSE'
        );
        return $stmt->execute([$id]);
    }

    /**
     * Récupérer le solde financier disponible
     */
    public function getSoldeFinancier(): array
    {
        // Total des dons financiers
        $stmtDons = $this->db->prepare(
            'SELECT COALESCE(SUM(montant), 0) AS total FROM traboina_dons WHERE produit_id IS NULL'
        );
        $stmtDons->execute();
        $totalDons = (float) $stmtDons->fetch(\PDO::FETCH_ASSOC)['total'];

        // Total des achats validés
        $stmtAchats = $this->db->prepare(
            'SELECT COALESCE(SUM(montant_total), 0) AS total FROM traboina_achats WHERE is_validated = TRUE'
        );
        $stmtAchats->execute();
        $totalAchats = (float) $stmtAchats->fetch(\PDO::FETCH_ASSOC)['total'];

        // Total des simulations en cours
        $stmtSimulations = $this->db->prepare(
            'SELECT COALESCE(SUM(montant_total), 0) AS total FROM traboina_achats WHERE is_simulation = TRUE AND is_validated = FALSE'
        );
        $stmtSimulations->execute();
        $totalSimulations = (float) $stmtSimulations->fetch(\PDO::FETCH_ASSOC)['total'];

        return [
            'total_dons_financiers' => $totalDons,
            'total_achats_valides' => $totalAchats,
            'total_simulations' => $totalSimulations,
            'solde_disponible' => $totalDons - $totalAchats,
            'solde_apres_simulations' => $totalDons - $totalAchats - $totalSimulations
        ];
    }

    /**
     * Récupérer les besoins restants (en nature et matériel uniquement) pour les achats
     * Exclut les besoins déjà satisfaits par les dons directs ou les achats validés
     */
    public function getBesoinsRestantsPourAchat(?int $villeId = null): array
    {
        $params = [];
        $whereVille = '';
        
        if ($villeId !== null) {
            $whereVille = ' AND b.ville_id = ?';
            $params[] = $villeId;
        }

        $sql = "
            SELECT 
                b.id AS besoin_id,
                b.produit_id,
                b.ville_id,
                b.quantite AS besoin_total,
                v.nom AS ville_nom,
                v.region AS ville_region,
                p.nom AS produit_nom,
                p.type AS produit_type,
                p.prix_unitaire,
                COALESCE(dist_total.deja_distribue, 0) AS deja_distribue,
                COALESCE(achat_total.deja_achete, 0) AS deja_achete,
                (b.quantite - COALESCE(dist_total.deja_distribue, 0) - COALESCE(achat_total.deja_achete, 0)) AS besoin_restant
            FROM traboina_besoins b
            JOIN traboina_villes v ON b.ville_id = v.id
            JOIN traboina_produits p ON b.produit_id = p.id
            LEFT JOIN (
                SELECT 
                    dist.ville_id,
                    don.produit_id,
                    SUM(dist.quantite_attribuee) AS deja_distribue
                FROM traboina_distributions dist
                JOIN traboina_dons don ON dist.don_id = don.id
                GROUP BY dist.ville_id, don.produit_id
            ) dist_total ON dist_total.ville_id = b.ville_id AND dist_total.produit_id = b.produit_id
            LEFT JOIN (
                SELECT 
                    ville_id,
                    produit_id,
                    SUM(quantite) AS deja_achete
                FROM traboina_achats
                WHERE is_validated = TRUE
                GROUP BY ville_id, produit_id
            ) achat_total ON achat_total.ville_id = b.ville_id AND achat_total.produit_id = b.produit_id
            WHERE p.type IN ('nature', 'materiel')
            {$whereVille}
            HAVING besoin_restant > 0
            ORDER BY v.nom ASC, p.nom ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Vérifier si un produit est déjà disponible dans les dons restants (non distribués)
     * Retourne la quantité disponible dans les dons directs
     */
    public function getDonRestantPourProduit(int $produitId): int
    {
        $sql = "
            SELECT 
                COALESCE(SUM(d.quantite), 0) - COALESCE(SUM(dist.total_distribue), 0) AS don_restant
            FROM traboina_dons d
            LEFT JOIN (
                SELECT don_id, SUM(quantite_attribuee) AS total_distribue
                FROM traboina_distributions
                GROUP BY don_id
            ) dist ON dist.don_id = d.id
            WHERE d.produit_id = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$produitId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return max(0, (int) ($result['don_restant'] ?? 0));
    }

    /**
     * Récupérer le récapitulatif global
     */
    public function getRecapitulatif(): array
    {
        // Total des besoins en montant (quantité × prix unitaire)
        $stmtBesoins = $this->db->prepare("
            SELECT 
                COALESCE(SUM(b.quantite * p.prix_unitaire), 0) AS total_besoins_montant,
                COALESCE(SUM(b.quantite), 0) AS total_besoins_quantite
            FROM traboina_besoins b
            JOIN traboina_produits p ON b.produit_id = p.id
        ");
        $stmtBesoins->execute();
        $besoins = $stmtBesoins->fetch(\PDO::FETCH_ASSOC);

        // Total satisfait par distributions (quantité × prix unitaire)
        $stmtDistributions = $this->db->prepare("
            SELECT 
                COALESCE(SUM(dist.quantite_attribuee * p.prix_unitaire), 0) AS total_distribue_montant,
                COALESCE(SUM(dist.quantite_attribuee), 0) AS total_distribue_quantite
            FROM traboina_distributions dist
            JOIN traboina_dons d ON dist.don_id = d.id
            JOIN traboina_produits p ON d.produit_id = p.id
        ");
        $stmtDistributions->execute();
        $distributions = $stmtDistributions->fetch(\PDO::FETCH_ASSOC);

        // Total satisfait par achats validés
        $stmtAchats = $this->db->prepare("
            SELECT 
                COALESCE(SUM(a.quantite * a.prix_unitaire), 0) AS total_achete_montant,
                COALESCE(SUM(a.quantite), 0) AS total_achete_quantite,
                COALESCE(SUM(a.montant_total), 0) AS total_achete_avec_frais
            FROM traboina_achats a
            WHERE a.is_validated = TRUE
        ");
        $stmtAchats->execute();
        $achats = $stmtAchats->fetch(\PDO::FETCH_ASSOC);

        $totalSatisfaitMontant = (float) $distributions['total_distribue_montant'] + (float) $achats['total_achete_montant'];
        $totalSatisfaitQuantite = (int) $distributions['total_distribue_quantite'] + (int) $achats['total_achete_quantite'];

        return [
            'total_besoins_montant' => (float) $besoins['total_besoins_montant'],
            'total_besoins_quantite' => (int) $besoins['total_besoins_quantite'],
            'total_satisfait_montant' => $totalSatisfaitMontant,
            'total_satisfait_quantite' => $totalSatisfaitQuantite,
            'total_restant_montant' => (float) $besoins['total_besoins_montant'] - $totalSatisfaitMontant,
            'total_restant_quantite' => (int) $besoins['total_besoins_quantite'] - $totalSatisfaitQuantite,
            'total_distribue_montant' => (float) $distributions['total_distribue_montant'],
            'total_distribue_quantite' => (int) $distributions['total_distribue_quantite'],
            'total_achete_montant' => (float) $achats['total_achete_montant'],
            'total_achete_quantite' => (int) $achats['total_achete_quantite'],
            'total_achete_avec_frais' => (float) $achats['total_achete_avec_frais']
        ];
    }
}

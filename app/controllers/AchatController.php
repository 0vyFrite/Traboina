<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AchatModel;
use app\models\ConfigModel;
use app\models\VilleModel;
use app\models\ProduitModel;
use app\models\DonModel;
use flight\Engine;

/**
 * AchatController - Gestion des achats via dons financiers
 * 
 * Fonctionnalités :
 * - Afficher les besoins restants pour achat
 * - Créer des simulations d'achat
 * - Valider les achats
 * - Filtrer par ville
 */
class AchatController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Afficher la page des achats
     * 
     * GET /achats
     */
    public function index(): void
    {
        $produitModel = new ProduitModel($this->app->db());
        $configModel = new ConfigModel($this->app->db());

        // Récupérer les données
        $produits = $produitModel->getAll();
        $soldeFinancier = $this->getSoldeFinancierSimple();
        $fraisPourcentage = $configModel->getFraisAchatPourcentage();
        $donsProduits = $this->getStockProduitsDisponibles();

        // Messages d'erreur ou de succès
        $error = $_GET['error'] ?? null;
        $success = $_GET['success'] ?? null;

        // Rendre la vue
        $this->app->render('achats', [
            'produits' => $produits,
            'solde_financier' => $soldeFinancier,
            'frais_pourcentage' => $fraisPourcentage,
            'dons_produits' => $donsProduits,
            'error' => $error,
            'success' => $success
        ], 'content');
        $this->app->render('layout', ['title' => 'Achats via dons financiers']);
    }

    /**
     * Acheter un produit avec les dons financiers
     * 
     * POST /achats/buy
     */
    public function buy(): void
    {
        $produitId = (int) ($this->app->request()->data->produit_id ?? 0);
        $quantite = (int) ($this->app->request()->data->quantite ?? 0);
        $fraisPourcentage = (float) ($this->app->request()->data->frais_pourcentage ?? 0);

        // Validations de base
        if ($produitId <= 0) {
            $this->app->redirect('/achats?error=Veuillez sélectionner un produit');
            return;
        }

        if ($quantite <= 0) {
            $this->app->redirect('/achats?error=La quantité doit être supérieure à zéro');
            return;
        }

        if ($fraisPourcentage < 0 || $fraisPourcentage > 100) {
            $this->app->redirect('/achats?error=Le pourcentage de frais doit être entre 0 et 100%');
            return;
        }

        $produitModel = new ProduitModel($this->app->db());
        $donModel = new DonModel($this->app->db());
        
        // Vérifier que le produit existe
        $produit = $produitModel->getById($produitId);
        if (!$produit) {
            $this->app->redirect('/achats?error=Produit introuvable');
            return;
        }

        // Vérifier qu'on n'a pas déjà ce produit en stock
        if ($this->hasStockProduit($produitId)) {
            $this->app->redirect('/achats?error=Ce produit est déjà disponible en stock. Impossible d\'acheter.');
            return;
        }

        // Calculer le coût total avec frais
        $prixUnitaire = (float) $produit['prix_unitaire'];
        $montantBase = $prixUnitaire * $quantite;
        $fraisMontant = $montantBase * ($fraisPourcentage / 100);
        $coutTotal = $montantBase + $fraisMontant;

        // Vérifier qu'on a assez d'argent
        $soldeDisponible = $this->getSoldeFinancierSimple();
        if ($coutTotal > $soldeDisponible) {
            $this->app->redirect('/achats?error=Fonds insuffisants. Coût: ' . number_format($coutTotal, 0, ',', ' ') . ' Ar, Disponible: ' . number_format($soldeDisponible, 0, ',', ' ') . ' Ar');
            return;
        }

        // Effectuer l'achat : créer un nouveau "don" de produit
        $dateMaintenant = date('Y-m-d H:i:s');
        $success = $donModel->add($produitId, $quantite, $dateMaintenant);
        
        if ($success) {
            // Noter la dépense (créer un don financier négatif pour déduire du solde) 
            $donModel->addDepense($coutTotal, $dateMaintenant, 'Achat de ' . $produit['nom']);
            
            $message = 'Achat réussi ! ' . $quantite . ' unités de ' . $produit['nom'] . ' ajoutées au stock.';
            if ($fraisMontant > 0) {
                $message .= ' (Coût: ' . number_format($montantBase, 0, ',', ' ') . ' Ar + frais: ' . number_format($fraisMontant, 0, ',', ' ') . ' Ar)';
            }
            $this->app->redirect('/achats?success=' . urlencode($message));
        } else {
            $this->app->redirect('/achats?error=Erreur lors de l\'achat');
        }
    }

    /**
     * Vérifier s'il y a déjà du stock pour un produit donné (pas encore dispatché)
     */
    private function hasStockProduit(int $produitId): bool
    {
        $stmt = $this->app->db()->prepare('
            SELECT (SUM(d.quantite) - COALESCE(SUM(dist.quantite_attribuee), 0)) as stock_disponible
            FROM traboina_dons d
            LEFT JOIN traboina_distributions dist ON d.id = dist.don_id
            WHERE d.produit_id = ?
            GROUP BY d.produit_id
        ');
        $stmt->execute([$produitId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result && ($result['stock_disponible'] ?? 0) > 0;
    }

    /**
     * Obtenir le solde financier disponible (simple)
     */
    private function getSoldeFinancierSimple(): float
    {
        $stmt = $this->app->db()->prepare('
            SELECT COALESCE(SUM(montant), 0) as total
            FROM traboina_dons 
            WHERE produit_id IS NULL AND montant IS NOT NULL
        ');
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Obtenir les produits qui ont déjà du stock disponible (pas encore dispatchés)
     */
    private function getStockProduitsDisponibles(): array
    {
        $stmt = $this->app->db()->prepare('
            SELECT 
                p.id,
                p.nom,
                p.type,
                (SUM(d.quantite) - COALESCE(SUM(dist.quantite_attribuee), 0)) as stock_disponible
            FROM traboina_produits p
            INNER JOIN traboina_dons d ON p.id = d.produit_id
            LEFT JOIN traboina_distributions dist ON d.id = dist.don_id
            WHERE d.produit_id IS NOT NULL
            GROUP BY p.id, p.nom, p.type
            HAVING stock_disponible > 0
            ORDER BY p.nom
        ');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Valider toutes les simulations
     * 
     * POST /achats/valider
     */
    public function validerTout(): void
    {
        $achatModel = new AchatModel($this->app->db());

        // Vérifier le solde final
        $solde = $achatModel->getSoldeFinancier();
        if ($solde['solde_apres_simulations'] < 0) {
            $this->app->redirect('/achats?error=Solde insuffisant pour valider toutes les simulations');
            return;
        }

        $nbValidees = $achatModel->validateAllSimulations();

        if ($nbValidees > 0) {
            $this->app->redirect('/achats?success=' . $nbValidees . ' achat(s) validé(s) avec succès');
        } else {
            $this->app->redirect('/achats?info=Aucune simulation à valider');
        }
    }

    /**
     * Valider une simulation spécifique
     * 
     * POST /achats/valider/@id
     */
    public function validerUn(int $id): void
    {
        $achatModel = new AchatModel($this->app->db());
        $achatModel->validateSimulation($id);
        $this->app->redirect('/achats?success=Achat validé');
    }

    /**
     * Annuler toutes les simulations
     * 
     * POST /achats/annuler
     */
    public function annulerTout(): void
    {
        $achatModel = new AchatModel($this->app->db());
        $nbSupprimees = $achatModel->clearSimulations();

        if ($nbSupprimees > 0) {
            $this->app->redirect('/achats?info=' . $nbSupprimees . ' simulation(s) annulée(s)');
        } else {
            $this->app->redirect('/achats?info=Aucune simulation à annuler');
        }
    }

    /**
     * Annuler une simulation spécifique
     * 
     * POST /achats/annuler/@id
     */
    public function annulerUn(int $id): void
    {
        $achatModel = new AchatModel($this->app->db());
        $achatModel->deleteSimulation($id);
        $this->app->redirect('/achats?info=Simulation annulée');
    }

    /**
     * Mettre à jour le pourcentage de frais
     * 
     * POST /achats/config
     */
    public function updateConfig(): void
    {
        $frais = (float) ($this->app->request()->data->frais_pourcentage ?? 10);

        if ($frais < 0 || $frais > 100) {
            $this->app->redirect('/achats?error=Le pourcentage doit être entre 0 et 100');
            return;
        }

        $configModel = new ConfigModel($this->app->db());
        $configModel->setFraisAchatPourcentage($frais);

        $this->app->redirect('/achats?success=Frais d\'achat mis à jour: ' . $frais . '%');
    }

    /**
     * API JSON pour le récapitulatif (AJAX)
     * 
     * GET /api/recapitulatif
     */
    public function apiRecapitulatif(): void
    {
        $achatModel = new AchatModel($this->app->db());
        $recap = $achatModel->getRecapitulatif();
        $solde = $achatModel->getSoldeFinancier();

        $this->app->json([
            'success' => true,
            'data' => [
                'recap' => $recap,
                'solde' => $solde
            ]
        ]);
    }

    /**
     * API JSON pour les simulations
     * 
     * GET /api/simulations
     */
    public function apiSimulations(): void
    {
        $achatModel = new AchatModel($this->app->db());
        $simulations = $achatModel->getSimulations();
        $solde = $achatModel->getSoldeFinancier();

        $this->app->json([
            'success' => true,
            'data' => [
                'simulations' => $simulations,
                'solde' => $solde
            ]
        ]);
    }
}

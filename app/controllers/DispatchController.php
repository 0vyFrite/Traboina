<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\BesoinModel;
use app\models\DonModel;
use app\models\DistributionModel;
use flight\Engine;

/**
 * DispatchController - Logique principale de distribution des dons
 * 
 * L'algorithme de dispatch :
 * 1. Parcourt les dons par ordre chronologique (date_don ASC)
 * 2. Pour chaque don, cherche les villes ayant encore un besoin pour ce produit
 * 3. Distribue la quantité disponible aux villes proportionnellement
 * 4. Insère une ligne dans la table distributions
 * 5. Ne supprime JAMAIS l'historique
 */
class DispatchController
{
    /** @var Engine Instance Flight */
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Exécuter l'algorithme de dispatch
     * 
     * POST /dispatch/run
     * 
     * ALGORITHME :
     * - Pour chaque don (ordre chronologique) :
     *     1. Calculer quantité_restante = quantité du don - déjà distribué
     *     2. Chercher les villes ayant un besoin non satisfait pour ce produit
     *     3. Pour chaque ville :
     *         - besoin_restant = besoin initial - déjà distribué
     *         - quantité_attribuée = MIN(quantité_restante, besoin_restant)
     *         - Insérer dans distributions
     *         - Diminuer quantité_restante
     *         - Arrêter si quantité_restante = 0
     */
    public function runDispatch(): void
    {
        $donModel          = new DonModel($this->app->db());
        $besoinModel       = new BesoinModel($this->app->db());
        $distributionModel = new DistributionModel($this->app->db());

        // Récupérer tous les dons par ordre chronologique
        $dons = $donModel->getAllChronologique();

        // Date du dispatch = maintenant
        $dateDispatch = date('Y-m-d H:i:s');

        // Compteur de distributions créées
        $nbDistributions = 0;

        // ===== BOUCLE PRINCIPALE : traiter chaque don =====
        foreach ($dons as $don) {

            // Calculer combien de ce don a déjà été distribué
            $dejaDistribue = $distributionModel->getTotalDistribueParDon((int) $don['id']);

            // Quantité restante de ce don à distribuer
            $quantiteRestante = (int) $don['quantite'] - $dejaDistribue;

            // Si tout a déjà été distribué, passer au don suivant
            if ($quantiteRestante <= 0) {
                continue;
            }

            // Chercher les villes ayant encore un besoin pour ce produit
            $besoinsNonSatisfaits = $besoinModel->getBesoinsNonSatisfaits((int) $don['produit_id']);

            // ===== BOUCLE SECONDAIRE : distribuer aux villes =====
            foreach ($besoinsNonSatisfaits as $besoin) {

                // Si plus rien à distribuer, arrêter
                if ($quantiteRestante <= 0) {
                    break;
                }

                // Calculer la quantité à attribuer à cette ville
                // = le minimum entre ce qui reste du don et le besoin de la ville
                $besoinRestant     = (int) $besoin['besoin_restant'];
                $quantiteAttribuee = min($quantiteRestante, $besoinRestant);

                // Insérer la distribution dans la base
                $distributionModel->add(
                    (int) $don['id'],
                    (int) $besoin['ville_id'],
                    $quantiteAttribuee,
                    $dateDispatch
                );

                // Diminuer la quantité restante du don
                $quantiteRestante -= $quantiteAttribuee;
                $nbDistributions++;
            }
        }

        // Rediriger vers le dashboard avec un message
        if ($nbDistributions > 0) {
            $this->app->redirect('/dashboard?success=' . $nbDistributions . ' distribution(s) effectuée(s)');
        } else {
            $this->app->redirect('/dashboard?info=Aucune nouvelle distribution à effectuer');
        }
    }

    /**
     * Simuler l'algorithme de dispatch sans l'appliquer
     * 
     * POST /dispatch/simulate
     * 
     * Simulation basée sur l'ordre des demandes (besoins) des villes
     * Exclut les dons financiers - ne traite que les dons de produits
     */
    public function simulateDispatch(): void
    {
        $donModel          = new DonModel($this->app->db());
        $besoinModel       = new BesoinModel($this->app->db());
        $distributionModel = new DistributionModel($this->app->db());

        // Récupérer seulement les dons de produits (exclut les dons financiers)
        $donsProduits = $donModel->getDonsProduits();
        
        // Récupérer tous les besoins non satisfaits, triés par ordre de priorité
        $tousLesBesoins = $besoinModel->getAllBesoinsNonSatisfaits();

        // Date du dispatch simulé = maintenant
        $dateDispatch = date('Y-m-d H:i:s');

        // Résultats de simulation organisés par ville
        $simulationParVille = [];
        $totalDistributions = 0;
        $totalQuantiteDistribuee = 0;
        
        // Index des dons disponibles avec leurs quantités restantes
        $donsDisponibles = [];
        foreach ($donsProduits as $don) {
            $dejaDistribue = $distributionModel->getTotalDistribueParDon((int) $don['id']);
            $quantiteRestante = (int) $don['quantite'] - $dejaDistribue;
            
            if ($quantiteRestante > 0) {
                $donsDisponibles[] = [
                    'don_id' => $don['id'],
                    'produit_id' => $don['produit_id'],
                    'produit_nom' => $don['produit_nom'],
                    'quantite_restante' => $quantiteRestante,
                    'date_don' => $don['date_don']
                ];
            }
        }

        // ===== BOUCLE PRINCIPALE : traiter chaque besoin par ordre de priorité =====
        foreach ($tousLesBesoins as $besoin) {
            $villeId = $besoin['ville_id'];
            $villeNom = $besoin['ville_nom'];
            $produitId = $besoin['produit_id'];
            $produitNom = $besoin['produit_nom'];
            $besoinRestant = (int) $besoin['besoin_restant'];
            
            // Initialiser la ville dans les résultats si pas encore fait
            if (!isset($simulationParVille[$villeNom])) {
                $simulationParVille[$villeNom] = [
                    'ville_nom' => $villeNom,
                    'attributions' => [],
                    'total_recu' => 0
                ];
            }
            
            $quantiteNecessaire = $besoinRestant;
            $attributionsPourCeBesoin = [];
            
            // Chercher dans les dons disponibles pour ce produit
            foreach ($donsDisponibles as &$don) {
                if ($don['produit_id'] == $produitId && $don['quantite_restante'] > 0 && $quantiteNecessaire > 0) {
                    $quantiteAttribuee = min($don['quantite_restante'], $quantiteNecessaire);
                    
                    $attributionsPourCeBesoin[] = [
                        'don_id' => $don['don_id'],
                        'quantite_attribuee' => $quantiteAttribuee,
                        'date_don' => $don['date_don']
                    ];
                    
                    // Mettre à jour les quantités
                    $don['quantite_restante'] -= $quantiteAttribuee;
                    $quantiteNecessaire -= $quantiteAttribuee;
                    $totalDistributions++;
                    $totalQuantiteDistribuee += $quantiteAttribuee;
                }
            }
            
            // Ajouter ce besoin aux résultats de la ville s'il y a des attributions
            if (!empty($attributionsPourCeBesoin)) {
                $totalAttribue = array_sum(array_column($attributionsPourCeBesoin, 'quantite_attribuee'));
                
                $simulationParVille[$villeNom]['attributions'][] = [
                    'produit_nom' => $produitNom,
                    'besoin_initial' => $besoinRestant,
                    'quantite_attribuee' => $totalAttribue,
                    'besoin_restant_apres' => max(0, $besoinRestant - $totalAttribue),
                    'dons_utilises' => $attributionsPourCeBesoin,
                    'satisfaction' => round(($totalAttribue / $besoinRestant) * 100, 1)
                ];
                
                $simulationParVille[$villeNom]['total_recu'] += $totalAttribue;
            }
        }
        
        // Supprimer les villes sans attribution
        $simulationParVille = array_filter($simulationParVille, function($ville) {
            return !empty($ville['attributions']);
        });

        // Afficher la page de simulation
        $this->app->render('dispatch_simulation', [
            'title' => 'Simulation du Dispatch',
            'simulation_par_ville' => $simulationParVille,
            'total_distributions' => $totalDistributions,
            'total_quantite_distribuee' => $totalQuantiteDistribuee,
            'date_simulation' => $dateDispatch
        ], 'content');
        
        // Rendre le layout
        $this->app->render('layout', ['title' => 'Simulation du Dispatch']);
    }
}

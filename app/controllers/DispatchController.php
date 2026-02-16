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
}

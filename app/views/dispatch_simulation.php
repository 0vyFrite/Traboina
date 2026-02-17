<!-- ========== PAGE DE SIMULATION DU DISPATCH ========== -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-1">🔍 Simulation du Dispatch</h2>
        <p class="text-muted mb-0">Aperçu des distributions qui seraient effectuées</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/dashboard" class="btn btn-outline-secondary">← Retour</a>
        <?php if (!empty($simulation_par_ville)): ?>
        <form action="/dispatch/run" method="POST" class="d-inline">
            <button type="submit" class="btn btn-success" 
                    onclick="return confirm('Confirmer et appliquer réellement le dispatch ? Cette action est définitive.')">
                ✅ Appliquer le Dispatch
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<!-- Résumé de simulation -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-primary h-100">
            <div class="stat-icon">📊</div>
            <div class="stat-value"><?= $total_distributions ?></div>
            <div class="stat-label">Distributions prévues</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-success h-100">
            <div class="stat-icon">�</div>
            <div class="stat-value"><?= number_format($total_quantite_distribuee, 0, ',', ' ') ?></div>
            <div class="stat-label">Unités à distribuer</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-info h-100">
            <div class="stat-icon">🏙️</div>
            <div class="stat-value"><?= count($simulation_par_ville) ?></div>
            <div class="stat-label">Villes bénéficiaires</div>
        </div>
    </div>
</div>

<?php if (empty($simulation_par_ville)): ?>
    <!-- Aucune distribution à effectuer -->
    <div class="card">
        <div class="card-body text-center py-5">
            <div class="empty-state">
                <div class="empty-state-icon">ℹ️</div>
                <h5 class="empty-state-title">Aucune distribution à effectuer</h5>
                <p class="empty-state-text">
                    Tous les dons disponibles ont déjà été distribués ou il n'y a pas de besoins correspondants.
                </p>
                <a href="/dashboard" class="btn btn-outline-primary">Retour au Dashboard</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Détail des distributions par ville -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">🏙️ Distributions simulées par ville</h5>
            <span class="badge bg-secondary"><?= count($simulation_par_ville) ?> ville(s) bénéficiaire(s)</span>
        </div>
        <div class="card-body p-0">
            <?php $indexVille = 0; ?>
            <?php foreach ($simulation_par_ville as $ville): ?>
                <div class="simulation-group">
                    <div class="simulation-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <span class="badge bg-info">🏙️</span>
                                <?= htmlspecialchars($ville['ville_nom']) ?>
                            </h6>
                            <div class="text-muted">
                                <small>Total reçu: <?= number_format($ville['total_recu'], 0, ',', ' ') ?> unités</small>
                                <span class="mx-1">•</span>
                                <small><?= count($ville['attributions']) ?> produit(s)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="simulation-details">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Produit demandé</th>
                                        <th class="text-end">Besoin initial</th>
                                        <th class="text-end">Quantité attribuée</th>
                                        <th class="text-end">Satisfaction</th>
                                        <th class="text-end">Dons utilisés</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ville['attributions'] as $attribution): ?>
                                    <?php 
                                        $satisfaction = $attribution['satisfaction'];
                                        $progressClass = $satisfaction >= 100 ? 'bg-success' : ($satisfaction >= 50 ? 'bg-warning' : 'bg-danger');
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($attribution['produit_nom']) ?></strong>
                                        </td>
                                        <td class="text-end text-muted">
                                            <?= number_format($attribution['besoin_initial'], 0, ',', ' ') ?>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-success">
                                                +<?= number_format($attribution['quantite_attribuee'], 0, ',', ' ') ?>
                                            </span>
                                            <?php if ($attribution['besoin_restant_apres'] > 0): ?>
                                                <br><small class="text-muted">Reste: <?= number_format($attribution['besoin_restant_apres'], 0, ',', ' ') ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end" style="width: 120px;">
                                            <div class="progress" style="height: 18px; font-size: 11px;">
                                                <div class="progress-bar <?= $progressClass ?>" 
                                                     role="progressbar" 
                                                     style="width: <?= min($satisfaction, 100) ?>%;">
                                                    <?= $satisfaction ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <small class="text-muted">
                                                <?= count($attribution['dons_utilises']) ?> don(s)
                                                <br>
                                                <?php foreach ($attribution['dons_utilises'] as $donUtilise): ?>
                                                    #<?= $donUtilise['don_id'] ?>: <?= $donUtilise['quantite_attribuee'] ?><br>
                                                <?php endforeach; ?>
                                            </small>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <?php if ($indexVille < count($simulation_par_ville) - 1): ?>
                    <hr class="simulation-separator">
                <?php endif; ?>
                <?php $indexVille++; ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Actions finales -->
    <div class="card mt-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="mb-1">�🇷 Résumé de la simulation</h6>
                    <p class="text-muted mb-0">
                        Le dispatch distribuera <strong><?= $total_quantite_distribuee ?> unités</strong> 
                        à <strong><?= count($simulation_par_ville) ?> ville(s)</strong> 
                        via <strong><?= $total_distributions ?> distributions</strong> individuelles.
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <form action="/dispatch/run" method="POST" class="d-inline">
                        <button type="submit" class="btn btn-success me-2" 
                                onclick="return confirm('⚠️ ATTENTION ⚠️\n\nCette action va créer <?= $total_distributions ?> nouvelles distributions dans la base de données.\n\nContinuer ?')">
                            ✅ Confirmer et Appliquer
                        </button>
                    </form>
                    <a href="/dashboard" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<style>
.simulation-group {
    border-bottom: 1px solid var(--border-light);
}

.simulation-group:last-child {
    border-bottom: none;
}

.simulation-header {
    padding: 1rem 1.5rem 0.5rem;
    background: var(--bg-light);
}

.simulation-details {
    padding: 0 1.5rem 1rem;
}

.simulation-separator {
    margin: 0;
    border-color: var(--border-light);
}

.stat-card {
    border: 1px solid var(--border-light);
    border-radius: var(--radius-lg);
    text-align: center;
    padding: 1.5rem;
    transition: all 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.stat-primary { border-left: 4px solid var(--color-primary); }
.stat-success { border-left: 4px solid var(--color-success); }
.stat-info { border-left: 4px solid var(--color-info); }

.stat-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 0.25rem;
}

.stat-label {
    color: var(--text-muted);
    font-size: 0.875rem;
    font-weight: 500;
}

.empty-state {
    padding: 2rem;
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state-title {
    color: var(--color-dark);
    margin-bottom: 0.5rem;
}

.empty-state-text {
    color: var(--text-muted);
    margin-bottom: 1.5rem;
}
</style>
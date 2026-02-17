<?php
// Page de détails d'une ville
// Variables attendues: $ville_id, $ville_nom, $besoins (array), $distributions (array)
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-1">🏙️ <?= htmlspecialchars($ville_nom) ?></h2>
        <p class="text-muted mb-0">Détails des besoins et distributions</p>
    </div>
    <a href="/dashboard" class="btn btn-outline-secondary">← Retour au dashboard</a>
</div>

<div class="row g-4">
    <!-- Besoins déclarés -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📋 Besoins déclarés</h5>
                <span class="badge bg-secondary"><?= count($besoins) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($besoins)): ?>
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-end">Besoin</th>
                            <th class="text-end">Reçu</th>
                            <th class="text-end">Restant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($besoins as $b): 
                            $pct = $b['besoin_quantite'] > 0 
                                ? min(100, round(($b['deja_recu'] / $b['besoin_quantite']) * 100)) 
                                : 0;
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($b['produit_nom']) ?></strong>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-<?= $pct >= 100 ? 'success' : ($pct >= 50 ? 'info' : 'warning') ?>" 
                                         style="width: <?= $pct ?>%"></div>
                                </div>
                            </td>
                            <td class="text-end"><?= (int)$b['besoin_quantite'] ?></td>
                            <td class="text-end">
                                <span class="badge bg-success"><?= (int)$b['deja_recu'] ?></span>
                            </td>
                            <td class="text-end">
                                <?php if ((int)$b['restant'] > 0): ?>
                                    <span class="badge bg-danger"><?= (int)$b['restant'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success">✅</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <p class="empty-state-text">Aucun besoin enregistré</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Distributions -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">🎁 Distributions reçues</h5>
                <span class="badge bg-secondary"><?= count($distributions) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($distributions)): ?>
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Produit</th>
                            <th class="text-end">Attribué</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($distributions as $d): ?>
                        <tr>
                            <td class="text-muted"><?= date('d/m/Y', strtotime($d['date_dispatch'])) ?></td>
                            <td><?= htmlspecialchars($d['produit_nom']) ?></td>
                            <td class="text-end">
                                <span class="badge bg-success"><?= (int)$d['quantite_attribuee'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🎁</div>
                    <p class="empty-state-text">Aucune distribution</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ========== TABLEAU DE BORD ========== -->
<h2 class="mb-4">📊 Tableau de bord — Situation des sinistrés</h2>

<!-- Bouton Dispatch -->
<div class="mb-3">
    <form action="/dispatch/run" method="POST" class="d-inline">
        <button type="submit" class="btn btn-warning" 
                onclick="return confirm('Lancer le dispatch automatique des dons ?')">
            ⚡ Lancer le Dispatch Automatique
        </button>
    </form>
</div>

<!-- Tableau récapitulatif par ville -->
<?php if (!empty($data)): ?>
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Résumé par ville</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>Ville</th>
                    <th>Région</th>
                    <th class="text-center">Total Besoins</th>
                    <th class="text-center">Total Reçu</th>
                    <th class="text-center">Besoin Restant</th>
                    <th class="text-center">Progression</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['ville_nom']) ?></strong></td>
                    <td><?= htmlspecialchars($row['region']) ?></td>
                    <td class="text-center"><?= (int) $row['total_besoins'] ?></td>
                    <td class="text-center">
                        <span class="badge bg-success"><?= (int) $row['total_recu'] ?></span>
                    </td>
                    <td class="text-center">
                        <?php if ((int) $row['besoin_restant'] > 0): ?>
                            <span class="badge bg-danger"><?= (int) $row['besoin_restant'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-success">0 ✅</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center" style="min-width: 150px;">
                        <?php 
                            // Calculer le pourcentage de progression
                            $total = (int) $row['total_besoins'];
                            $recu  = (int) $row['total_recu'];
                            $pct   = $total > 0 ? round(($recu / $total) * 100) : 0;
                            $pct   = min($pct, 100); // Plafonner à 100%

                            // Couleur de la barre selon le pourcentage
                            $barColor = 'bg-danger';
                            if ($pct >= 75) $barColor = 'bg-success';
                            elseif ($pct >= 50) $barColor = 'bg-info';
                            elseif ($pct >= 25) $barColor = 'bg-warning';
                        ?>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar <?= $barColor ?>" 
                                 role="progressbar" 
                                 style="width: <?= $pct ?>%"
                                 aria-valuenow="<?= $pct ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <?= $pct ?>%
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <div class="alert alert-info">
        Aucune donnée disponible. Commencez par ajouter des 
        <a href="/villes">villes</a>, des <a href="/produits">produits</a> 
        et des <a href="/besoins">besoins</a>.
    </div>
<?php endif; ?>

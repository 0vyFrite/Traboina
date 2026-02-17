<!-- ========== TABLEAU DE BORD ========== -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-1">📊 Tableau de bord</h2>
        <p class="text-muted mb-0">Situation des sinistrés et distribution des dons</p>
    </div>
    <form action="/dispatch/simulate" method="POST" class="d-inline">
        <button type="submit" class="btn btn-primary">
            🔍 Simuler le Dispatch
        </button>
    </form>
</div>

<?php if (!empty($data)): 
    // Calculer les totaux pour les stat cards
    $totalBesoins = array_sum(array_column($data, 'total_besoins'));
    $totalRecu = array_sum(array_column($data, 'total_recu'));
    $totalRestant = array_sum(array_column($data, 'besoin_restant'));
    $nbVilles = count($data);
?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-primary">
            <div class="stat-icon">🏙️</div>
            <div class="stat-value"><?= $nbVilles ?></div>
            <div class="stat-label">Villes suivies</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-warning">
            <div class="stat-icon">📋</div>
            <div class="stat-value"><?= number_format($totalBesoins, 0, ',', ' ') ?></div>
            <div class="stat-label">Total besoins</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-success">
            <div class="stat-icon">✅</div>
            <div class="stat-value"><?= number_format($totalRecu, 0, ',', ' ') ?></div>
            <div class="stat-label">Total distribué</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-danger">
            <div class="stat-icon">⚠️</div>
            <div class="stat-value"><?= number_format($totalRestant, 0, ',', ' ') ?></div>
            <div class="stat-label">Besoins restants</div>
        </div>
    </div>
</div>

<!-- Tableau récapitulatif par ville -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Résumé par ville</h5>
        <span class="badge bg-secondary"><?= $nbVilles ?> ville<?= $nbVilles > 1 ? 's' : '' ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-clickable mb-0">
                <thead>
                    <tr>
                        <th>Ville</th>
                        <th>Région</th>
                        <th class="text-center">Total Besoins</th>
                        <th class="text-center">Total Reçu</th>
                        <th class="text-center">Restant</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): 
                        $pct = $row['total_besoins'] > 0 
                            ? min(100, round(($row['total_recu'] / $row['total_besoins']) * 100)) 
                            : 0;
                    ?>
                    <tr data-ville-id="<?= (int)$row['ville_id'] ?>">
                        <td>
                            <strong><?= htmlspecialchars($row['ville_nom']) ?></strong>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($row['region']) ?></td>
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
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted">
        <small>💡 Cliquez sur une ligne pour voir les détails de la ville</small>
    </div>
</div>
<?php else: ?>
    <div class="card">
        <div class="card-body empty-state">
            <div class="empty-state-icon">📊</div>
            <p class="empty-state-text">Aucune donnée disponible</p>
            <p class="text-muted">Commencez par ajouter des 
                <a href="/villes">villes</a>, des <a href="/produits">produits</a> 
                et des <a href="/besoins">besoins</a>.
            </p>
        </div>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('tr[data-ville-id]').forEach(function(tr){
        tr.addEventListener('click', function(){
            var id = tr.getAttribute('data-ville-id');
            window.location.href = '/dashboard/ville/' + id;
        });
    });
});
</script>

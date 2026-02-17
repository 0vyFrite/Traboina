<!-- ========== PAGE DE RÉCAPITULATION ========== -->
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h2 class="mb-1">📊 Récapitulatif global</h2>
        <p class="text-muted mb-0">Vue d'ensemble des besoins et de leur satisfaction</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="text-muted small" id="last_update">Dernière maj: <?= date('H:i:s') ?></span>
        <button type="button" class="btn btn-primary" onclick="actualiserRecap()" id="btn_refresh">
            🔄 Actualiser
        </button>
    </div>
</div>

<!-- Cartes de résumé principal -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-primary h-100">
            <div class="stat-icon">📋</div>
            <div class="stat-value" id="recap_besoins_montant"><?= number_format($recap['total_besoins_montant'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Total besoins (en valeur)</div>
            <div class="stat-detail text-muted small mt-2" id="recap_besoins_quantite">
                <?= number_format($recap['total_besoins_quantite'], 0, ',', ' ') ?> unités
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-success h-100">
            <div class="stat-icon">✅</div>
            <div class="stat-value" id="recap_satisfait_montant"><?= number_format($recap['total_satisfait_montant'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Besoins satisfaits (en valeur)</div>
            <div class="stat-detail text-muted small mt-2" id="recap_satisfait_quantite">
                <?= number_format($recap['total_satisfait_quantite'], 0, ',', ' ') ?> unités
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card <?= $recap['total_restant_montant'] > 0 ? 'stat-danger' : 'stat-success' ?> h-100" id="card_restant">
            <div class="stat-icon"><?= $recap['total_restant_montant'] > 0 ? '⚠️' : '🎉' ?></div>
            <div class="stat-value" id="recap_restant_montant"><?= number_format($recap['total_restant_montant'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Besoins restants (en valeur)</div>
            <div class="stat-detail text-muted small mt-2" id="recap_restant_quantite">
                <?= number_format($recap['total_restant_quantite'], 0, ',', ' ') ?> unités restantes
            </div>
        </div>
    </div>
</div>

<!-- Barre de progression globale -->
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">Progression globale</h6>
            <?php 
                $pourcentage = $recap['total_besoins_montant'] > 0 
                    ? round(($recap['total_satisfait_montant'] / $recap['total_besoins_montant']) * 100, 1) 
                    : 0;
            ?>
            <span class="badge bg-primary" id="recap_pourcentage"><?= $pourcentage ?>%</span>
        </div>
        <div class="progress" style="height: 25px;">
            <div class="progress-bar bg-success" role="progressbar" 
                 style="width: <?= $pourcentage ?>%;" 
                 aria-valuenow="<?= $pourcentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100"
                 id="progress_bar">
                <?= $pourcentage ?>% satisfait
            </div>
        </div>
    </div>
</div>

<!-- Détail des sources de satisfaction -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">🎁 Distributions directes (dons)</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Montant distribué:</span>
                    <strong id="recap_distribue_montant"><?= number_format($recap['total_distribue_montant'], 0, ',', ' ') ?> Ar</strong>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>Quantité distribuée:</span>
                    <span id="recap_distribue_quantite"><?= number_format($recap['total_distribue_quantite'], 0, ',', ' ') ?> unités</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">🛒 Achats (via dons financiers)</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Valeur achetée:</span>
                    <strong id="recap_achete_montant"><?= number_format($recap['total_achete_montant'], 0, ',', ' ') ?> Ar</strong>
                </div>
                <div class="d-flex justify-content-between mb-2 text-warning">
                    <span>Montant dépensé (avec frais):</span>
                    <span id="recap_achete_frais"><?= number_format($recap['total_achete_avec_frais'], 0, ',', ' ') ?> Ar</span>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>Quantité achetée:</span>
                    <span id="recap_achete_quantite"><?= number_format($recap['total_achete_quantite'], 0, ',', ' ') ?> unités</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Solde financier -->
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h6 class="mb-0">💰 Situation financière</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4 text-center">
                <div class="h4 mb-0" id="solde_dons"><?= number_format($solde['total_dons_financiers'], 0, ',', ' ') ?> Ar</div>
                <small class="text-muted">Dons financiers reçus</small>
            </div>
            <div class="col-md-4 text-center">
                <div class="h4 mb-0 text-danger" id="solde_depenses">- <?= number_format($solde['total_achats_valides'], 0, ',', ' ') ?> Ar</div>
                <small class="text-muted">Achats effectués</small>
            </div>
            <div class="col-md-4 text-center">
                <div class="h4 mb-0 <?= $solde['solde_disponible'] >= 0 ? 'text-success' : 'text-danger' ?>" id="solde_disponible">
                    = <?= number_format($solde['solde_disponible'], 0, ',', ' ') ?> Ar
                </div>
                <small class="text-muted">Solde disponible</small>
            </div>
        </div>
    </div>
</div>

<!-- Détail par ville -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📍 Détail par ville</h5>
        <span class="badge bg-secondary"><?= count($statsByVille) ?> ville(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0" id="table_villes">
                <thead>
                    <tr>
                        <th>Ville</th>
                        <th>Région</th>
                        <th class="text-end">Besoins</th>
                        <th class="text-end">Distribué</th>
                        <th class="text-end">Acheté</th>
                        <th class="text-end">Restant</th>
                        <th>Progression</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($statsByVille as $stat): 
                        $pct = $stat['besoins_montant'] > 0 
                            ? round((($stat['distribue_montant'] + $stat['achete_montant']) / $stat['besoins_montant']) * 100) 
                            : 100;
                        $pct = min(100, $pct);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($stat['ville_nom']) ?></strong></td>
                        <td class="text-muted"><?= htmlspecialchars($stat['region']) ?></td>
                        <td class="text-end"><?= number_format((float) $stat['besoins_montant'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end text-success"><?= number_format((float) $stat['distribue_montant'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end text-info"><?= number_format((float) $stat['achete_montant'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end <?= $stat['restant_montant'] > 0 ? 'text-danger' : 'text-success' ?>">
                            <strong><?= number_format((float) $stat['restant_montant'], 0, ',', ' ') ?> Ar</strong>
                        </td>
                        <td style="width: 150px;">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar <?= $pct == 100 ? 'bg-success' : 'bg-primary' ?>" 
                                     role="progressbar" 
                                     style="width: <?= $pct ?>%;">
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
    <div class="card-footer">
        <a href="/achats" class="btn btn-primary">
            🛒 Faire des achats
        </a>
        <a href="/dashboard" class="btn btn-outline-secondary">
            📊 Dashboard
        </a>
    </div>
</div>

<script>
let isRefreshing = false;

function actualiserRecap() {
    if (isRefreshing) return;
    
    isRefreshing = true;
    const btn = document.getElementById('btn_refresh');
    btn.disabled = true;
    btn.innerHTML = '⏳ Chargement...';
    
    fetch('/api/recap')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateUI(data.data);
                document.getElementById('last_update').textContent = 'Dernière maj: ' + 
                    new Date().toLocaleTimeString('fr-FR');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'actualisation');
        })
        .finally(() => {
            isRefreshing = false;
            btn.disabled = false;
            btn.innerHTML = '🔄 Actualiser';
        });
}

function updateUI(data) {
    const recap = data.recap;
    const solde = data.solde;
    
    // Mettre à jour les cartes principales
    document.getElementById('recap_besoins_montant').textContent = formatMoney(recap.total_besoins_montant) + ' Ar';
    document.getElementById('recap_besoins_quantite').textContent = formatNumber(recap.total_besoins_quantite) + ' unités';
    
    document.getElementById('recap_satisfait_montant').textContent = formatMoney(recap.total_satisfait_montant) + ' Ar';
    document.getElementById('recap_satisfait_quantite').textContent = formatNumber(recap.total_satisfait_quantite) + ' unités';
    
    document.getElementById('recap_restant_montant').textContent = formatMoney(recap.total_restant_montant) + ' Ar';
    document.getElementById('recap_restant_quantite').textContent = formatNumber(recap.total_restant_quantite) + ' unités restantes';
    
    // Mettre à jour la carte restant (couleur)
    const cardRestant = document.getElementById('card_restant');
    if (recap.total_restant_montant > 0) {
        cardRestant.classList.remove('stat-success');
        cardRestant.classList.add('stat-danger');
    } else {
        cardRestant.classList.remove('stat-danger');
        cardRestant.classList.add('stat-success');
    }
    
    // Mettre à jour la barre de progression
    const pourcentage = recap.total_besoins_montant > 0 
        ? Math.round((recap.total_satisfait_montant / recap.total_besoins_montant) * 100 * 10) / 10 
        : 0;
    document.getElementById('recap_pourcentage').textContent = pourcentage + '%';
    const progressBar = document.getElementById('progress_bar');
    progressBar.style.width = pourcentage + '%';
    progressBar.textContent = pourcentage + '% satisfait';
    progressBar.setAttribute('aria-valuenow', pourcentage);
    
    // Mettre à jour les détails
    document.getElementById('recap_distribue_montant').textContent = formatMoney(recap.total_distribue_montant) + ' Ar';
    document.getElementById('recap_distribue_quantite').textContent = formatNumber(recap.total_distribue_quantite) + ' unités';
    
    document.getElementById('recap_achete_montant').textContent = formatMoney(recap.total_achete_montant) + ' Ar';
    document.getElementById('recap_achete_frais').textContent = formatMoney(recap.total_achete_avec_frais) + ' Ar';
    document.getElementById('recap_achete_quantite').textContent = formatNumber(recap.total_achete_quantite) + ' unités';
    
    // Mettre à jour le solde
    document.getElementById('solde_dons').textContent = formatMoney(solde.total_dons_financiers) + ' Ar';
    document.getElementById('solde_depenses').textContent = '- ' + formatMoney(solde.total_achats_valides) + ' Ar';
    document.getElementById('solde_disponible').textContent = '= ' + formatMoney(solde.solde_disponible) + ' Ar';
    
    const soldeEl = document.getElementById('solde_disponible');
    soldeEl.classList.remove('text-success', 'text-danger');
    soldeEl.classList.add(solde.solde_disponible >= 0 ? 'text-success' : 'text-danger');
    
    // Mettre à jour le tableau des villes
    if (data.statsByVille) {
        updateVillesTable(data.statsByVille);
    }
}

function updateVillesTable(stats) {
    const tbody = document.querySelector('#table_villes tbody');
    tbody.innerHTML = '';
    
    stats.forEach(stat => {
        const pct = stat.besoins_montant > 0 
            ? Math.min(100, Math.round(((parseFloat(stat.distribue_montant) + parseFloat(stat.achete_montant)) / parseFloat(stat.besoins_montant)) * 100))
            : 100;
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${escapeHtml(stat.ville_nom)}</strong></td>
            <td class="text-muted">${escapeHtml(stat.region)}</td>
            <td class="text-end">${formatMoney(stat.besoins_montant)} Ar</td>
            <td class="text-end text-success">${formatMoney(stat.distribue_montant)} Ar</td>
            <td class="text-end text-info">${formatMoney(stat.achete_montant)} Ar</td>
            <td class="text-end ${parseFloat(stat.restant_montant) > 0 ? 'text-danger' : 'text-success'}">
                <strong>${formatMoney(stat.restant_montant)} Ar</strong>
            </td>
            <td style="width: 150px;">
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar ${pct == 100 ? 'bg-success' : 'bg-primary'}" 
                         role="progressbar" 
                         style="width: ${pct}%;">
                        ${pct}%
                    </div>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function formatMoney(value) {
    return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(value);
}

function formatNumber(value) {
    return new Intl.NumberFormat('fr-FR').format(value);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<!-- ========== ACHATS VIA DONS FINANCIERS ========== -->
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h2 class="mb-1">🛒 Achats via dons financiers</h2>
        <p class="text-muted mb-0">Acheter des produits avec l'argent des dons pour la distribution</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <!-- Bouton vers récapitulatif -->
        <a href="/recapitulatif" class="btn btn-outline-primary">
            📊 Récapitulatif
        </a>
    </div>
</div>

<!-- Messages d'erreur et de succès -->
<?php if (isset($error)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Erreur :</strong> <?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($success)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Succès :</strong> <?= htmlspecialchars($success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Affichage du solde financier -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card stat-card stat-success">
            <div class="stat-icon">💰</div>
            <div class="stat-value"><?= number_format($solde_financier, 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Argent disponible pour achats</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- ===== Colonne gauche : Formulaire d'achat ===== -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header header-primary">
                <h5 class="mb-0">🛒 Acheter un produit</h5>
            </div>
            <div class="card-body">
                <form action="/achats/buy" method="POST" id="achatForm">
                    <!-- Sélection du produit -->
                    <div class="mb-3">
                        <label for="produit_id" class="form-label">Produit à acheter</label>
                        <select class="form-select" id="produit_id" name="produit_id" required onchange="updateCalcul()">
                            <option value="">-- Choisir un produit --</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= (int) $produit['id'] ?>" 
                                        data-prix="<?= (float) $produit['prix_unitaire'] ?>">
                                    <?= htmlspecialchars($produit['nom']) ?> 
                                    (<?= htmlspecialchars($produit['type']) ?>) - 
                                    <?= number_format((float) $produit['prix_unitaire'], 0, ',', ' ') ?> Ar/u
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Quantité -->
                    <div class="mb-3">
                        <label for="quantite" class="form-label">Quantité à acheter</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               min="1" value="1" required onchange="updateCalcul()" oninput="updateCalcul()">
                        <small class="text-muted">Nombre d'unités à acheter</small>
                    </div>

                    <!-- Frais d'achat -->
                    <div class="mb-3">
                        <label for="frais_pourcentage" class="form-label">Frais d'achat (%)</label>
                        <input type="number" class="form-control" id="frais_pourcentage" 
                               name="frais_pourcentage" value="<?= htmlspecialchars((string) $frais_pourcentage) ?>" 
                               min="0" max="100" step="0.1" onchange="updateCalcul()" oninput="updateCalcul()">
                        <small class="text-muted">Pourcentage d'augmentation du prix unitaire initial</small>
                    </div>

                    <!-- Calcul du montant -->
                    <div class="card bg-light mb-3" id="calcul_card" style="display: none;">
                        <div class="card-body py-2">
                            <div class="d-flex justify-content-between small">
                                <span>Prix unitaire:</span>
                                <span id="calc_prix_unitaire">0 Ar</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span>Sous-total:</span>
                                <span id="calc_sous_total">0 Ar</span>
                            </div>
                            <div class="d-flex justify-content-between small text-warning">
                                <span>Frais (<span id="calc_frais_pourcent">0</span>%):</span>
                                <span id="calc_frais">0 Ar</span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Coût total:</span>
                                <span id="calc_total" class="text-primary">0 Ar</span>
                            </div>
                            <!-- Vérification du solde -->
                            <div class="mt-2">
                                <small id="solde_check" class="text-muted"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton acheter -->
                    <button type="submit" class="btn btn-success w-100" id="btn_acheter" disabled>
                        🛒 Acheter le produit
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Produits en stock ===== -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header header-info">
                <h5 class="mb-0">📦 Produits déjà en stock</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($dons_produits)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Type</th>
                                    <th class="text-end">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dons_produits as $produitStock): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($produitStock['nom']) ?></strong></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($produitStock['type']) ?></span></td>
                                    <td class="text-end">
                                        <span class="badge bg-success"><?= (int) $produitStock['stock_disponible'] ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted">
                        ⚠️ Vous ne pouvez pas acheter de produits déjà en stock
                    </small>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <p class="mb-0">Aucun produit en stock</p>
                        <small>Tous les produits sont disponibles à l'achat</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Constantes JavaScript
const SOLDE_DISPONIBLE = <?= (float) $solde_financier ?>;

function updateCalcul() {
    const select = document.getElementById('produit_id');
    const quantite = parseInt(document.getElementById('quantite').value) || 0;
    const fraisPourcentage = parseFloat(document.getElementById('frais_pourcentage').value) || 0;
    
    const calcCard = document.getElementById('calcul_card');
    const btnAcheter = document.getElementById('btn_acheter');
    
    if (select.selectedIndex <= 0 || quantite <= 0) {
        calcCard.style.display = 'none';
        btnAcheter.disabled = true;
        return;
    }
    
    const option = select.options[select.selectedIndex];
    const prixUnitaire = parseFloat(option.dataset.prix) || 0;
    
    // Calculer le coût avec frais
    const sousTotal = prixUnitaire * quantite;
    const fraisMontant = sousTotal * (fraisPourcentage / 100);
    const coutTotal = sousTotal + fraisMontant;
    
    // Mettre à jour l'affichage
    document.getElementById('calc_prix_unitaire').textContent = formatMoney(prixUnitaire);
    document.getElementById('calc_sous_total').textContent = formatMoney(sousTotal);
    document.getElementById('calc_frais_pourcent').textContent = fraisPourcentage;
    document.getElementById('calc_frais').textContent = formatMoney(fraisMontant);
    document.getElementById('calc_total').textContent = formatMoney(coutTotal);
    
    // Vérification du solde
    const soldeCheck = document.getElementById('solde_check');
    if (coutTotal > SOLDE_DISPONIBLE) {
        soldeCheck.innerHTML = '<span class="text-danger">⚠️ Fonds insuffisants</span>';
        btnAcheter.disabled = true;
        btnAcheter.textContent = 'Fonds insuffisants';
    } else {
        soldeCheck.innerHTML = '<span class="text-success">✅ Achat possible</span>';
        btnAcheter.disabled = false;
        btnAcheter.textContent = '🛒 Acheter le produit';
    }
    
    calcCard.style.display = 'block';
}

function formatMoney(amount) {
    return new Intl.NumberFormat('fr-MG', {
        style: 'decimal',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount) + ' Ar';
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    updateCalcul();
});
</script>

<!-- Cartes de solde financier -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-primary">
            <div class="stat-icon">💰</div>
            <div class="stat-value"><?= number_format($soldeFinancier['total_dons_financiers'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Total dons financiers</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-success">
            <div class="stat-icon">✅</div>
            <div class="stat-value"><?= number_format($soldeFinancier['total_achats_valides'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Achats validés</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card stat-warning">
            <div class="stat-icon">⏳</div>
            <div class="stat-value"><?= number_format($soldeFinancier['total_simulations'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Simulations en cours</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card <?= $soldeFinancier['solde_disponible'] > 0 ? 'stat-success' : 'stat-danger' ?>">
            <div class="stat-icon">💵</div>
            <div class="stat-value"><?= number_format($soldeFinancier['solde_disponible'], 0, ',', ' ') ?> Ar</div>
            <div class="stat-label">Solde disponible</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- ===== Colonne gauche : Formulaire d'achat ===== -->
    <div class="col-lg-4">
        <!-- Configuration des frais -->
        <div class="card mb-4">
            <div class="card-header header-secondary">
                <h6 class="mb-0">⚙️ Configuration</h6>
            </div>
            <div class="card-body">
                <form action="/achats/config" method="POST" class="d-flex gap-2 align-items-end">
                    <div class="flex-grow-1">
                        <label for="frais_pourcentage" class="form-label small">Frais d'achat (%)</label>
                        <input type="number" class="form-control form-control-sm" id="frais_pourcentage" 
                               name="frais_pourcentage" value="<?= htmlspecialchars((string) $fraisPourcentage) ?>" 
                               min="0" max="100" step="0.1">
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary">Appliquer</button>
                </form>
                <small class="text-muted mt-2 d-block">
                    Ex: 100 Ar + <?= $fraisPourcentage ?>% = <?= number_format(100 * (1 + $fraisPourcentage / 100), 2, ',', ' ') ?> Ar
                </small>
            </div>
        </div>

        <!-- Formulaire de simulation d'achat -->
        <div class="card">
            <div class="card-header header-primary">
                <h5 class="mb-0">Simuler un achat</h5>
            </div>
            <div class="card-body">
                <form action="/achats/simuler" method="POST" id="achatForm">
                    <!-- Filtre ville (aussi pour la liste) -->
                    <div class="mb-3">
                        <label for="ville_filter" class="form-label">Ville (filtre)</label>
                        <select class="form-select" id="ville_filter" name="ville_id" onchange="filterByVille()">
                            <option value="">-- Toutes les villes --</option>
                            <?php foreach ($villes as $ville): ?>
                                <option value="<?= (int) $ville['id'] ?>" <?= $villeIdFilter == $ville['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ville['nom']) ?> (<?= htmlspecialchars($ville['region']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sélection du besoin à satisfaire -->
                    <div class="mb-3">
                        <label for="besoin_select" class="form-label">Besoin à acheter</label>
                        <select class="form-select" id="besoin_select" name="produit_id" required onchange="updateCalcul()">
                            <option value="">-- Choisir un besoin --</option>
                            <?php foreach ($besoinsRestants as $besoin): ?>
                                <option value="<?= (int) $besoin['produit_id'] ?>" 
                                        data-ville-id="<?= (int) $besoin['ville_id'] ?>"
                                        data-prix="<?= (float) $besoin['prix_unitaire'] ?>"
                                        data-max="<?= (int) $besoin['besoin_restant'] ?>"
                                        data-ville-nom="<?= htmlspecialchars($besoin['ville_nom']) ?>">
                                    <?= htmlspecialchars($besoin['ville_nom']) ?> — 
                                    <?= htmlspecialchars($besoin['produit_nom']) ?> 
                                    (<?= (int) $besoin['besoin_restant'] ?> restants, 
                                    <?= number_format((float) $besoin['prix_unitaire'], 2, ',', ' ') ?> Ar/u)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($besoinsRestants)): ?>
                            <small class="text-success">✅ Tous les besoins sont satisfaits!</small>
                        <?php endif; ?>
                    </div>

                    <!-- Champ caché pour ville_id (sera mis à jour via JS) -->
                    <input type="hidden" id="achat_ville_id" name="ville_id" value="">

                    <!-- Quantité -->
                    <div class="mb-3">
                        <label for="quantite" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               min="1" value="1" required onchange="updateCalcul()" oninput="updateCalcul()">
                        <small class="text-muted" id="max_info"></small>
                    </div>

                    <!-- Calcul du montant -->
                    <div class="card bg-light mb-3" id="calcul_card" style="display: none;">
                        <div class="card-body py-2">
                            <div class="d-flex justify-content-between small">
                                <span>Prix unitaire:</span>
                                <span id="calc_prix_unitaire">0,00 Ar</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span>Sous-total:</span>
                                <span id="calc_sous_total">0,00 Ar</span>
                            </div>
                            <div class="d-flex justify-content-between small text-warning">
                                <span>Frais (<?= $fraisPourcentage ?>%):</span>
                                <span id="calc_frais">0,00 Ar</span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total:</span>
                                <span id="calc_total" class="text-primary">0,00 Ar</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton simuler -->
                    <button type="submit" class="btn btn-warning w-100" <?= empty($besoinsRestants) ? 'disabled' : '' ?>>
                        🔍 Simuler l'achat
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Simulations et Achats validés ===== -->
    <div class="col-lg-8">
        <!-- Simulations en cours -->
        <?php if (!empty($simulations)): ?>
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0">⏳ Simulations en cours</h5>
                <span class="badge bg-dark"><?= count($simulations) ?> simulation(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Ville</th>
                                <th>Produit</th>
                                <th class="text-center">Qté</th>
                                <th class="text-end">Prix/u</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($simulations as $sim): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($sim['ville_nom']) ?></strong></td>
                                <td><?= htmlspecialchars($sim['produit_nom']) ?></td>
                                <td class="text-center"><span class="badge bg-dark"><?= (int) $sim['quantite'] ?></span></td>
                                <td class="text-end"><?= number_format((float) $sim['prix_unitaire'], 2, ',', ' ') ?> Ar</td>
                                <td class="text-end"><strong><?= number_format((float) $sim['montant_total'], 2, ',', ' ') ?> Ar</strong></td>
                                <td class="text-center">
                                    <form action="/achats/annuler/<?= (int) $sim['id'] ?>" method="POST" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Annuler">✕</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-warning">
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total simulations:</strong></td>
                                <td class="text-end"><strong><?= number_format($soldeFinancier['total_simulations'], 2, ',', ' ') ?> Ar</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">Solde après validation:</td>
                                <td class="text-end <?= $soldeFinancier['solde_apres_simulations'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <strong><?= number_format($soldeFinancier['solde_apres_simulations'], 2, ',', ' ') ?> Ar</strong>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex gap-2 justify-content-end">
                <form action="/achats/annuler" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-outline-secondary" onclick="return confirm('Annuler toutes les simulations ?')">
                        ❌ Annuler tout
                    </button>
                </form>
                <form action="/achats/valider" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-success" 
                            <?= $soldeFinancier['solde_apres_simulations'] < 0 ? 'disabled' : '' ?>
                            onclick="return confirm('Valider tous les achats simulés ? Cette action est définitive.')">
                        ✅ Valider tous les achats
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Liste des besoins restants -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📋 Besoins restants (achetables)</h5>
                <span class="badge bg-secondary"><?= count($besoinsRestants) ?> besoin(s)</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($besoinsRestants)): ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Ville</th>
                                <th>Produit</th>
                                <th>Type</th>
                                <th class="text-center">Restant</th>
                                <th class="text-end">Prix/u</th>
                                <th class="text-end">Coût total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($besoinsRestants as $besoin): 
                                $coutTotal = (float) $besoin['prix_unitaire'] * (int) $besoin['besoin_restant'];
                                $coutAvecFrais = $coutTotal * (1 + $fraisPourcentage / 100);
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($besoin['ville_nom']) ?></strong></td>
                                <td><?= htmlspecialchars($besoin['produit_nom']) ?></td>
                                <td>
                                    <span class="badge <?= $besoin['produit_type'] === 'nature' ? 'bg-success' : 'bg-info' ?>">
                                        <?= htmlspecialchars($besoin['produit_type']) ?>
                                    </span>
                                </td>
                                <td class="text-center"><span class="badge bg-danger"><?= (int) $besoin['besoin_restant'] ?></span></td>
                                <td class="text-end"><?= number_format((float) $besoin['prix_unitaire'], 2, ',', ' ') ?> Ar</td>
                                <td class="text-end">
                                    <small class="text-muted"><?= number_format($coutTotal, 0, ',', ' ') ?> Ar</small>
                                    <br>
                                    <strong><?= number_format($coutAvecFrais, 0, ',', ' ') ?> Ar</strong>
                                    <small class="text-warning">(+<?= $fraisPourcentage ?>%)</small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state py-4">
                    <div class="empty-state-icon">✅</div>
                    <p class="empty-state-text">Aucun besoin à satisfaire<?= $villeIdFilter > 0 ? ' pour cette ville' : '' ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Achats validés -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">✅ Achats validés</h5>
                <span class="badge bg-success"><?= count($achatsValides) ?> achat(s)</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($achatsValides)): ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Ville</th>
                                <th>Produit</th>
                                <th class="text-center">Qté</th>
                                <th class="text-end">Prix/u</th>
                                <th class="text-end">Frais</th>
                                <th class="text-end">Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($achatsValides as $achat): ?>
                            <?php if ($achat['is_validated'] ?? true): ?>
                            <tr>
                                <td class="text-muted"><?= (int) $achat['id'] ?></td>
                                <td><strong><?= htmlspecialchars($achat['ville_nom']) ?></strong></td>
                                <td><?= htmlspecialchars($achat['produit_nom']) ?></td>
                                <td class="text-center"><span class="badge bg-dark"><?= (int) $achat['quantite'] ?></span></td>
                                <td class="text-end"><?= number_format((float) $achat['prix_unitaire'], 2, ',', ' ') ?> Ar</td>
                                <td class="text-end text-warning"><?= number_format((float) $achat['frais_pourcentage'], 1) ?>%</td>
                                <td class="text-end"><strong><?= number_format((float) $achat['montant_total'], 2, ',', ' ') ?> Ar</strong></td>
                                <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($achat['date_achat'])) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state py-4">
                    <div class="empty-state-icon">🛒</div>
                    <p class="empty-state-text">Aucun achat validé<?= $villeIdFilter > 0 ? ' pour cette ville' : '' ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
const fraisPourcentage = <?= $fraisPourcentage ?>;

function filterByVille() {
    const villeId = document.getElementById('ville_filter').value;
    if (villeId) {
        window.location.href = '/achats?ville_id=' + villeId;
    } else {
        window.location.href = '/achats';
    }
}

function updateCalcul() {
    const select = document.getElementById('besoin_select');
    const option = select.options[select.selectedIndex];
    const quantite = parseInt(document.getElementById('quantite').value) || 0;
    const calculCard = document.getElementById('calcul_card');
    
    if (!option || !option.value) {
        calculCard.style.display = 'none';
        return;
    }
    
    const prix = parseFloat(option.dataset.prix) || 0;
    const max = parseInt(option.dataset.max) || 0;
    const villeId = option.dataset.villeId;
    
    // Mettre à jour le champ caché ville_id
    document.getElementById('achat_ville_id').value = villeId;
    
    // Afficher info max
    document.getElementById('max_info').textContent = 'Maximum disponible: ' + max;
    document.getElementById('quantite').max = max;
    
    // Calculs
    const sousTotal = prix * quantite;
    const frais = sousTotal * (fraisPourcentage / 100);
    const total = sousTotal + frais;
    
    // Afficher
    calculCard.style.display = 'block';
    document.getElementById('calc_prix_unitaire').textContent = formatMoney(prix) + ' Ar';
    document.getElementById('calc_sous_total').textContent = formatMoney(sousTotal) + ' Ar';
    document.getElementById('calc_frais').textContent = formatMoney(frais) + ' Ar';
    document.getElementById('calc_total').textContent = formatMoney(total) + ' Ar';
}

function formatMoney(value) {
    return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value);
}

// Initialiser le calcul au chargement si une option est sélectionnée
document.addEventListener('DOMContentLoaded', function() {
    updateCalcul();
});
</script>

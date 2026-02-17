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
                <h5 class="mb-0">📦 Produits pas encore dispatchés</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($dons_produits)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Type</th>
                                    <th class="text-end">Stock restant</th>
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
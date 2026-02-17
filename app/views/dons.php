<!-- ========== GESTION DES DONS ========== -->
<div class="page-header">
    <h2 class="mb-1">🎁 Gestion des dons</h2>
    <p class="text-muted mb-0">Enregistrer et suivre les dons reçus</p>
</div>

<div class="row g-4">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header p-0" style="border-bottom: none;">
                <!-- Boutons onglets -->
                <div class="btn-group-tabs w-100 p-2" style="background: var(--border-light); border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                    <button type="button" class="btn active flex-fill" id="btnDonProduit">
                        📦 Don produit
                    </button>
                    <button type="button" class="btn flex-fill" id="btnDonFinancier">
                        💰 Don financier
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="/dons/add" method="POST" id="donForm">
                    <!-- Sélection du produit (visible si don produit) -->
                    <div class="mb-3" id="produitGroup">
                        <label for="produit_id" class="form-label">Produit</label>
                        <select class="form-select" id="produit_id" name="produit_id" required>
                            <option value="">-- Choisir un produit --</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= (int) $produit['id'] ?>">
                                    <?= htmlspecialchars($produit['nom']) ?> 
                                    (<?= htmlspecialchars($produit['type']) ?> 
                                    — <?= number_format((float) $produit['prix_unitaire'], 2, ',', ' ') ?> Ar)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($produits)): ?>
                            <small class="text-danger">
                                Aucun produit. <a href="/produits">Ajouter un produit d'abord</a>.
                            </small>
                        <?php endif; ?>
                    </div>
                    <!-- Quantité (visible si don produit) -->
                    <div class="mb-3" id="quantiteGroup">
                        <label for="quantite" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               min="1" value="1" required>
                    </div>
                    <!-- Montant (visible si don financier) -->
                    <div class="mb-3" id="montantGroup" style="display:none;">
                        <label for="montant" class="form-label">Montant (Ar)</label>
                        <input type="number" class="form-control" id="montant" name="montant" 
                               min="1" step="0.01" value="" placeholder="0.00">
                    </div>
                    <!-- Champ caché pour indiquer si c'est un don financier -->
                    <input type="hidden" name="is_financier" id="is_financier" value="0">
                    <!-- Date du don -->
                    <div class="mb-3">
                        <label for="date_don" class="form-label">Date du don</label>
                        <input type="datetime-local" class="form-control" id="date_don" name="date_don" 
                               value="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>
                    <!-- Bouton soumettre -->
                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                        ➕ Ajouter le don
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Liste des dons ===== -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Liste des dons</h5>
                <span class="badge bg-secondary"><?= count($dons) ?> don<?= count($dons) > 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($dons)): ?>
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Montant</th>
                            <th>Date du don</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dons as $don): ?>
                        <tr>
                            <td><?= (int) $don['id'] ?></td>
                            <td><strong><?= htmlspecialchars($don['produit_nom'] ?? 'Don financier') ?></strong></td>
                            <td>
                                <?php 
                                    $badges = [
                                        'nature'   => 'bg-success',
                                        'materiel' => 'bg-info',
                                        'financier' => 'bg-warning text-dark',
                                    ];
                                    $type = $don['produit_type'] ?? 'financier';
                                    $badge = $badges[$type] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($type) ?></span>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($don['produit_id'])): ?>
                                    <span class="badge bg-dark"><?= (int) $don['quantite'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php
                                    if (!empty($don['montant'])) {
                                        $valeur = (float) $don['montant'];
                                    } else {
                                        $valeur = (float) ($don['prix_unitaire'] ?? 0) * (int) $don['quantite'];
                                    }
                                ?>
                                <?= number_format($valeur, 2, ',', ' ') ?> Ar
                            </td>
                            <td>
                                <?= date('d/m/Y H:i', strtotime($don['date_don'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">🎁</div>
                        <p class="empty-state-text">Aucun don enregistré</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var btnProduit = document.getElementById('btnDonProduit');
    var btnFinancier = document.getElementById('btnDonFinancier');
    var produitGroup = document.getElementById('produitGroup');
    var quantiteGroup = document.getElementById('quantiteGroup');
    var montantGroup = document.getElementById('montantGroup');
    var isFinancier = document.getElementById('is_financier');
    var produitSelect = document.getElementById('produit_id');
    var quantiteInput = document.getElementById('quantite');
    var montantInput = document.getElementById('montant');
    var submitBtn = document.getElementById('submitBtn');

    btnProduit.addEventListener('click', function(){
        // Mode Don produit
        btnProduit.classList.remove('btn-outline-light');
        btnProduit.classList.add('btn-primary', 'active');
        btnFinancier.classList.remove('btn-warning', 'active');
        btnFinancier.classList.add('btn-outline-light');
        
        produitGroup.style.display = 'block';
        quantiteGroup.style.display = 'block';
        montantGroup.style.display = 'none';
        isFinancier.value = '0';
        
        produitSelect.setAttribute('required', 'required');
        quantiteInput.setAttribute('required', 'required');
        montantInput.removeAttribute('required');
        submitBtn.textContent = '➕ Ajouter le don';
    });

    btnFinancier.addEventListener('click', function(){
        // Mode Don financier
        btnFinancier.classList.remove('btn-outline-light');
        btnFinancier.classList.add('btn-warning', 'active');
        btnProduit.classList.remove('btn-primary', 'active');
        btnProduit.classList.add('btn-outline-light');
        
        produitGroup.style.display = 'none';
        quantiteGroup.style.display = 'none';
        montantGroup.style.display = 'block';
        isFinancier.value = '1';
        
        produitSelect.removeAttribute('required');
        quantiteInput.removeAttribute('required');
        montantInput.setAttribute('required', 'required');
        submitBtn.textContent = '💰 Ajouter le don financier';
    });
});
</script>

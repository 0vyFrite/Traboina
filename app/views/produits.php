<!-- ========== GESTION DES PRODUITS ========== -->
<div class="page-header">
    <h2 class="mb-1">📦 Gestion des produits</h2>
    <p class="text-muted mb-0">Gérer les types de produits disponibles pour les dons</p>
</div>

<div class="row g-4">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header header-primary">
                <h5>Ajouter un produit</h5>
            </div>
            <div class="card-body">
                <form action="/produits/add" method="POST">
                    <!-- Nom du produit -->
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom du produit</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               placeholder="Ex: Riz, Couverture..." required>
                    </div>
                    <!-- Type de produit -->
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">-- Choisir un type --</option>
                            <option value="nature">🌾 Nature (nourriture, vêtements...)</option>
                            <option value="materiel">🔧 Matériel (outils, tentes...)</option>
                        </select>
                    </div>
                    <!-- Prix unitaire -->
                    <div class="mb-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (Ar)</label>
                        <input type="number" class="form-control" id="prix_unitaire" name="prix_unitaire" 
                               step="0.01" min="0" value="0" placeholder="0.00" required>
                    </div>
                    <!-- Bouton soumettre -->
                    <button type="submit" class="btn btn-primary w-100">
                        ➕ Ajouter le produit
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Liste des produits ===== -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Liste des produits</h5>
                <span class="badge bg-secondary"><?= count($produits) ?> produit<?= count($produits) > 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($produits)): ?>
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Type</th>
                            <th class="text-end">Prix unitaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td class="text-muted"><?= (int) $produit['id'] ?></td>
                            <td><strong><?= htmlspecialchars($produit['nom']) ?></strong></td>
                            <td>
                                <?php 
                                    $badges = [
                                        'nature'   => 'bg-success',
                                        'materiel' => 'bg-info',
                                    ];
                                    $badge = $badges[$produit['type']] ?? 'bg-secondary';
                                    $labels = [
                                        'nature'   => '🌾 Nature',
                                        'materiel' => '🔧 Matériel',
                                    ];
                                    $label = $labels[$produit['type']] ?? $produit['type'];
                                ?>
                                <span class="badge <?= $badge ?>"><?= $label ?></span>
                            </td>
                            <td class="text-end">
                                <?= number_format((float) $produit['prix_unitaire'], 2, ',', ' ') ?> Ar
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <p class="empty-state-text">Aucun produit enregistré</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

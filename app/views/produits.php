<!-- ========== GESTION DES PRODUITS ========== -->
<h2 class="mb-4">📦 Gestion des produits</h2>

<div class="row">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ajouter un produit</h5>
            </div>
            <div class="card-body">
                <form action="/produits/add" method="POST">
                    <!-- Nom du produit -->
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom du produit</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               placeholder="Ex: Riz, Couverture, Don financier" required>
                    </div>
                    <!-- Type de produit -->
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">-- Choisir un type --</option>
                            <option value="nature">🌾 Nature (nourriture, vêtements...)</option>
                            <option value="materiel">🔧 Matériel (outils, tentes...)</option>
                            <option value="argent">💰 Argent (dons financiers)</option>
                        </select>
                    </div>
                    <!-- Prix unitaire -->
                    <div class="mb-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (Ar)</label>
                        <input type="number" class="form-control" id="prix_unitaire" name="prix_unitaire" 
                               step="0.01" min="0" value="0" required>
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
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Liste des produits (<?= count($produits) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($produits)): ?>
                <table class="table table-striped table-hover mb-0">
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
                            <td><?= (int) $produit['id'] ?></td>
                            <td><strong><?= htmlspecialchars($produit['nom']) ?></strong></td>
                            <td>
                                <?php 
                                    // Badge coloré selon le type
                                    $badges = [
                                        'nature'   => 'bg-success',
                                        'materiel' => 'bg-info',
                                        'argent'   => 'bg-warning text-dark',
                                    ];
                                    $badge = $badges[$produit['type']] ?? 'bg-secondary';
                                    $labels = [
                                        'nature'   => '🌾 Nature',
                                        'materiel' => '🔧 Matériel',
                                        'argent'   => '💰 Argent',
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
                <?php else: ?>
                    <div class="p-3 text-muted">Aucun produit enregistré.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

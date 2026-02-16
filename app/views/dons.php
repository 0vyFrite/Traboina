<!-- ========== GESTION DES DONS ========== -->
<h2 class="mb-4">🎁 Gestion des dons</h2>

<div class="row">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ajouter un don</h5>
            </div>
            <div class="card-body">
                <form action="/dons/add" method="POST">
                    <!-- Sélection du produit -->
                    <div class="mb-3">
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
                    <!-- Quantité -->
                    <div class="mb-3">
                        <label for="quantite" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               min="1" value="1" required>
                    </div>
                    <!-- Date du don -->
                    <div class="mb-3">
                        <label for="date_don" class="form-label">Date du don</label>
                        <input type="datetime-local" class="form-control" id="date_don" name="date_don" 
                               value="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>
                    <!-- Bouton soumettre -->
                    <button type="submit" class="btn btn-primary w-100">
                        ➕ Ajouter le don
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Liste des dons ===== -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Liste des dons (<?= count($dons) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($dons)): ?>
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Valeur totale</th>
                            <th>Date du don</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dons as $don): ?>
                        <tr>
                            <td><?= (int) $don['id'] ?></td>
                            <td><strong><?= htmlspecialchars($don['produit_nom']) ?></strong></td>
                            <td>
                                <?php 
                                    $badges = [
                                        'nature'   => 'bg-success',
                                        'materiel' => 'bg-info',
                                        'argent'   => 'bg-warning text-dark',
                                    ];
                                    $badge = $badges[$don['produit_type']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($don['produit_type']) ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark"><?= (int) $don['quantite'] ?></span>
                            </td>
                            <td class="text-end">
                                <?= number_format((float) $don['prix_unitaire'] * (int) $don['quantite'], 2, ',', ' ') ?> Ar
                            </td>
                            <td>
                                <?= date('d/m/Y H:i', strtotime($don['date_don'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="p-3 text-muted">Aucun don enregistré.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

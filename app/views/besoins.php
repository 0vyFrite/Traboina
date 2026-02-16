<!-- ========== GESTION DES BESOINS ========== -->
<h2 class="mb-4">📋 Gestion des besoins</h2>

<div class="row">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ajouter un besoin</h5>
            </div>
            <div class="card-body">
                <form action="/besoins/add" method="POST">
                    <!-- Sélection de la ville -->
                    <div class="mb-3">
                        <label for="ville_id" class="form-label">Ville</label>
                        <select class="form-select" id="ville_id" name="ville_id" required>
                            <option value="">-- Choisir une ville --</option>
                            <?php foreach ($villes as $ville): ?>
                                <option value="<?= (int) $ville['id'] ?>">
                                    <?= htmlspecialchars($ville['nom']) ?> 
                                    (<?= htmlspecialchars($ville['region']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($villes)): ?>
                            <small class="text-danger">
                                Aucune ville. <a href="/villes">Ajouter une ville d'abord</a>.
                            </small>
                        <?php endif; ?>
                    </div>
                    <!-- Sélection du produit -->
                    <div class="mb-3">
                        <label for="produit_id" class="form-label">Produit</label>
                        <select class="form-select" id="produit_id" name="produit_id" required>
                            <option value="">-- Choisir un produit --</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= (int) $produit['id'] ?>">
                                    <?= htmlspecialchars($produit['nom']) ?> 
                                    (<?= htmlspecialchars($produit['type']) ?>)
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
                        <label for="quantite" class="form-label">Quantité nécessaire</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               min="1" value="1" required>
                    </div>
                    <!-- Bouton soumettre -->
                    <button type="submit" class="btn btn-primary w-100">
                        ➕ Ajouter le besoin
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Liste des besoins ===== -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Liste des besoins (<?= count($besoins) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($besoins)): ?>
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ville</th>
                            <th>Région</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th class="text-center">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($besoins as $besoin): ?>
                        <tr>
                            <td><?= (int) $besoin['id'] ?></td>
                            <td><strong><?= htmlspecialchars($besoin['ville_nom']) ?></strong></td>
                            <td><?= htmlspecialchars($besoin['ville_region']) ?></td>
                            <td><?= htmlspecialchars($besoin['produit_nom']) ?></td>
                            <td>
                                <?php 
                                    $badges = [
                                        'nature'   => 'bg-success',
                                        'materiel' => 'bg-info',
                                        'argent'   => 'bg-warning text-dark',
                                    ];
                                    $badge = $badges[$besoin['produit_type']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($besoin['produit_type']) ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark"><?= (int) $besoin['quantite'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="p-3 text-muted">Aucun besoin enregistré.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

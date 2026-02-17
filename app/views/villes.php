<!-- ========== GESTION DES VILLES ========== -->
<div class="page-header">
    <h2 class="mb-1">🏙️ Gestion des villes</h2>
    <p class="text-muted mb-0">Gérer les villes sinistrées bénéficiaires des dons</p>
</div>

<div class="row g-4">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header header-primary">
                <h5>Ajouter une ville</h5>
            </div>
            <div class="card-body">
                <form action="/villes/add" method="POST">
                    <!-- Nom de la ville -->
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la ville</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               placeholder="Ex: Antananarivo" required>
                    </div>
                    <!-- Région -->
                    <div class="mb-3">
                        <label for="region" class="form-label">Région</label>
                        <input type="text" class="form-control" id="region" name="region" 
                               placeholder="Ex: Analamanga" required>
                    </div>
                    <!-- Bouton soumettre -->
                    <button type="submit" class="btn btn-primary w-100">
                        ➕ Ajouter la ville
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : Liste des villes ===== -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Liste des villes</h5>
                <span class="badge bg-secondary"><?= count($villes) ?> ville<?= count($villes) > 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($villes)): ?>
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Région</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($villes as $ville): ?>
                        <tr>
                            <td class="text-muted"><?= (int) $ville['id'] ?></td>
                            <td><strong><?= htmlspecialchars($ville['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($ville['region']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">🏙️</div>
                        <p class="empty-state-text">Aucune ville enregistrée</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

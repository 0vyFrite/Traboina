<!-- ========== GESTION DES VILLES ========== -->
<h2 class="mb-4">🏙️ Gestion des villes</h2>

<div class="row">

    <!-- ===== Colonne gauche : Formulaire d'ajout ===== -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ajouter une ville</h5>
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
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Liste des villes (<?= count($villes) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($villes)): ?>
                <table class="table table-striped table-hover mb-0">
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
                            <td><?= (int) $ville['id'] ?></td>
                            <td><strong><?= htmlspecialchars($ville['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($ville['region']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="p-3 text-muted">Aucune ville enregistrée.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

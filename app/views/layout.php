<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Traboina') ?> - Traboina</title>
    <!-- Bootstrap CSS en LOCAL (hors ligne) -->
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <style>
        /* Style personnalisé minimaliste */
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .card { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .table th { background-color: #e9ecef; }
    </style>
</head>
<body>

    <!-- ========== BARRE DE NAVIGATION ========== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">🤝 Traboina</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">📊 Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/villes">🏙️ Villes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/produits">📦 Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/besoins">📋 Besoins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/dons">🎁 Dons</a>
                    </li>
                </ul>
                <!-- Bouton Dispatch dans la navbar -->
                <form action="/dispatch/run" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-warning btn-sm" 
                            onclick="return confirm('Lancer le dispatch automatique ?')">
                        ⚡ Lancer le Dispatch
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <div class="container mb-5">

        <!-- Messages flash (succès, erreur, info) -->
        <?php if (!empty($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($_GET['info'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                ℹ️ <?= htmlspecialchars($_GET['info']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Le contenu spécifique de chaque page sera injecté ici -->
        <?= $content ?>

    </div>

    <!-- ========== PIED DE PAGE ========== -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <small>Traboina &copy; <?= date('Y') ?> — Système de suivi des dons pour sinistrés</small>
        </div>
    </footer>

    <!-- Bootstrap JS en LOCAL (hors ligne) -->
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

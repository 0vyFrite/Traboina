<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Traboina') ?> - Traboina</title>
    <!-- Google Fonts - Inter (optional, fallback to system fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS en LOCAL (hors ligne) -->
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body>

    <!-- ========== BARRE DE NAVIGATION ========== -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">
                <span style="font-size: 1.5rem;">🤝</span> Traboina
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Tableau de bord' ? 'active' : '' ?>" href="/dashboard">
                            📊 Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Gestion des villes' ? 'active' : '' ?>" href="/villes">
                            🏙️ Villes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Gestion des produits' ? 'active' : '' ?>" href="/produits">
                            📦 Produits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Gestion des besoins' ? 'active' : '' ?>" href="/besoins">
                            📋 Besoins
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Gestion des dons' ? 'active' : '' ?>" href="/dons">
                            🎁 Dons
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Achats via dons financiers' ? 'active' : '' ?>" href="/achats">
                            🛒 Achats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title ?? '') === 'Récapitulatif' ? 'active' : '' ?>" href="/recapitulatif">
                            📊 Récap
                        </a>
                    </li>
                </ul>
                <!-- Bouton Simuler dans la navbar -->
                <form action="/dispatch/simulate" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-primary btn-sm">
                        🔍 Simuler
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <main class="main-content">
        <div class="container">

            <!-- Messages flash (succès, erreur, info) -->
            <?php if (!empty($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show fade-in" role="alert">
                    <span>✅</span>
                    <span><?= htmlspecialchars($_GET['success']) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                    <span>❌</span>
                    <span><?= htmlspecialchars($_GET['error']) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['info'])): ?>
                <div class="alert alert-info alert-dismissible fade show fade-in" role="alert">
                    <span>ℹ️</span>
                    <span><?= htmlspecialchars($_GET['info']) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Le contenu spécifique de chaque page sera injecté ici -->
            <div class="fade-in">
                <?= $content ?>
            </div>

        </div>
    </main>

    <!-- ========== PIED DE PAGE ========== -->
    <footer class="footer-custom">
        <div class="container text-center">
            <small>Traboina &copy; <?= date('Y') ?> — Système de suivi des dons pour sinistrés</small>
            <br>
            <small class="text-muted">Créé par ETU004028 • ETU003897 • ETU004087</small>
        </div>
    </footer>

    <!-- Bootstrap JS en LOCAL (hors ligne) -->
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle : 'AutoShop' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <style>
        .btn-car-blue-solid { background-color: #0d6efd !important; color: #ffffff !important; border: none; transition: all 0.3s ease; }
        .btn-car-blue-solid:hover { background-color: #0b5ed7 !important; color: #ffffff !important; }
        :root { --car-red: #dc3545; --car-blue: #0d6efd; }
        .text-car-blue { color: var(--car-blue) !important; }
        .btn-car-blue { background-color: transparent; color: var(--car-blue); border: 2px solid var(--car-blue); transition: all 0.3s ease; }
        .btn-car-blue:hover { background-color: var(--car-blue); color: white; }
        .btn-animated { transition: all 0.3s ease; }
        .btn-animated:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
        .text-car-red { color: var(--car-red) !important; }
        .btn-car-red { background-color: var(--car-red); color: white; border: none; transition: all 0.3s ease; }
        .btn-car-red:hover { background-color: #bd2130; color: white; transform: translateY(-2px); }
        .card-vehicle { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-vehicle:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand text-car-red fw-bold fs-3" href="index.php?action=accueil">
                <i class="fa-solid fa-car"></i> AUTO<span class="text-white">SHOP</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?= (!isset($_GET['action']) || $_GET['action'] === 'accueil') ? 'active text-car-red' : '' ?>" href="index.php?action=accueil">
                            <i class="fa-solid fa-house me-1"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?= ($_GET['action'] ?? '') === 'catalogue-vehicules' ? 'active text-car-red' : '' ?>" href="index.php?action=catalogue-vehicules">
                            <i class="fa-solid fa-car-side me-1"></i> Véhicules
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?= ($_GET['action'] ?? '') === 'catalogue-pieces' ? 'active text-car-red' : '' ?>" href="index.php?action=catalogue-pieces">
                            <i class="fa-solid fa-wrench me-1"></i> Pièces
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?= ($_GET['action'] ?? '') === 'panier' ? 'active text-car-red' : '' ?>" href="index.php?action=panier">
                            <i class="fa-solid fa-cart-shopping"></i> Panier
                            <?php if (!empty($_SESSION['panier'])): ?>
                                <span class="badge bg-danger rounded-pill"><?= count($_SESSION['panier']) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <li class="nav-item ms-lg-3">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="dropdown">
                                <button class="btn btn-outline-light btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                    <i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($_SESSION['user_prenom'] ?? 'Utilisateur') ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item text-danger fw-bold small" href="index.php?action=deconnexion"><i class="fa-solid fa-power-off me-2"></i>Déconnexion</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a class="btn btn-car-red btn-sm rounded-pill px-4 fw-bold shadow-sm" href="index.php?action=connexion">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Connexion
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php if (!empty($flashMessage)): ?>
        <div class="container mt-3" id="flash-container">
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($flashMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <main>
        <?= $content; ?>
    </main>

    <footer class="bg-dark text-white text-center py-4 border-top border-secondary">
       <p class="mb-0">&copy; <?= date('Y') ?> AutoShop</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var alertElement = document.querySelector('.alert-success');
            if (alertElement) {
                setTimeout(function() {
                    var bsAlert = new bootstrap.Alert(alertElement);
                    bsAlert.close();
                }, 4000);
            }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .dashboard-card { transition: transform 0.2s; border: none; border-radius: 15px; }
        .dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15)!important; }
        .toast-container { z-index: 1055; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-shield-lock-fill text-warning me-2"></i> AutoShop Admin
        </a>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm">Déconnexion</a>
    </div>
</nav>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <?php if (isset($_GET['status'])): ?>
    <div id="liveToast" class="toast show align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <?php echo ucfirst($_GET['status']); ?> : Opération effectuée avec succès !
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <script>
        setTimeout(function() {
            var toastEl = document.getElementById('liveToast');
            var toast = new bootstrap.Toast(toastEl);
            toast.hide();
        }, 4000);
    </script>
    <?php endif; ?>
</div>

<div class="container">
    <div class="text-center my-5">
        <div class="display-1 text-primary"><i class="bi bi-gear-wide-connected"></i></div>
        <h2 class="fw-bold mt-3">Administration Système</h2>
        <p class="text-muted">Gérez vos stocks, véhicules et accès collaborateurs</p>
    </div>

    <h5 class="mb-3 mt-4 text-muted fw-bold">Actions Rapides</h5>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm p-4 text-center">
                <i class="bi bi-plus-circle-fill text-primary fs-1"></i>
                <a href="ajouter_piece.php" class="btn btn-primary mt-3 w-100">Ajouter une pièce</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm p-4 text-center">
                <i class="bi bi-car-front-fill text-secondary fs-1"></i>
                <a href="ajouter_vehicule.php" class="btn btn-secondary mt-3 w-100">Ajouter un véhicule</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm p-4 text-center">
                <i class="bi bi-person-plus-fill text-success fs-1"></i>
                <a href="Collaborateurs/liste.php" class="btn btn-success mt-3 w-100">Gérer les collaborateurs</a>
            </div>
        </div>
    </div>

    <h5 class="mb-3 text-muted fw-bold">Gestion des Stocks</h5>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card dashboard-card shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                <div class="ps-2"><i class="bi bi-tools text-warning me-2"></i><strong>Pièces détachées</strong></div>
                <a href="liste_stocks.php" class="btn btn-outline-warning btn-sm px-3">Gérer</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card dashboard-card shadow-sm p-3 d-flex flex-row align-items-center justify-content-between">
                <div class="ps-2"><i class="bi bi-speedometer2 text-info me-2"></i><strong>Véhicules</strong></div>
                <a href="liste_vehicules.php" class="btn btn-outline-info btn-sm px-3">Gérer</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
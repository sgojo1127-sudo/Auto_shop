<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Pièce - AutoShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; }
        .btn-modern { padding: 10px 20px; font-weight: 600; }
    </style>
</head>
<body class="bg-light py-5">
<div class="container col-md-6">
    <div class="card shadow-lg border-0 p-5">
        <h3 class="mb-4 text-primary fw-bold"><i class="bi bi-gear-wide-connected"></i> Nouvelle Pièce</h3>
        
        <form action="traitement_piece.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-muted">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    <?php
                    $cats = $db->query("SELECT * FROM categories")->fetchAll();
                    foreach ($cats as $c) echo "<option value='".$c['id']."'>".htmlspecialchars($c['nom'])."</option>";
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted">Nom de la pièce</label>
                <input type="text" name="nom" class="form-control" placeholder="ex: Plaquettes de frein" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Référence</label>
                    <input type="text" name="reference" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Marque compatible</label>
                    <input type="text" name="marque" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Quantité</label>
                    <input type="number" name="quantite" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Prix ($)</label>
                    <input type="number" step="0.01" name="prix" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted">Nom de la photo</label>
                <input type="text" name="photo" class="form-control" placeholder="ex: piece.jpg" required>
            </div>

            <div class="mb-4">
                <label class="form-label text-muted">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="liste_stocks.php" class="btn btn-outline-secondary btn-modern">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary btn-modern px-5">
                    <i class="bi bi-plus-circle"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
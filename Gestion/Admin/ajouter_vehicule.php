<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

// Traitement de l'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Utilisation des backticks `` `photo principale` `` indispensable à cause de l'espace dans le nom de la colonne
    $sql = "INSERT INTO vehicules (marque, modele, annee, kilometrage, prix, carburant, transmission, couleur, `photo principale`, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $_POST['marque'], 
        $_POST['modele'], 
        $_POST['annee'], 
        $_POST['kilometrage'], 
        $_POST['prix'], 
        $_POST['carburant'], 
        $_POST['transmission'], 
        $_POST['couleur'], 
        $_POST['photo'], // C'est ici que tu envoies le nom du fichier
        $_POST['description']
    ]);
    header('Location: liste_vehicules.php?status=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; }
        .btn-modern { padding: 10px 20px; font-weight: 600; }
    </style>
</head>
<body class="bg-light py-5">
<div class="container col-md-8">
    <div class="card shadow-lg border-0 p-5">
        <h3 class="mb-4 text-primary fw-bold"><i class="bi bi-car-front"></i> Nouveau Véhicule</h3>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Marque</label>
                    <input type="text" name="marque" class="form-control" placeholder="ex: Toyota" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Modèle</label>
                    <input type="text" name="modele" class="form-control" placeholder="ex: Corolla" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted">Année</label>
                    <input type="number" name="annee" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted">Kilométrage</label>
                    <input type="number" name="kilometrage" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted">Prix ($)</label>
                    <input type="number" step="0.01" name="prix" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Carburant</label>
                    <select name="carburant" class="form-select">
                        <option>Essence</option><option>Diesel</option><option>Hybride</option><option>Électrique</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Transmission</label>
                    <select name="transmission" class="form-select">
                        <option>Manuelle</option><option>Automatique</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Couleur</label>
                    <input type="text" name="couleur" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Nom de la photo</label>
                    <input type="text" name="photo" class="form-control" placeholder="ex: corolla.jpg">
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="liste_vehicules.php" class="btn btn-outline-secondary btn-modern">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary btn-modern px-5">
                    <i class="bi bi-check2-circle"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
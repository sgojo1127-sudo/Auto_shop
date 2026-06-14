<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste_vehicules.php');
    exit();
}

// 1. Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE vehicules SET marque=?, modele=?, annee=?, prix=?, description=?, photo=? WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $_POST['marque'], 
        $_POST['modele'], 
        $_POST['annee'], 
        $_POST['prix'], 
        $_POST['description'], 
        $_POST['photo'], 
        $id
    ]);
    header('Location: liste_vehicules.php?status=updated');
    exit();
}

// 2. Chargement des données actuelles
$v = $db->prepare("SELECT * FROM vehicules WHERE id = ?");
$v->execute([$id]);
$vehicule = $v->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container col-md-6">
    <form method="POST" class="card p-4 shadow-sm">
        <h4 class="mb-4">Modifier le véhicule : <?= htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']) ?></h4>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Marque</label>
                <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($vehicule['marque']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Modèle</label>
                <input type="text" name="modele" class="form-control" value="<?= htmlspecialchars($vehicule['modele']) ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Année</label>
                <input type="number" name="annee" class="form-control" value="<?= $vehicule['annee'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Prix</label>
                <input type="number" step="0.01" name="prix" class="form-control" value="<?= $vehicule['prix'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Nom de la photo (ex: porsche.jpg)</label>
            <input type="text" name="photo" class="form-control" value="<?= htmlspecialchars($vehicule['photo']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($vehicule['description']) ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-warning w-100">Enregistrer les modifications</button>
        <a href="liste_vehicules.php" class="btn btn-link w-100">Annuler</a>
    </form>
</div>
</body>
</html>
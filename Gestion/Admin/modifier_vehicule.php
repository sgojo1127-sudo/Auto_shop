<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

$id = $_GET['id'] ?? null;
$stmt = $db->prepare("SELECT *, `photo_principale` as photo_principale FROM vehicules WHERE id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$v) {
    die("Véhicule non trouvé.");
}

// 2. Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE vehicules SET marque=?, modele=?, annee=?, kilometrage=?, prix=?, carburant=?, transmission=?, couleur=?, `photo principale`=?, description=? WHERE id=?";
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
        $_POST['photo'], 
        $_POST['description'], 
        $id
    ]);
    header('Location: liste_vehicules.php?status=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier : <?= htmlspecialchars($v['marque'] . ' ' . $v['modele']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="POST" class="card p-4 shadow-sm border-0">
                <h4 class="mb-4 text-center">Modifier : <?= htmlspecialchars($v['marque'] . ' ' . $v['modele']) ?></h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Marque</label>
                        <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($v['marque']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Modèle</label>
                        <input type="text" name="modele" class="form-control" value="<?= htmlspecialchars($v['modele']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Année</label>
                        <input type="number" name="annee" class="form-control" value="<?= (int)$v['annee'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kilométrage</label>
                        <input type="number" name="kilometrage" class="form-control" value="<?= (int)$v['kilometrage'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Prix ($)</label>
                        <input type="number" step="0.01" name="prix" class="form-control" value="<?= (float)$v['prix'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Carburant</label>
                        <select name="carburant" class="form-select">
                            <?php foreach(['Essence', 'Diesel', 'Hybride', 'Électrique'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($v['carburant'] == $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Transmission</label>
                        <select name="transmission" class="form-select">
                            <?php foreach(['Manuelle', 'Automatique'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($v['transmission'] == $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Couleur</label>
                        <input type="text" name="couleur" class="form-control" value="<?= htmlspecialchars($v['couleur']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nom de la photo</label>
                        <input type="text" name="photo" class="form-control" value="<?= htmlspecialchars($v['photo_principale'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($v['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning w-100 py-2">Enregistrer les modifications</button>
                <a href="liste_vehicules.php" class="btn btn-link text-secondary w-100 mt-2">Annuler</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
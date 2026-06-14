<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste_stocks.php');
    exit();
}

// 1. Traitement du formulaire quand on clique sur "Enregistrer"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE pieces SET categorie_id=?, nom=?, reference=?, marque_compatible=?, quantite_stock=?, prix=?, description=?, photo=? WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $_POST['categorie_id'], 
        $_POST['nom'], 
        $_POST['reference'], 
        $_POST['marque'], 
        $_POST['quantite'], 
        $_POST['prix'], 
        $_POST['description'], 
        $_POST['photo'], 
        $id
    ]);
    header('Location: liste_stocks.php?status=updated');
    exit();
}

// 2. Chargement des données actuelles pour remplir le formulaire
$p = $db->prepare("SELECT * FROM pieces WHERE id = ?");
$p->execute([$id]);
$piece = $p->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une Pièce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container col-md-6">
    <form method="POST" class="card p-4 shadow-sm">
        <h4 class="mb-4">Modifier la pièce : <?= htmlspecialchars($piece['nom']) ?></h4>
        
        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie_id" class="form-select">
                <?php
                $cats = $db->query("SELECT * FROM categories")->fetchAll();
                foreach ($cats as $c) {
                    $selected = ($c['id'] == $piece['categorie_id']) ? 'selected' : '';
                    echo "<option value='".$c['id']."' $selected>".$c['nom']."</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($piece['nom']) ?>" required>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Référence</label>
                <input type="text" name="reference" class="form-control" value="<?= htmlspecialchars($piece['reference']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Marque</label>
                <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($piece['marque_compatible']) ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Quantité</label>
                <input type="number" name="quantite" class="form-control" value="<?= $piece['quantite_stock'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Prix</label>
                <input type="number" step="0.01" name="prix" class="form-control" value="<?= $piece['prix'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Nom de la photo (ex: photo.jpg)</label>
            <input type="text" name="photo" class="form-control" value="<?= htmlspecialchars($piece['photo']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($piece['description']) ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-warning w-100">Enregistrer les modifications</button>
        <a href="liste_stocks.php" class="btn btn-link w-100">Annuler</a>
    </form>
</div>
</body>
</html>
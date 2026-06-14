<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

// Requête sécurisée
$stmt = $db->query("SELECT * FROM vehicules");
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Véhicules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Liste des véhicules</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="card shadow-sm p-3">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Photo</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Année</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($vehicules): ?>
                    <?php foreach ($vehicules as $v): ?>
                    <tr>
                      <td>
    <img src="../../uploads/<?= htmlspecialchars($v['photo_principale']) ?>" 
         alt="Photo" 
         style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
</td>
                        <td><?= htmlspecialchars($v['marque']) ?></td>
                        <td><?= htmlspecialchars($v['modele']) ?></td>
                        <td><?= htmlspecialchars($v['annee']) ?></td>
                        <td><?= number_format($v['prix'], 2) ?> $</td>
                        <td>
                            <a href="modifier_vehicule.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="supprimer_vehicule.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Aucune donnée.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
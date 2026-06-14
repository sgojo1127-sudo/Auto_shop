<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

// 1. DÉFINITION DE LA VARIABLE $pieces (c'est ce qui manquait !)
$pieces = $db->query("SELECT p.*, c.nom as nom_categorie FROM pieces p 
                      JOIN categories c ON p.categorie_id = c.id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Stocks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Liste des pièces en stock</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="card shadow-sm p-3">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Référence</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pieces)): ?>
                    <?php foreach ($pieces as $p): ?>
                    <tr>
                        <td>
                            <img src="../../uploads/<?= htmlspecialchars($p['photo']) ?>" 
                                 alt="Photo" 
                                 style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= htmlspecialchars($p['reference']) ?></td>
                        <td><?= htmlspecialchars($p['nom_categorie']) ?></td>
                        <td><?= number_format($p['prix'], 2) ?> $</td>
                        <td><?= htmlspecialchars($p['quantite_stock']) ?></td>
                        <td>
                            <a href="modifier_piece.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="supprimer_piece.php?id=<?= $p['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Confirmer la suppression ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Aucune pièce trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
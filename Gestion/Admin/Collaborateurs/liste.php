<?php
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';
checkRole('admin');

// Récupération des collaborateurs ayant un rôle défini
$query = "SELECT * FROM utilisateurs WHERE role IS NOT NULL AND role != '' ORDER BY nom ASC";
$collaborateurs = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Collaborateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
<div class="container col-md-10">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-people"></i> Liste des Collaborateurs</h3>
        <div>
            <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Nouveau Collaborateur</a>
            <a href="../dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($collaborateurs as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td>
                        <select class="form-select form-select-sm" onchange="window.location.href='modifier_droits.php?id=<?= $c['id'] ?>&role='+this.value">
                            <option value="technicien" <?= $c['role']=='technicien'?'selected':'' ?>>Technicien</option>
                            <option value="secretaire" <?= $c['role']=='secretaire'?'selected':'' ?>>Secrétaire</option>
                            <option value="admin" <?= $c['role']=='admin'?'selected':'' ?>>Admin</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <a href="supprimer.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Confirmer la suppression ?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
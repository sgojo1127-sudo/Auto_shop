<?php
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';
checkRole('admin');

$id = $_GET['id'] ?? null;
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u) { die("Collaborateur non trouvé."); }
?>
<div class="card shadow-sm border-0 p-4">
    <form action="modifier.php" method="POST">
        <input type="hidden" name="id" value="<?= $u['id'] ?>">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($u['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($u['prenom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Rôle</label>
            <select name="role" class="form-select">
                <option value="technicien" <?= $u['role']=='technicien'?'selected':'' ?>>Technicien</option>
                <option value="secretaire" <?= $u['role']=='secretaire'?'selected':'' ?>>Secrétaire</option>
                <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning w-100">Enregistrer les modifications</button>
    </form>
</div>
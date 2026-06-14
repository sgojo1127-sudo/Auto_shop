<?php
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';
checkRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email  = $_POST['email'];
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role   = $_POST['role'];

    $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES (?, ?, ?, ?, ?, 'actif')");
    
    if ($stmt->execute([$nom, $prenom, $email, $pass, $role])) {
        header('Location: liste.php?status=added');
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Erreur lors de l'ajout.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un collaborateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; }
    </style>
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 500px;">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="mb-4 text-center fw-bold"><i class="bi bi-person-plus"></i> Ajouter un collaborateur</h4>
        <?php echo $message; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-select">
                    <option value="technicien">Technicien</option>
                    <option value="secretaire">Secrétaire</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Enregistrer</button>
            <a href="liste.php" class="btn btn-outline-secondary w-100 mt-2">Retour</a>
        </form>
    </div>
</div>
</body>
</html>
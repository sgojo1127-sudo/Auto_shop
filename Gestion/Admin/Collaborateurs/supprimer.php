<?php
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';
checkRole('admin');

// 1. Récupération de l'ID via l'URL
$id = $_GET['id'] ?? null;

if ($id) {
    // 2. Préparation et exécution de la suppression
    $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
}

// 3. Redirection vers la liste avec un signalement de succès
header('Location: liste.php?status=deleted');
exit();
?>
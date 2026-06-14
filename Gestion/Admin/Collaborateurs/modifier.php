<?php
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE utilisateurs SET nom=?, prenom=?, email=?, role=? WHERE id=?");
    $stmt->execute([
        $_POST['nom'], 
        $_POST['prenom'], 
        $_POST['email'], 
        $_POST['role'], 
        $_POST['id']
    ]);
    header('Location: liste.php?status=updated');
    exit();
}
?>
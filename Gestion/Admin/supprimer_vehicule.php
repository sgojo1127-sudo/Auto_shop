<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

if (isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM vehicules WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: liste_vehicules.php?status=deleted');
    exit();
}
?>
<?php
// On remonte de deux niveaux (Collaborateurs -> Admin -> Gestion) 
// pour atteindre le dossier 'includes' à la racine du projet.
require_once '../../includes/auth_check.php';
require_once '../../includes/db_config.php';

// Sécurité : Vérification que l'utilisateur est bien un administrateur
checkRole('admin');

// Récupération des paramètres envoyés par le menu déroulant via l'URL
$id = $_GET['id'] ?? null;
$nouveau_role = $_GET['role'] ?? null;

// Exécution de la requête de mise à jour si les données sont valides
if ($id && $nouveau_role) {
    try {
        $stmt = $db->prepare("UPDATE utilisateurs SET role = ? WHERE id = ?");
        $stmt->execute([$nouveau_role, $id]);
    } catch (PDOException $e) {
        // En cas d'erreur de base de données
        error_log("Erreur modification rôle : " . $e->getMessage());
    }
}

// Redirection immédiate vers la liste pour rafraîchir l'affichage
header('Location: liste.php?status=updated');
exit();
?>
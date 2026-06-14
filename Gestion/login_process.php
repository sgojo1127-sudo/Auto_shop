<?php
session_start();
// On remonte d'un dossier pour atteindre Connexion.php
require_once '../Connexion.php'; 

$connexionObj = new Connexion();
$db = $connexionObj->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification du mot de passe (si tu utilises password_hash, utilise password_verify)
    // Ici on suppose que le mot de passe est stocké directement comme dans ton ancienne BDD
    if ($user && ($password === $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['role'] = $user['role']; // 'admin', 'secretaire' ou 'technicien'

        // Redirection selon le rôle
        switch ($user['role']) {
            case 'admin':
                header('Location: Admin/dashboard.php');
                break;
            case 'secretaire':
                header('Location: Secretaire/dashboard.php');
                break;
            case 'technicien':
                header('Location: Technicien/dashboard.php');
                break;
            default:
                echo "Rôle inconnu.";
                break;
        }
        exit();
    } else {
        echo "Email ou mot de passe incorrect.";
    }
}
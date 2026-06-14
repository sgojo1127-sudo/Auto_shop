<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification de sécurité
    $categorie_id = $_POST['categorie_id'] ?? null;
    $nom          = $_POST['nom'] ?? '';
    $reference    = $_POST['reference'] ?? '';
    $marque       = $_POST['marque'] ?? '';
    $quantite     = $_POST['quantite'] ?? 0;
    $prix         = $_POST['prix'] ?? 0;
    $description  = $_POST['description'] ?? '';
    $photo        = $_POST['photo'] ?? 'default.jpg'; // Récupération de la photo

    // Insertion avec la colonne photo
    $sql = "INSERT INTO pieces (categorie_id, nom, reference, marque_compatible, quantite_stock, prix, description, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$categorie_id, $nom, $reference, $marque, $quantite, $prix, $description, $photo])) {
        header('Location: dashboard.php?status=success');
        exit();
    } else {
        echo "Erreur lors de l'enregistrement.";
    }
}
?>
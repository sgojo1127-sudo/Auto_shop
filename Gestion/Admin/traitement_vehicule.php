<?php
// 1. Sécurité : Vérifier la session et inclure la connexion
require_once '../includes/auth_check.php';
require_once '../includes/db_config.php';

// Seul un admin doit pouvoir ajouter des véhicules
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. Récupération et nettoyage des données
    $marque       = $_POST['marque'];
    $modele       = $_POST['modele'];
    $annee        = $_POST['annee'];
    $kilometrage  = $_POST['kilometrage'];
    $carburant    = $_POST['carburant'];
    $transmission = $_POST['transmission'];
    $couleur      = $_POST['couleur'];
    $prix         = $_POST['prix'];
    $description  = $_POST['description'];
    $photo        = $_POST['photo'];

    // 3. Préparation de la requête SQL
    $sql = "INSERT INTO vehicules (marque, modele, annee, kilometrage, carburant, transmission, couleur, prix, description, photo_principale) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);

    // 4. Exécution
    try {
        $stmt->execute([
            $marque, $modele, $annee, $kilometrage, $carburant, 
            $transmission, $couleur, $prix, $description, $photo
        ]);
        
        // Redirection avec un message de succès
        header('Location: dashboard.php?status=success');
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement : " . $e->getMessage());
    }
} else {
    // Si on accède à cette page sans passer par le formulaire
    header('Location: ajouter_vehicule.php');
    exit();
}
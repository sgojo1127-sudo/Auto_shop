<?php
// On remonte de deux niveaux pour atteindre le fichier Connexion.php à la racine
require_once __DIR__ . '/../../Connexion.php';

try {
    // Initialisation de l'objet de connexion
    $connexionObj = new Connexion();
    $db = $connexionObj->getConnection();
} catch (Exception $e) {
    // En cas d'erreur de connexion, on arrête tout et on affiche le problème
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
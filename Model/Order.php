<?php

class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }
    public function create($userId, $total) {
        $sql = "INSERT INTO commandes (utilisateur_id, total, statut, created_at) 
                VALUES (?, ?, 'en_attente', NOW())";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId, $total]);
        
        return $this->conn->lastInsertId();
    }

    public function addDetail($commandeId, $type, $produitId, $quantite, $prix) {
        $sql = "INSERT INTO details_commandes (commande_id, type_produit, produit_id, quantite, prix_unitaire) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$commandeId, $type, $produitId, $quantite, $prix]);
    }

    public function updateStatus($commandeId, $statut) {
        $sql = "UPDATE commandes SET statut = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$statut, $commandeId]);
    }
    
    public function recordPayment($commandeId, $userId, $montant) {
        $sql = "INSERT INTO paiements (commande_id, utilisateur_id, montant, statut_paiement, date_paiement) 
                VALUES (?, ?, ?, 'succès', NOW())";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$commandeId, $userId, $montant]);
    }
}
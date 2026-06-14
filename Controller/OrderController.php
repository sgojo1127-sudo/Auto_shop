<?php
require_once 'Model/Order.php';

class OrderController {
    private $db;
    private $orderModel;

    public function __construct($db) {
        $this->db = $db;
        $this->orderModel = new Order($db);
    }

    public function createOrder() {
        if (empty($_SESSION['panier'])) {
            header('Location: index.php?action=panier');
            exit();
        }

        $total = 0;
        foreach ($_SESSION['panier'] as $item) {
            $table = ($item['type'] === 'vehicule') ? 'vehicules' : 'piecesS'; 
            $stmt = $this->db->prepare("SELECT prix FROM $table WHERE id = ?");
            $stmt->execute([$item['id']]);
            $prix = $stmt->fetchColumn();
            if ($prix !== false) {
                $total += ($prix * $item['quantite']);
            }
        }
        $commande_id = $this->orderModel->create($_SESSION['user_id'], $total, 'Carte Bancaire');
        
        $_SESSION['commande_en_cours'] = $commande_id;
        $_SESSION['total_a_payer'] = $total;

        header('Location: index.php?action=choisir-paiement');
        exit();
    }

    public function processPayment() {
        $commande_id = $_SESSION['commande_en_cours'] ?? null;
        
        if (!$commande_id) {
            header('Location: index.php?action=panier');
            exit();
        }
        $paiement_reussi = true; 

        if ($paiement_reussi) {
            $this->orderModel->updateStatus($commande_id, 'Validée');
            $stmt = $this->db->prepare("INSERT INTO paiements (commande_id, transaction_ref, montant, statut_paiement) VALUES (?, ?, ?, 'Succès')");
            $stmt->execute([$commande_id, 'TXN-' . uniqid(), $_SESSION['total_a_payer']]);
            $_SESSION['flash_message'] = "Félicitations ! Votre paiement a été traité avec succès.";
            unset($_SESSION['panier'], $_SESSION['commande_en_cours'], $_SESSION['total_a_payer']);

            header('Location: index.php?action=accueil');
        } else {
            header('Location: index.php?action=choisir-paiement&error=echec');
        }
        exit();
    }
}
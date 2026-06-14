<?php

require_once 'Model/Part.php';

class PartController {

    private $db;
    private $partModel;

    public function __construct($db) {
        $this->db = $db;
        $this->partModel = new Part($db);
    }

    // LISTE DES PIÈCES
    public function list() {
        $search = $_GET['search'] ?? '';
        $prix_max = $_GET['prix_max'] ?? '';

        $parts = $this->partModel->getAll($search, $prix_max);

        require_once 'View/parts/list.php';
    }
    public function show() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=catalogue-pieces");
            exit();
        }
        $part = $this->partModel->getById($id);

        if ($part) {
            require_once 'View/parts/detail.php';
        } else {
            echo "Pièce introuvable.";
        }
    }
}
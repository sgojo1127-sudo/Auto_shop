<?php
class Vehicle {
    private $conn;
    private $table_name = "vehicules";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getRecent($limit = 3) {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll($filters = []) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        
        if (!empty($filters['marque'])) {
            $query .= " AND marque LIKE :marque";
        }
        if (!empty($filters['prix_max'])) {
            $query .= " AND prix <= :prix_max";
        }
        if (!empty($filters['carburant'])) {
            $query .= " AND carburant = :carburant";
        }

        $query .= " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);

        if (!empty($filters['marque'])) {
            $marqueParam = "%" . $filters['marque'] . "%";
            $stmt->bindParam(':marque', $marqueParam);
        }
        if (!empty($filters['prix_max'])) {
            $stmt->bindParam(':prix_max', $filters['prix_max']);
        }
        if (!empty($filters['carburant'])) {
            $stmt->bindParam(':carburant', $filters['carburant']);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
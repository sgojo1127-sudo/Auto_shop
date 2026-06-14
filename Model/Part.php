<?php

class Part {

    private $conn;
    private $table_name = "pieces";

    public function __construct($db) {
        $this->conn = $db;
    }
    public function getAll($search = '', $prix_max = '') {

        $sql = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND nom LIKE ?";
            $params[] = "%$search%";
        }

        if (!empty($prix_max)) {
            $sql .= " AND prix <= ?";
            $params[] = $prix_max;
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getPopular($limit = 4) {
        $sql = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table_name . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
} 
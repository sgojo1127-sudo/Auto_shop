<?php

class VehicleController {
    private $vehicleModel;

    public function __construct($db) {
        require_once 'Model/Vehicle.php';
        $this->vehicleModel = new Vehicle($db);
    }

    public function list() {
        $filters = [
            'marque' => $_GET['marque'] ?? '',
            'prix_max' => $_GET['prix_max'] ?? '',
            'carburant' => $_GET['carburant'] ?? ''
        ];
        $vehicles = $this->vehicleModel->getAll($filters);
        $pageTitle = "Catalogue Véhicules - AutoShop";
        require 'View/vehicles/list.php';
    }

    public function detail() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$id) {
            header('Location: index.php?action=catalogue-vehicules');
            exit();
        }

        $vehicle = $this->vehicleModel->getById($id);

        if (!$vehicle) {
            header('Location: index.php?action=catalogue-vehicules');
            exit();
        }

        $pageTitle = $vehicle['marque'] . " " . $vehicle['modele'] . " - AutoShop";
        require 'View/vehicles/detail.php';
    }
}
<?php

class HomeController {

    private $vehicleModel;
    private $partModel;

    public function __construct($db) {
        require_once 'Model/Vehicle.php';
        require_once 'Model/Part.php';

        $this->vehicleModel = new Vehicle($db);
        $this->partModel = new Part($db);
    }

    public function index() {
        $recentVehicles = $this->vehicleModel->getRecent(3);
        $popularParts = $this->partModel->getPopular(4);
        $pageTitle = "Accueil - AutoShop";
        require 'View/home.php';
    }
}
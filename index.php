<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'Connexion.php';
$connexionObj = new Connexion();
$db = $connexionObj->getConnection();
$action = $_GET['action'] ?? 'accueil';
$content = "";
$flashMessage = "";
if (isset($_SESSION['flash_message'])) {
    $flashMessage = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}

switch ($action) {
    case 'accueil':
        require_once 'Controller/HomeController.php';
        $controller = new HomeController($db);
        ob_start();
        $controller->index();
        $content = ob_get_clean();
        break;
    case 'catalogue-vehicules':
        require_once 'Controller/VehicleController.php';
        $controller = new VehicleController($db);
        ob_start();
        $controller->list();
        $content = ob_get_clean();
        break;

    case 'vehicule-detail':
        require_once 'Controller/VehicleController.php';
        $controller = new VehicleController($db);
        ob_start();
        $controller->detail();
        $content = ob_get_clean();
        break;
    case 'panier-resumer':
        require_once 'Controller/OrderController.php';
        $controller = new OrderController($db);
        ob_start();
        $controller->showCart();
        $content = ob_get_clean();
        break;

    case 'valider-panier':
        require_once 'Controller/OrderController.php';
        $controller = new OrderController($db);
        $controller->createOrder(); 
        exit();

    case 'choisir-paiement':
        $pageTitle = "Paiement - AutoShop";
        ob_start();
        require 'View/order/checkout.php';
        $content = ob_get_clean();
        break;

    case 'traiter-paiement':
        require_once 'Controller/OrderController.php';
        $controller = new OrderController($db);
        $controller->processPayment();
        exit();

    case 'catalogue-pieces':
        require_once 'Controller/PartController.php';
        $controller = new PartController($db);
        ob_start();
        $controller->list();
        $content = ob_get_clean();
        break;

    case 'detail-piece':
        require_once 'Controller/PartController.php';
        $controller = new PartController($db);
        ob_start();
        $controller->show();
        $content = ob_get_clean();
        break;
    case 'reserver':
        $id = $_GET['id'] ?? null;
        $type = $_GET['type'] ?? 'vehicule';
        if ($id) {
            if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
            $exists = false;
            foreach ($_SESSION['panier'] as $item) {
                if ($item['id'] == $id && $item['type'] == $type) { $exists = true; break; }
            }
            if (!$exists) $_SESSION['panier'][] = ['id' => $id, 'type' => $type, 'quantite' => 1];
            echo json_encode(['success' => true, 'count' => count($_SESSION['panier'])]);
        } else {
            echo json_encode(['success' => false]);
        }
        exit(); 

    case 'panier':
        $pageTitle = "Mon Panier - AutoShop";
        ob_start();
        require 'View/panier.php';
        $content = ob_get_clean();
        break;

    case 'supprimer-panier':
        $index = $_GET['index'] ?? null;
        if (isset($_SESSION['panier'][$index])) {
            array_splice($_SESSION['panier'], $index, 1);
        }
        header("Location: index.php?action=panier");
        exit();
    case 'inscription':
        require_once 'Controller/AuthController.php';
        $controller = new AuthController($db);
        ob_start();
        $controller->register();
        $content = ob_get_clean();
        break;

    case 'connexion':
        require_once 'Controller/AuthController.php';
        $controller = new AuthController($db);
        ob_start();
        $controller->login();
        $content = ob_get_clean();
        break;

    case 'deconnexion':
        require_once 'Controller/AuthController.php';
        $controller = new AuthController($db);
        $controller->logout();
        break;

    default:
        header("Location: index.php?action=accueil");
        exit();
}
require_once 'View/layout/app.php';
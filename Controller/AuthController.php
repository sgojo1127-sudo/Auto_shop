<?php

class AuthController {
    private $userModel;

    public function __construct($db) {
        require_once 'Model/User.php';
        $this->userModel = new User($db);
    }
    public function login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';

            if (!empty($email) && !empty($password)) {
                $user = $this->userModel->getByEmail($email);
                if ($user && ($password === $user['mot_de_passe'] || password_verify($password, $user['mot_de_passe']))) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_photo'] = $user['photo_profil']; 

                    if (isset($_SESSION['redirect_after_login'])) {
                        $target = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']); 
                        header("Location: index.php?action=" . $target);
                    } else {
                        header('Location: index.php?action=accueil');
                    }
                    exit();
                } else { 
                    $error = "Identifiants incorrects."; 
                }
            } else { 
                $error = "Veuillez remplir tous les champs."; 
            }
        }
        $pageTitle = "Connexion - AutoShop";
        require 'View/login.php'; 
    }

    // Gestion de l'Inscription
    public function register() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']); 
            
            $photo_name = isset($_POST['predefined_avatar']) ? $_POST['predefined_avatar'] : 'avatar1.png'; 

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['avatar']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed)) {
                    $photo_name = time() . '_' . $filename; 
                    move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $photo_name);
                }
            }

            if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password)) {
                if ($this->userModel->getByEmail($email)) {
                    $error = "Cet email est déjà utilisé.";
                } else {
                    $query = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, photo) VALUES (:nom, :prenom, :email, :password, :photo)";
                    $stmt = $this->userModel->getConnexion()->prepare($query); 
                    $stmt->execute([
                        ':nom' => $nom, 
                        ':prenom' => $prenom, 
                        ':email' => $email, 
                        ':password' => $password, 
                        ':photo' => $photo_name
                    ]);

                    $user = $this->userModel->getByEmail($email);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_photo'] = $user['photo_profil'];

                    if (isset($_SESSION['redirect_after_login'])) {
                        $target = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']); 
                        header("Location: index.php?action=" . $target);
                    } else {
                        header('Location: index.php?action=accueil');
                    }
                    exit();
                }
            } else { 
                $error = "Tous les champs sont obligatoires."; 
            }
        }
        $pageTitle = "Inscription - AutoShop";
        require 'View/registre.php'; 
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=accueil');
        exit();
    }
}
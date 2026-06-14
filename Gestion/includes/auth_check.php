<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
function checkRole($roleAutorise) {
    if ($_SESSION['role'] !== $roleAutorise) {
        die("Accès interdit : vous n'avez pas les droits requis.");
    }
}
?>
<?php
// session utilisateur : on demarre la session si elle n'est pas deja active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estConnecte() {
    return isset($_SESSION['idu']);
}

function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 2;
}

function requireConnecte() {
    if (!estConnecte()) {
        header("Location: connexion.php");
        exit();
    }
}

function requireAdmin() {
    if (!estAdmin()) {
        header("Location: index.php");
        exit();
    }
}
?>

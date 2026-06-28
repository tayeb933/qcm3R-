<?php
// MAMP : Apache port 80, MySQL port 3306, user root, mdp root
$host = "localhost";
$port = "3306";
$dbname = "qcm";
$user = "root";
$pass = "root";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion a la base : " . $e->getMessage());
}
?>

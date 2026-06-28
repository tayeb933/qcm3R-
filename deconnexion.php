<?php
require "session.php";

// session utilisateur : on vide la session et on la detruit
$_SESSION = array();
session_destroy();

header("Location: connexion.php");
exit();
?>

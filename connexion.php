<?php
require "config.php";
require "session.php";

$erreur = "";

if (estConnecte()) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mail = trim($_POST['mail']);
    $mdp = $_POST['mdp'];

    if ($mail == "" || $mdp == "") {
        $erreur = "Veuillez remplir tous les champs.";
    } else {

        $sql = $pdo->prepare("SELECT * FROM users WHERE mail = ?");
        $sql->execute([$mail]);
        $utilisateur = $sql->fetch(PDO::FETCH_ASSOC);

        // securite : password_verify compare avec le hash stocke en base
        if ($utilisateur && password_verify($mdp, $utilisateur['mdp'])) {

            if ($utilisateur['bloque'] == 1) {
                $erreur = "Votre compte a ete bloque. Contactez l'administrateur.";
            } else {
                // session utilisateur : on enregistre les infos importantes
                $_SESSION['idu'] = $utilisateur['idu'];
                $_SESSION['nom'] = $utilisateur['nom'];
                $_SESSION['prenom'] = $utilisateur['prenom'];
                $_SESSION['role'] = $utilisateur['role'];

                header("Location: index.php");
                exit();
            }
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <a href="inscription.php">Inscription</a>
        </nav>
    </header>

    <div class="container">
        <h1>Connexion</h1>

        <?php if (isset($_GET['inscrit'])) { ?>
            <div class="message-ok">Inscription reussie, vous pouvez vous connecter.</div>
        <?php } ?>

        <?php if ($erreur != "") { ?>
            <div class="message-erreur"><?php echo $erreur; ?></div>
        <?php } ?>

        <form method="POST" action="connexion.php">
            <label for="mail">Email</label>
            <input type="email" id="mail" name="mail" required>

            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>

            <button type="submit">Se connecter</button>
        </form>

        <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </div>

</body>
</html>

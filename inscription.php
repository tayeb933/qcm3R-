<?php
require "config.php";
require "session.php";

$erreur = "";

if (estConnecte()) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $mdp = $_POST['mdp'];
    $mdp_confirm = $_POST['mdp_confirm'];

    if ($nom == "" || $prenom == "" || $mail == "" || $mdp == "") {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif ($mdp !== $mdp_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit faire au moins 6 caracteres.";
    } else {

        $sql = $pdo->prepare("SELECT idu FROM users WHERE mail = ?");
        $sql->execute([$mail]);

        if ($sql->rowCount() > 0) {
            $erreur = "Cet email est deja utilise.";
        } else {
            // securite : on hash le mot de passe avant de l'enregistrer
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("INSERT INTO users (nom, prenom, mail, mdp, role, bloque) VALUES (?, ?, ?, ?, 1, 0)");
            $insert->execute([$nom, $prenom, $mail, $mdp_hash]);

            header("Location: connexion.php?inscrit=1");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <a href="connexion.php">Connexion</a>
        </nav>
    </header>

    <div class="container">
        <h1>Inscription</h1>

        <?php if ($erreur != "") { ?>
            <div class="message-erreur"><?php echo $erreur; ?></div>
        <?php } ?>

        <form method="POST" action="inscription.php">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>

            <label for="prenom">Prenom</label>
            <input type="text" id="prenom" name="prenom" required>

            <label for="mail">Email</label>
            <input type="email" id="mail" name="mail" required>

            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>

            <label for="mdp_confirm">Confirmer le mot de passe</label>
            <input type="password" id="mdp_confirm" name="mdp_confirm" required>

            <button type="submit">S'inscrire</button>
        </form>

        <p>Deja un compte ? <a href="connexion.php">Se connecter</a></p>
    </div>

</body>
</html>

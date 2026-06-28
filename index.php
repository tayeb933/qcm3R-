<?php
require "config.php";
require "session.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <?php if (estConnecte()) { ?>
                <a href="qcm.php">Passer un QCM</a>
                <a href="historique.php">Historique</a>
                <?php if (estAdmin()) { ?>
                    <a href="admin.php">Administration</a>
                <?php } ?>
                <a href="deconnexion.php">Deconnexion</a>
            <?php } else { ?>
                <a href="connexion.php">Connexion</a>
                <a href="inscription.php">Inscription</a>
            <?php } ?>
        </nav>
    </header>

    <div class="container">

        <?php if (estConnecte()) { ?>
            <h1>Bienvenue <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h1>
            <p>Vous etes connecte. Vous pouvez lancer un nouveau QCM ou consulter votre historique.</p>
            <a href="qcm.php" class="btn">Lancer un QCM</a>
        <?php } else { ?>
            <h1>Bienvenue sur l'application de QCM</h1>
            <p>Ce site permet de repondre a des QCM de 10 questions tirees aleatoirement parmi une centaine de questions, puis de consulter ses resultats et son historique.</p>
            <p>Connectez-vous ou inscrivez-vous pour commencer.</p>
            <a href="connexion.php" class="btn">Se connecter</a>
            <a href="inscription.php" class="btn">S'inscrire</a>
        <?php } ?>

    </div>

</body>
</html>

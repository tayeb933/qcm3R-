<?php
require "config.php";
require "session.php";
requireConnecte();

if (!isset($_SESSION['derniere_note']) || !isset($_SESSION['dernier_detail'])) {
    header("Location: index.php");
    exit();
}

$note = $_SESSION['derniere_note'];
$details = $_SESSION['dernier_detail'];

$nb_bonnes = 0;
foreach ($details as $d) {
    if ($d['correcte']) {
        $nb_bonnes++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Resultats - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <a href="qcm.php">Refaire un QCM</a>
            <a href="historique.php">Historique</a>
            <a href="deconnexion.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <h1>Resultats du QCM</h1>

        <h2>Note : <?php echo $note; ?> / 20</h2>
        <p><?php echo $nb_bonnes; ?> bonne(s) reponse(s) sur 10 questions.</p>

        <h2>Detail des reponses</h2>

        <?php foreach ($details as $d) { ?>
            <div class="question-bloc">
                <p class="texte-question"><?php echo htmlspecialchars($d['question']); ?></p>

                <p>Votre reponse :
                    <span class="<?php echo $d['correcte'] ? 'resultat-correct' : 'resultat-faux'; ?>">
                        <?php echo htmlspecialchars($d['reponse_utilisateur']); ?>
                    </span>
                </p>

                <?php if (!$d['correcte']) { ?>
                    <p>Bonne reponse :
                        <span class="resultat-correct"><?php echo htmlspecialchars($d['bonne_reponse']); ?></span>
                    </p>
                <?php } ?>
            </div>
        <?php } ?>

        <a href="qcm.php" class="btn">Refaire un QCM</a>
        <a href="historique.php" class="btn">Voir mon historique</a>
    </div>

</body>
</html>

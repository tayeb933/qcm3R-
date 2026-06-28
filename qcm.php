<?php
require "config.php";
require "session.php";
requireConnecte();

$duree_qcm = 600;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['valider'])) {

    $idq_liste = $_SESSION['qcm_questions'];

    $nb_bonnes = 0;
    $details = [];

    foreach ($idq_liste as $idq) {

        $idr_choisi = isset($_POST['q' . $idq]) ? $_POST['q' . $idq] : null;

        $sql = $pdo->prepare("SELECT idr, libeller FROM reponses WHERE idq = ? AND verite = 1");
        $sql->execute([$idq]);
        $bonne_reponse = $sql->fetch(PDO::FETCH_ASSOC);

        $sqlQ = $pdo->prepare("SELECT libelleQ FROM questions WHERE idq = ?");
        $sqlQ->execute([$idq]);
        $question = $sqlQ->fetch(PDO::FETCH_ASSOC);

        $texte_choisi = "Pas de reponse";
        if ($idr_choisi) {
            $sqlR = $pdo->prepare("SELECT libeller FROM reponses WHERE idr = ?");
            $sqlR->execute([$idr_choisi]);
            $r = $sqlR->fetch(PDO::FETCH_ASSOC);
            if ($r) {
                $texte_choisi = $r['libeller'];
            }
        }

        $correcte = ($idr_choisi == $bonne_reponse['idr']);
        if ($correcte) {
            $nb_bonnes++;
        }

        $details[] = [
            "question" => $question['libelleQ'],
            "reponse_utilisateur" => $texte_choisi,
            "bonne_reponse" => $bonne_reponse['libeller'],
            "correcte" => $correcte
        ];
    }

    $note = $nb_bonnes * 2;

    $insert = $pdo->prepare("INSERT INTO resultats (idu, note, date) VALUES (?, ?, NOW())");
    $insert->execute([$_SESSION['idu'], $note]);

    $_SESSION['dernier_detail'] = $details;
    $_SESSION['derniere_note'] = $note;

    unset($_SESSION['qcm_questions']);

    header("Location: resultats.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['annuler'])) {
    unset($_SESSION['qcm_questions']);
    header("Location: index.php?annule=1");
    exit();
}

$sql = $pdo->query("SELECT idq FROM questions ORDER BY RAND() LIMIT 10");
$questions_tirees = $sql->fetchAll(PDO::FETCH_COLUMN);

$_SESSION['qcm_questions'] = $questions_tirees;

$questions_completes = [];
foreach ($questions_tirees as $idq) {

    $sqlQ = $pdo->prepare("SELECT * FROM questions WHERE idq = ?");
    $sqlQ->execute([$idq]);
    $q = $sqlQ->fetch(PDO::FETCH_ASSOC);

    $sqlR = $pdo->prepare("SELECT * FROM reponses WHERE idq = ? ORDER BY RAND()");
    $sqlR->execute([$idq]);
    $reponses = $sqlR->fetchAll(PDO::FETCH_ASSOC);

    $q['reponses'] = $reponses;
    $questions_completes[] = $q;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>QCM en cours</title>
    <link rel="stylesheet" href="style.css">
</head>
<body oncontextmenu="return false;">

    <div class="container" id="ecranDemarrage">
        <h1>QCM - 10 questions</h1>
        <p>Le QCM va se lancer en plein ecran et durer 10 minutes maximum.</p>
        <p>Ne quittez pas le plein ecran et ne changez pas d'onglet pendant le test.</p>
        <button type="button" onclick="demarrerQcm()">Commencer le QCM</button>
    </div>

    <div class="container" id="ecranQcm" style="display:none;">
        <h1>QCM - 10 questions</h1>

        <div id="chrono">10:00</div>

        <form method="POST" action="qcm.php" id="formQcm" onselectstart="return false;">

            <?php foreach ($questions_completes as $q) { ?>
                <div class="question-bloc">
                    <p class="texte-question"><?php echo htmlspecialchars($q['libelleQ']); ?></p>

                    <?php foreach ($q['reponses'] as $r) { ?>
                        <div class="reponse-ligne">
                            <label>
                                <input type="radio" name="q<?php echo $q['idq']; ?>" value="<?php echo $r['idr']; ?>" required>
                                <?php echo htmlspecialchars($r['libeller']); ?>
                            </label>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>

            <button type="submit" name="valider">Valider mes reponses</button>
        </form>

        <form method="POST" action="qcm.php" id="formAnnuler" style="display:none;">
            <input type="hidden" name="annuler" value="1">
        </form>
    </div>

    <script>
        // anti-triche : variable pour ignorer les evenements avant le clic sur "Commencer"
        var qcmDemarre = false;

        // anti-triche : le plein ecran doit etre demande depuis un clic, sinon le navigateur le bloque
        function demanderPleinEcran() {
            var elem = document.documentElement;
            if (elem.requestFullscreen) {
                elem.requestFullscreen();
            } else if (elem.webkitRequestFullscreen) {
                elem.webkitRequestFullscreen();
            }
        }

        function demarrerQcm() {
            demanderPleinEcran();

            document.getElementById("ecranDemarrage").style.display = "none";
            document.getElementById("ecranQcm").style.display = "block";

            qcmDemarre = true;
            demarrerChrono();
        }

        function sortieDuPleinEcran() {
            if (!qcmDemarre) {
                return;
            }
            var continuer = confirm("Vous avez quitte le plein ecran ! Cliquez sur OK pour annuler la tentative, ou Annuler pour revenir en plein ecran.");
            if (continuer) {
                document.getElementById("formAnnuler").submit();
            } else {
                demanderPleinEcran();
            }
        }

        // anti-triche : detection de sortie du plein ecran (chrome/firefox + safari)
        document.addEventListener("fullscreenchange", function () {
            if (!document.fullscreenElement) {
                sortieDuPleinEcran();
            }
        });
        document.addEventListener("webkitfullscreenchange", function () {
            if (!document.webkitFullscreenElement) {
                sortieDuPleinEcran();
            }
        });

        // anti-triche : detection de changement d'onglet
        document.addEventListener("visibilitychange", function () {
            if (qcmDemarre && document.hidden) {
                alert("Attention : changer d'onglet pendant le QCM peut invalider votre tentative.");
            }
        });

        // anti-triche : blocage du copier/coller
        document.addEventListener("copy", function (e) { e.preventDefault(); });
        document.addEventListener("paste", function (e) { e.preventDefault(); });

        var tempsRestant = <?php echo $duree_qcm; ?>;

        function demarrerChrono() {
            var chronoDiv = document.getElementById("chrono");

            var intervalChrono = setInterval(function () {
                tempsRestant--;

                var minutes = Math.floor(tempsRestant / 60);
                var secondes = tempsRestant % 60;
                if (secondes < 10) { secondes = "0" + secondes; }
                chronoDiv.textContent = minutes + ":" + secondes;

                if (tempsRestant <= 0) {
                    clearInterval(intervalChrono);
                    document.getElementById("formQcm").submit();
                }
            }, 1000);
        }
    </script>

</body>
</html>

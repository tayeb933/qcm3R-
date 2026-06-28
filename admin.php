<?php
require "config.php";
require "session.php";
requireConnecte();
requireAdmin();

$message = "";

$onglet = isset($_GET['onglet']) ? $_GET['onglet'] : 'utilisateurs';

if (isset($_GET['bloquer'])) {
    $id = $_GET['bloquer'];
    $sql = $pdo->prepare("SELECT bloque FROM users WHERE idu = ?");
    $sql->execute([$id]);
    $u = $sql->fetch(PDO::FETCH_ASSOC);

    $nouvel_etat = $u['bloque'] == 1 ? 0 : 1;
    $update = $pdo->prepare("UPDATE users SET bloque = ? WHERE idu = ?");
    $update->execute([$nouvel_etat, $id]);

    header("Location: admin.php?onglet=utilisateurs");
    exit();
}

if (isset($_GET['supprimer_user'])) {
    $id = $_GET['supprimer_user'];
    $delete = $pdo->prepare("DELETE FROM users WHERE idu = ?");
    $delete->execute([$id]);

    header("Location: admin.php?onglet=utilisateurs");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter_question'])) {

    $libelle = trim($_POST['libelle']);
    $niveau = $_POST['niveau'];
    $reponses = [$_POST['r1'], $_POST['r2'], $_POST['r3'], $_POST['r4']];
    $bonne = $_POST['bonne'];

    if ($libelle == "" || in_array("", $reponses)) {
        $message = "Veuillez remplir tous les champs de la question.";
    } else {
        $insert = $pdo->prepare("INSERT INTO questions (libelleQ, niveau) VALUES (?, ?)");
        $insert->execute([$libelle, $niveau]);

        $idq = $pdo->lastInsertId();

        for ($i = 1; $i <= 4; $i++) {
            $verite = ($i == $bonne) ? 1 : 0;
            $insertR = $pdo->prepare("INSERT INTO reponses (idq, libeller, verite) VALUES (?, ?, ?)");
            $insertR->execute([$idq, $reponses[$i - 1], $verite]);
        }

        $message = "Question ajoutee avec succes.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_question'])) {

    $idq = $_POST['idq'];
    $libelle = trim($_POST['libelle']);
    $niveau = $_POST['niveau'];

    $update = $pdo->prepare("UPDATE questions SET libelleQ = ?, niveau = ? WHERE idq = ?");
    $update->execute([$libelle, $niveau, $idq]);

    for ($i = 1; $i <= 4; $i++) {
        $idr = $_POST['idr' . $i];
        $texte = $_POST['r' . $i];
        $verite = ($i == $_POST['bonne']) ? 1 : 0;

        $updateR = $pdo->prepare("UPDATE reponses SET libeller = ?, verite = ? WHERE idr = ?");
        $updateR->execute([$texte, $verite, $idr]);
    }

    header("Location: admin.php?onglet=questions");
    exit();
}

if (isset($_GET['supprimer_question'])) {
    $idq = $_GET['supprimer_question'];
    $delete = $pdo->prepare("DELETE FROM questions WHERE idq = ?");
    $delete->execute([$idq]);

    header("Location: admin.php?onglet=questions");
    exit();
}

$sqlUsers = $pdo->query("SELECT * FROM users ORDER BY idu");
$liste_users = $sqlUsers->fetchAll(PDO::FETCH_ASSOC);

$sqlQuestions = $pdo->query("SELECT * FROM questions ORDER BY idq");
$liste_questions = $sqlQuestions->fetchAll(PDO::FETCH_ASSOC);

$question_a_modifier = null;
if (isset($_GET['modifier'])) {
    $idq = $_GET['modifier'];

    $sqlQ = $pdo->prepare("SELECT * FROM questions WHERE idq = ?");
    $sqlQ->execute([$idq]);
    $question_a_modifier = $sqlQ->fetch(PDO::FETCH_ASSOC);

    $sqlR = $pdo->prepare("SELECT * FROM reponses WHERE idq = ? ORDER BY idr");
    $sqlR->execute([$idq]);
    $question_a_modifier['reponses'] = $sqlR->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="deconnexion.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <h1>Interface administrateur</h1>

        <?php if ($message != "") { ?>
            <div class="message-ok"><?php echo $message; ?></div>
        <?php } ?>

        <p>
            <a href="admin.php?onglet=utilisateurs" class="btn">Utilisateurs</a>
            <a href="admin.php?onglet=questions" class="btn">Questions</a>
        </p>

        <?php if ($onglet == 'utilisateurs') { ?>

            <h2>Gestion des utilisateurs</h2>

            <table>
                <tr>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($liste_users as $u) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['nom']); ?></td>
                        <td><?php echo htmlspecialchars($u['prenom']); ?></td>
                        <td><?php echo htmlspecialchars($u['mail']); ?></td>
                        <td><?php echo $u['role'] == 2 ? 'Admin' : 'Utilisateur'; ?></td>
                        <td><?php echo $u['bloque'] == 1 ? 'Bloque' : 'Actif'; ?></td>
                        <td>
                            <a href="admin.php?bloquer=<?php echo $u['idu']; ?>" class="btn">
                                <?php echo $u['bloque'] == 1 ? 'Debloquer' : 'Bloquer'; ?>
                            </a>
                            <a href="admin.php?supprimer_user=<?php echo $u['idu']; ?>" class="btn btn-danger"
                               onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } else { ?>

            <h2><?php echo $question_a_modifier ? "Modifier la question" : "Ajouter une question"; ?></h2>

            <form method="POST" action="admin.php?onglet=questions">

                <?php if ($question_a_modifier) { ?>
                    <input type="hidden" name="idq" value="<?php echo $question_a_modifier['idq']; ?>">
                <?php } ?>

                <label for="libelle">Texte de la question</label>
                <input type="text" id="libelle" name="libelle"
                       value="<?php echo $question_a_modifier ? htmlspecialchars($question_a_modifier['libelleQ']) : ''; ?>" required>

                <label for="niveau">Niveau (0 = facile, 1 = difficile)</label>
                <select id="niveau" name="niveau">
                    <option value="0" <?php echo ($question_a_modifier && $question_a_modifier['niveau'] == 0) ? 'selected' : ''; ?>>0 - Facile</option>
                    <option value="1" <?php echo ($question_a_modifier && $question_a_modifier['niveau'] == 1) ? 'selected' : ''; ?>>1 - Difficile</option>
                </select>

                <?php for ($i = 1; $i <= 4; $i++) {
                    $rep = $question_a_modifier ? $question_a_modifier['reponses'][$i - 1] : null;
                ?>
                    <label for="r<?php echo $i; ?>">Reponse <?php echo $i; ?></label>
                    <input type="text" id="r<?php echo $i; ?>" name="r<?php echo $i; ?>"
                           value="<?php echo $rep ? htmlspecialchars($rep['libeller']) : ''; ?>" required>

                    <?php if ($question_a_modifier) { ?>
                        <input type="hidden" name="idr<?php echo $i; ?>" value="<?php echo $rep['idr']; ?>">
                    <?php } ?>
                <?php } ?>

                <label for="bonne">Quelle est la bonne reponse ?</label>
                <select id="bonne" name="bonne">
                    <?php for ($i = 1; $i <= 4; $i++) {
                        $selected = "";
                        if ($question_a_modifier && $question_a_modifier['reponses'][$i - 1]['verite'] == 1) {
                            $selected = "selected";
                        }
                    ?>
                        <option value="<?php echo $i; ?>" <?php echo $selected; ?>>Reponse <?php echo $i; ?></option>
                    <?php } ?>
                </select>

                <?php if ($question_a_modifier) { ?>
                    <button type="submit" name="modifier_question">Enregistrer les modifications</button>
                    <a href="admin.php?onglet=questions" class="btn">Annuler</a>
                <?php } else { ?>
                    <button type="submit" name="ajouter_question">Ajouter la question</button>
                <?php } ?>
            </form>

            <h2>Liste des questions (<?php echo count($liste_questions); ?>)</h2>

            <table>
                <tr>
                    <th>Question</th>
                    <th>Niveau</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($liste_questions as $q) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($q['libelleQ']); ?></td>
                        <td><?php echo $q['niveau']; ?></td>
                        <td>
                            <a href="admin.php?onglet=questions&modifier=<?php echo $q['idq']; ?>" class="btn">Modifier</a>
                            <a href="admin.php?supprimer_question=<?php echo $q['idq']; ?>" class="btn btn-danger"
                               onclick="return confirm('Supprimer cette question ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } ?>
    </div>

</body>
</html>

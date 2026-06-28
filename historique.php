<?php
require "config.php";
require "session.php";
requireConnecte();

$sql = $pdo->prepare("SELECT * FROM resultats WHERE idu = ? ORDER BY date DESC");
$sql->execute([$_SESSION['idu']]);
$tentatives = $sql->fetchAll(PDO::FETCH_ASSOC);

$moyenne = 0;
if (count($tentatives) > 0) {
    $total = 0;
    foreach ($tentatives as $t) {
        $total += $t['note'];
    }
    $moyenne = round($total / count($tentatives), 2);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique - QCM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">QCM App</a>
        <nav>
            <a href="qcm.php">Passer un QCM</a>
            <a href="deconnexion.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <h1>Mon historique</h1>

        <?php if (count($tentatives) == 0) { ?>
            <p>Vous n'avez pas encore passe de QCM.</p>
            <a href="qcm.php" class="btn">Passer mon premier QCM</a>
        <?php } else { ?>

            <p>Moyenne generale : <strong><?php echo $moyenne; ?> / 20</strong></p>

            <table>
                <tr>
                    <th>Tentative</th>
                    <th>Date</th>
                    <th>Score</th>
                </tr>
                <?php $num = count($tentatives); ?>
                <?php foreach ($tentatives as $t) { ?>
                    <tr>
                        <td><?php echo $num; ?></td>
                        <td><?php echo date("d/m/Y H:i", strtotime($t['date'])); ?></td>
                        <td><?php echo $t['note']; ?> / 20</td>
                    </tr>
                    <?php $num--; ?>
                <?php } ?>
            </table>

        <?php } ?>
    </div>

</body>
</html>

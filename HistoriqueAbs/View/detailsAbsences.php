<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../../ProofExamine/view/proofExamine.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main>

    <h2>Justification d’absence de <?php echo $_POST['lname'].' '.$_POST['fname'] ?></h2>
    <!-- Section d'affichage du justificatif -->
    <div id="proofFilesContainer">
        <p class="loading">Chargement des justificatifs...</p>
    </div>
    <div id="proofFilePaths" data-files="<?= htmlspecialchars($fileProof ?? '') ?>"></div>
    <form method="post" action="../controller/DeleteUpdateProof.php">
    <table>
        <thead>
        <tr>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Date retour</th>
            <th>Matière</th>
            <th>Cours</th>
            <th>Validé</th>
            <th>Contrôle</th>
            <th>Renvoyer un justificatif</th>
        </tr>
        </thead>
        <tbody>
        <?php $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

        foreach ($res as $row) { ?>
            <tr>
                <td><?php
                    $date = new DateTime($row["datestart"]);
                    $day = $date->format('d');
                    $month = $months[(int)$date->format('m')];
                    $year = $date->format('Y');
                    $hourMinute = $date->format('H\hi');

                    echo "$day $month $year $hourMinute"; ?></td>
                <td><?php
                    $date = new DateTime($row["dateend"]);
                    $day = $date->format('d');
                    $month = $months[(int)$date->format('m')];
                    $year = $date->format('Y');
                    $hourMinute = $date->format('H\hi');

                    echo "$day $month $year $hourMinute"; ?></td>
                <td><?php
                    $date = new DateTime($row["datereturn"]);
                    $day = $date->format('d');
                    $month = $months[(int)$date->format('m')];
                    $year = $date->format('Y');
                    $hourMinute = $date->format('H\hi');

                    echo "$day $month $year $hourMinute"; ?></td>
                <td><?= $row["nommatiere"]; ?></td>
                <td><?= $row["typecours"]; ?></td>
                <?php if ($row["approved"]) { ?>
                    <td style="background: rgba(140,255,0,0.33);"><?= 'Oui';?></td>
                <?php } else { ?>
                    <td style="background: rgba(255,0,0,0.33)"><?= 'non' ?></td>
                <?php } ?>
                <td><?= $row["controle"] ? 'Oui' : 'Non'?></td>
                <td>
                    <input type="hidden" name="idProof" value="<?= $row['idproof'] ?>">
                    <input type="hidden" name="idAbs" value="<?= $row['idabs'] ?>">
                    <button type="submit">Renvoie</button>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <p>Commentaire : <?= $res[0]["comment"];?></p>


</form>
<button onclick="window.location.href='../controller/histAbs.php'">
    Retour
</button>
    <script type="module" src="../../ProofExamine/controller/proofViewer.js"></script>
</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
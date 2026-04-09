<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../../ProofExamine/view/proofExamine.css">
    <link rel="stylesheet" href="../View/responsive_absences.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main>
    <h2>Justification d’absence de <?php echo htmlspecialchars(($_POST['lname'] ?? '') . ' ' . ($_POST['fname'] ?? '')); ?></h2>

    <div id="proofFilesContainer">
        <p class="loading">Chargement des justificatifs...</p>
    </div>
    <div id="proofFilePaths" data-files="<?= htmlspecialchars($fileProof ?? '') ?>"></div>

    <form method="post" action="../controller/DeleteUpdateProof.php">
        <table class="responsive-table">
            <thead>
            <tr>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Matière</th>
                <th>Cours</th>
                <th>Validé</th>
                <th>Contrôle</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

            if (!empty($res)) {
                foreach ($res as $row) {
                    $dS = new DateTime($row["datestart"]);
                    $dE = new DateTime($row["dateend"]);
                    $dR = new DateTime($row["datereturn"]);

                    $formatDate = function($d) use ($months) {
                        return $d->format('d') . ' ' . $months[(int)$d->format('m')] . ' ' . $d->format('Y') . ' ' . $d->format('H\hi');
                    };
                    ?>
                    <tr>
                        <td data-label="Date début"><?= $formatDate($dS); ?></td>
                        <td data-label="Date fin"><?= $formatDate($dE); ?></td>
                        <td data-label="Date retour"><?= $formatDate($dR); ?></td>
                        <td data-label="Matière"><?= htmlspecialchars($row["nommatiere"]); ?></td>
                        <td data-label="Cours"><?= htmlspecialchars($row["typecours"]); ?></td>
                        <td data-label="Validé" style="background: <?= $row["approved"] ? 'rgba(140,255,0,0.2)' : 'rgba(255,0,0,0.1)' ?>;">
                            <?= $row["approved"] ? 'Oui' : 'Non'; ?>
                        </td>
                        <td data-label="Contrôle"><?= $row["controle"] ? 'Oui' : 'Non'; ?></td>
                        <td data-label="Action">
                            <input type="hidden" name="idProof" value="<?= $row['idproof'] ?>">
                            <input type="hidden" name="idAbs" value="<?= $row['idabs'] ?>">
                            <button type="submit" class="btn-action">Renvoyer</button>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>Aucune absence trouvée.</td></tr>";
            }
            ?>
            </tbody>
        </table>

        <div class="comment-box" style="margin-top: 20px; padding: 10px; border-left: 4px solid #33506e; background: #f9f9f9;">
            <strong>Commentaire :</strong>
            <p>
                <?php
                if (!empty($res) && !empty($res[0]["comment"])) {
                    echo htmlspecialchars($res[0]["comment"]);
                } else {
                    echo '<span style="color: #888; font-style: italic;">Aucun commentaire.</span>';
                }
                ?>
            </p>
        </div>
    </form>

    <button type="button" onclick="window.location.href='../controller/histAbs.php'" class="btn-back">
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
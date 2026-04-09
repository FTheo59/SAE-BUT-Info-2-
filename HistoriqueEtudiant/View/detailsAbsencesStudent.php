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
    <h2>Justification d'absence</h2>



    <div id="proofFilesContainer">
        <p class="loading">Chargement des justificatifs...</p>
    </div>
    <div id="proofFilePaths" data-files="<?= htmlspecialchars($fileProof ?? '') ?>"></div>

    <form method="post" action="detailsAbsencesStudent.php">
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
            </tr>
            </thead>
            <tbody>
            <?php
            $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

            if (!empty($res)) {
                foreach ($res as $row) {
                    // Formatage des dates pour l'affichage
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

                        <?php if ($row["approved"]) { ?>
                            <td data-label="Validé" class="status-approved">Oui</td>
                        <?php } else { ?>
                            <td data-label="Validé" class="status-pending">Non</td>
                        <?php } ?>

                        <td data-label="Contrôle"><?= $row["controle"] ? 'Oui' : 'Non'; ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7'>Aucune absence trouvée.</td></tr>";
            }
            ?>
            </tbody>
        </table>

        <?php if (!empty($res)): ?>
            <p class="comment-box"><strong>Commentaire :</strong>
                <?php
                // On vérifie si la variable existe, si le tableau n'est pas vide et si le champ n'est pas vide
                if (!empty($res) && !empty($res[0]["comment"])) {
                    echo htmlspecialchars($res[0]["comment"]);
                } else {
                    echo '<span style="color: #888; font-style: italic;">Aucun</span>';
                }
                ?></p>
        <?php endif; ?>

    </form>

    <button type="button" onclick="window.location.href='../controller/histAbsStudent.php'" class="btn-back">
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
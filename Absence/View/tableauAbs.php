<?php
require_once "../../init.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>





<body>
<main>
    <div class="displayAbsences">
        <?php if ($_SESSION["role"] != 3): ?>
            <form method="Post" class="formu" id="searchForm">
                Nom : <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($nom) ?>">
                Prénom : <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($prenom) ?>">
                <button type="button" id="resetBtn">Réinitialiser</button>
                <input type="hidden" name="recherche" value="true">
            </form>
        <?php endif; ?>

        <p>Voici la liste de toutes les absences :</p>

        <div id="absencesResult">
            <?php if (empty($absences)): ?>
                <h2>Vous n'avez aucune absence</h2>
            <?php else: ?>
                <?php if ($_SESSION["role"] == 3): ?>
                    <a href="../../Proof/controller/ProofPage.php"><button id="justification">Ajouter des justificatifs</button></a>
                <?php endif; ?>

                <div class="scrollable-table">
                    <table>
                        <thead>
                        <tr>
                            <th>Nom</th><th>Prénom</th><th>Date début</th><th>Date fin</th>
                            <?php if ($_SESSION["role"] != 3): ?><th>Date retour</th><?php endif; ?>
                            <th>Matiere</th><th>Cours</th><th>Controle</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($absences as $abs): ?>
                            <tr>
                                <td><?= htmlspecialchars($abs->getLname()); ?></td>
                                <td><?= htmlspecialchars($abs->getFname()); ?></td>
                                <td><?= $abs->getDateStart(); ?></td>
                                <td><?= $abs->getDateEnd(); ?></td>
                                <?php if ($_SESSION["role"] != 3): ?><td><?= $abs->getDateReturn(); ?></td><?php endif; ?>
                                <td><?= htmlspecialchars($abs->getMatiere()); ?></td>
                                <td><?= htmlspecialchars($abs->getCours()); ?></td>
                                <td><?= $abs->getControle() ? 'Oui' : 'Non'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

<script src="../controller/absenceRecherche.js"></script>
</body>
</html>
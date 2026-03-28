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
        <?php if ($_SESSION["role"] != 3) { ?>
            <form method="Post" class="formu" id="searchForm">
                Nom : <input type="text" id="nom" name="nom">
                Prénom : <input type="text" id="prenom" name="prenom">
                <button type="button" id="resetBtn">Réinitialiser</button>
            </form>
        <?php } ?>

        <div id="absencesResult">
            <?php if (empty($absences)) { ?>
                <h2>Vous n'avez aucune absence à justifier</h2>
            <?php } else { ?>
                <table border="1" cellpadding="8" cellspacing="0">
                    <thead>
                    <tr class="premiere">
                        <th>Nom</th><th>Prénom</th><th>Date début</th>
                        <th>Date fin</th><th>Date retour</th><th>Justifier</th>
                    </tr>
                    </thead>
                    <tbody id="resultats">
                    <?php foreach ($absences as $abs) { ?>
                        <tr>
                            <td><?= $abs->getLname(); ?></td>
                            <td><?= $abs->getFname(); ?></td>
                            <td><?= $abs->getDatestart(); ?></td>
                            <td><?= $abs->getDateend(); ?></td>
                            <td><?= $abs->getDatereturn(); ?></td>
                            <td>
                                <form method="post" action="../controller/affichageProof.php">
                                    <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                                    <button type="submit" name="justification">Examiner</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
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
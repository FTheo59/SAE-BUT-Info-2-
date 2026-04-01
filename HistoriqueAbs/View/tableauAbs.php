<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="tableauAbs.css"> <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main class="displayAbsences">
    <form method="Post" class="formu" id="searchForm">
        Nom :
        <input type="text" name="nom"
               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
        <br>Prénom :
        <input type="text" name="prenom"
               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
        <button type="button" id="resetBtn">Réinitialiser</button>
    </form>
    <p>Voici l'historique des décisions d'absences avec justificatif/s donnée/s :</p>

    <div id="absencesResult">
        <?php if (count($absences) === 0) { ?>
            <h2>Vous n'avez aucune absence</h2>
        <?php } else { ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr class="premiere">
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Date retour</th>
                    <th>Motif</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($absences as $abs) { ?>
                    <tr>
                        <td><?php echo $abs->getLname(); ?></td>
                        <td><?php echo $abs->getfname(); ?></td>
                        <td><?php echo $abs->getDateStart(); ?></td>
                        <td><?php echo $abs->getDateEnd(); ?></td>
                        <td><?php echo $abs->getDateReturn() ?></td>
                        <td><?php echo $abs->getMotif() ?></td>
                        <td>
                            <form method="post" action="../controller/detailsAbsences.php">
                                <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                                <input type="hidden" name="lname" value="<?= $abs->getLname(); ?>">
                                <input type="hidden" name="fname" value="<?= $abs->getfname(); ?>">
                                <button type="submit" name="justification">Details</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
<script src="../controller/absenceRecherche.js"></script>
</body>
</html>
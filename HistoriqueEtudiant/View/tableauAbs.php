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
<main class="displayAbsences">
    <p>Voici l'historique des décisions d'absences avec justificatif/s donnée/s :</p>


    <?php if (count($absences) === 0) { ?>
        <h2>Vous n'avez aucune absence</h2>
        <!-- Si aucune absence n’est trouvée -->
    <?php } else { ?>

        <!-- Sinon, affichage du tableau des absences -->
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr class="premiere">
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Motif</th>
                <th>Approuvation</th>
                <th>Modification Possible</th>
                <th>Details</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs) { ?>
                <tr>
                    <!-- Affichage des différentes propriétés de l’objet Absence -->
                    <td><?php echo $abs->getDateStart(); ?></td>
                    <td><?php echo $abs->getDateEnd(); ?></td>
                    <td><?php echo $abs->getDateReturn() ?></td>
                    <td><?php echo $abs->getMotif() ?></td>
                    <!-- Affiche “Oui” ou “Non” selon la valeur des attributs -->
                    <td>
                        <?php

                        if (empty($abs->getIdProof())) {
                            echo "Pas de justificatif";
                        } elseif ($abs->getApproved() === true) {
                            echo "Oui";
                        } elseif ($abs->getApproved() === false) {
                            echo "Non";
                        } else {
                            echo "En attente";
                        }
                        ?>
                    <td><?php if ($abs->getBlocked()) {
                            echo "Non";
                        } else {
                            echo "Oui";
                        } ?></td>
                    <td>
                        <form method="post" action="../controller/detailsAbsencesStudent.php">
                            <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                            <button type="submit" name="justification">Details</button>
                        </form>
                    </td>
                    <!-- Colonne prévue pour des actions futures (ex : bouton voir plus) -->
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>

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

    <style>
        /* --- 1. CONFIGURATION PAR DÉFAUT (MOBILE < 600px) --- */
        .col_ordi{
            display: none !important;
        }

        /* --- 2. CONFIGURATION TABLETTE (ENTRE 600px ET 800px UNIQUEMENT) --- */
        @media screen and (max-width: 1100px) {
            .col_ordi {
                display: none !important;      /* Mais pas encore l'ordi */
            }
        }

        /* --- 3. CONFIGURATION ORDINATEUR (> 801px) --- */
        @media screen and (min-width: 1101px) {
            .col_ordi {
                display: table-cell !important;
            }
        }

        /* Propreté du tableau */
        .tab-absences { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>
<main class="displayAbsences">
    <p>Voici l'historique des décisions d'absences avec justificatif/s donnée/s :</p>


    <?php if (count($absences) === 0) { ?>
        <h2>Vous n'avez aucune absence</h2>
        <!-- Si aucune absence n’est trouvée -->
    <?php } else { ?>

        <!-- Sinon, affichage du tableau des absences -->
        <table border="1" cellpadding="8" cellspacing="0" class="tab-absences">
            <thead>
            <tr class="premiere">
                <th>Date début</th>
                <th class="col_ordi">Date fin</th>
                <th class="col_ordi">Date retour</th>
                <th class="col_ordi">Approuvation</th>
                <th class="col_ordi">Modification Possible</th>
                <th>Details</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs) { ?>
                <tr>
                    <!-- Affichage des différentes propriétés de l’objet Absence -->
                    <td><?php echo $abs->getDateStart(); ?></td>
                    <td class="col_ordi"><?php echo $abs->getDateEnd(); ?></td>
                    <td class="col_ordi"><?php echo $abs->getDateReturn() ?></td>
                    <!-- Affiche “Oui” ou “Non” selon la valeur des attributs -->
                    <td class="col_ordi">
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
                    <td class="col_ordi"><?php if ($abs->getBlocked()) {
                            echo "Non";
                        } else {
                            echo "Oui";
                        } ?></td>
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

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
        /* --- 1. MOBILE (< 600px) --- */
        .col_ordi, .col_tablet {
            display: none !important;
        }
        .col_phone {
            display: table-cell !important;
        }
        table{
            font-size: 80%;
        }

        /* --- 2. TABLETTE (600px à 1100px) --- */
        @media screen and (min-width: 600px) and (max-width: 1100px) {
            .col_tablet {
                display: table-cell !important;
            }
            .col_phone {
                display: table-cell !important;
            }
            .col_ordi {
                display: none !important;
            }
        }

        /* --- 3. ORDINATEUR (> 1100px) --- */
        @media screen and (min-width: 1101px) {
            .col_ordi,
            .col_tablet,
            .col_phone {
                display: table-cell !important;
            }
        }

        /* Propreté du tableau */
        table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>

<body>
<main class="displayAbsences">
    <p>Voici l'historique des décisions d'absences avec justificatif/s donnée/s :</p>

    <?php if (count($absences) === 0) { ?>
        <h2>Vous n'avez aucune absence</h2>

    <?php } else { ?>

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr class="premiere">
                <th class="col_phone">Début</th>
                <th class="col_tablet">Fin</th>
                <th class="col_ordi">Retour</th>
                <th class="col_ordi">Motif</th>
                <th class="col_ordi">Approuvation</th>
                <th class="col_phone">Modification Possible</th>
                <th class="col_phone">Détails</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($absences as $abs) { ?>
                <tr>
                    <td class="col_phone"><?php echo $abs->getDateStart(); ?></td>

                    <td class="col_tablet"><?php echo $abs->getDateEnd(); ?></td>

                    <td class="col_ordi"><?php echo $abs->getDateReturn(); ?></td>

                    <td class="col_ordi"><?php echo $abs->getMotif(); ?></td>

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
                    </td>

                    <td class="col_phone">
                        <?php
                        if ($abs->getBlocked()) {
                            echo "Non";
                        } else {
                            echo "Oui";
                        }
                        ?>
                    </td>

                    <td class="col_phone">
                        <form method="post" action="../controller/detailsAbsencesStudent.php">
                            <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                            <button type="submit" name="justification">Détails</button>
                        </form>
                    </td>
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
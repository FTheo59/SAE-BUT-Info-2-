<?php
require_once "../../init.php"; ?>
<!DOCTYPE html>
<html lang="fr">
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
        .col_ordi, .col_tablet {
            display: none !important;
        }
        .col_phone {
            display: table-cell !important;
        }
        table{
            font-size: 80%;
        }

        /* --- 2. CONFIGURATION TABLETTE (600px - 1100px) --- */
        @media screen and (min-width: 600px) and (max-width: 1100px) {
            .col_tablet {
                display: table-cell !important;
            }
            .col_ordi {
                display: none !important;
            }
            .col_phone {
                display: table-cell !important;
            }
        }

        /* --- 3. CONFIGURATION ORDINATEUR (> 1101px) --- */
        @media screen and (min-width: 1101px) {
            .col_ordi {
                display: table-cell !important;
            }
            .col_tablet {
                display: none !important;
            }
            .col_phone {
                display: none !important;
            }
        }

        .tab-absences { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>
<main>
    <div class="displayAbsences">
        <?php if ($_SESSION["role"] != 3): ?>
            <form method="Post" class="formu" id="searchForm">
                Nom : <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($nom ?? '') ?>">
                Prénom : <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($prenom ?? '') ?>">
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
                    <a href="../../Proof/controller/ProofPage.php">
                        <button id="justification">Ajouter des justificatifs</button>
                    </a>
                <?php endif; ?>

                <div class="scrollable-table">
                    <table>
                        <thead>
                        <tr class="premiere">
                            <th class="col_ordi">Nom</th>
                            <th class="col_ordi">Prénom</th>
                            <th>Début</th>
                            <th class="col_tablet">Fin</th>
                            <th class="col_ordi">Retour</th>
                            <th class="col_ordi">Matière</th>
                            <th class="col_ordi">Cours</th>
                            <th class="col_ordi">Contrôle</th>
                            <th class="col_phone">Infos</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($absences as $abs): ?>
                            <tr>
                                <td class="col_ordi"><?= htmlspecialchars($abs->getLname()); ?></td>
                                <td class="col_ordi"><?= htmlspecialchars($abs->getFname()); ?></td>
                                <td><?= htmlspecialchars($abs->getDateStart()); ?></td>
                                <td class="col_tablet"><?= htmlspecialchars($abs->getDateEnd()); ?></td>
                                <td class="col_ordi"><?= htmlspecialchars($abs->getDateReturn()); ?></td>
                                <td class="col_ordi"><?= htmlspecialchars($abs->getMatiere()); ?></td>
                                <td class="col_ordi"><?= htmlspecialchars($abs->getCours()); ?></td>
                                <td class="col_ordi">
                                    <?= $abs->getControle() ? 'Oui' : 'Non'; ?>
                                </td>
                                <td class="col_phone">
                                    <a href="../controller/detail.php?dateStart=<?= urlencode($abs->getDateStart()) ?>&fname=<?= urlencode($abs->getFname()) ?>&lname=<?= urlencode($abs->getLname()) ?>">
                                        <button type="button">Détails</button>
                                    </a>
                                </td>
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
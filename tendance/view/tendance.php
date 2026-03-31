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

        /* --- 2. CONFIGURATION TABLETTE (ENTRE 600px ET 800px UNIQUEMENT) --- */
        @media screen and (min-width: 600px) and (max-width: 1100px) {
            .col_tablet {
                display: table-cell !important; /* Elle s'affiche ici */
            }
            .col_ordi {
                display: none !important;      /* Mais pas encore l'ordi */
            }
            .col_phone {
                display: table-cell !important; /* On peut garder Infos ou le cacher */
            }
        }

        /* --- 3. CONFIGURATION ORDINATEUR (> 801px) --- */
        @media screen and (min-width: 1101px) {
            .col_ordi {
                display: table-cell !important;
            }
            .col_tablet {
                display: none !important; /* Elle disparaît sur grand écran comme demandé */
            }
            .col_phone {
                display: none !important;
            }
        }

        /* Propreté du tableau */
        .tab-absences { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>
<main>
    <div class="displayMatiere">


        <form method="post" action="../controller/tendance.php" class="formu">
            <?php if ($_SESSION["role"] != 3) { ?>
                Nom :
                <input type="text" name="nom"
                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                <br>Prénom :
                <input type="text" name="prenom"
                       value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            <?php } ?>

            <br>Matière :
            <select name="matieres" id="mat-select">
                <option value="no_mat"
                        <?= (!isset($_POST['matieres']) || $_POST['matieres'] == 'no_mat') ? 'selected' : '' ?>>
                    Tout
                </option>
                <?php foreach ($matieres as $mat):
                    $nomMat = $mat->getNommatiere(); ?>
                    <option value="<?= htmlspecialchars($nomMat) ?>"
                            <?= (isset($_POST['matieres']) && $_POST['matieres'] == $nomMat) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nomMat) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <br>
            <fieldset style="border: none; padding: 0; margin-top: 10px;">
                <legend>Filtrer par :</legend>
                <input type="radio" id="filter_semestre" name="filter_type" value="semestre"
                        <?= (!isset($_POST['filter_type']) || $_POST['filter_type'] == 'semestre') ? 'checked' : '' ?>>
                <label for="filter_semestre">Semestre</label>

                <input type="radio" id="filter_mois" name="filter_type" value="mois"
                        <?= (isset($_POST['filter_type']) && $_POST['filter_type'] == 'mois') ? 'checked' : '' ?>>
                <label for="filter_mois">Mois</label>
            </fieldset>

            <div id="semestre_select">
                Semestre :
                <select name="semestres" id="semestreId">
                    <option value="no_sem"
                            <?= (!isset($_POST['semestres']) || $_POST['semestres'] == 'no_sem') ? 'selected' : '' ?>>
                        Tout
                    </option>
                    <option value="semestre1"
                            <?= (isset($_POST['semestres']) && $_POST['semestres'] == 'semestre1') ? 'selected' : '' ?>>
                        Semestre 1
                    </option>
                    <option value="semestre2"
                            <?= (isset($_POST['semestres']) && $_POST['semestres'] == 'semestre2') ? 'selected' : '' ?>>
                        Semestre 2
                    </option>
                </select>
            </div>

            <div id="mois_select" style="margin-top: 5px;">
                Mois :
                <select name="mois" <?= (isset($_POST['semestres']) && $_POST['semestres'] == 'semestre2') ? 'selected' : '' ?>>
                    <option value="nomonth">Tout</option>
                    <option value="sep">Septembre</option>
                    <option value="oct">Octobre</option>
                    <option value="nov">Novembre</option>
                    <option value="dec">Décembre</option>
                    <option value="jan">Janvier</option>
                    <option value="fev">Février</option>
                    <option value="mar">Mars</option>
                    <option value="avr">Avril</option>
                    <option value="mai">Mai</option>
                    <option value="juin">Juin</option>
                    <option value="juil">Juillet</option>
                </select>
            </div><br>
            Année :
            <input name="annee" type="number" min=2020 max="2025"/><br>
            <input type="submit" name="recherche" value="Rechercher">
            <a href="../controller/tendance.php" style="text-decoration: none;">
                <input type="button" value="Réinitialiser le filtre" style="margin-left: 10px;">
            </a>

            <a href="../controller/tendanceTest.php" style="text-decoration: none;"> <input type="button" value="Afficher le camembert" style="margin-left: 10px;"> </a>
        </form>


        <?php if (empty($absencesM)) { ?>
            <h2>Vous n'avez aucune absence</h2>
        <?php } else { ?>
            <table border="1" cellpadding="8" cellspacing="0" class="tab-absences">
                <thead>
                <tr class="premiere">
                    <th class="col_phone">Nom Prenom Date</th>
                    <th class="col_ordi">Nom</th>
                    <th class="col_ordi">Prénom</th>
                    <th class="col_ordi">Début</th>
                    <th class="col_tablet">Fin</th>
                    <th class="col_ordi">Retour</th>
                    <th class="col_ordi">Matière</th>
                    <th class="col_ordi">Cours</th>
                    <th class="col_ordi">Contrôle</th>
                    <th class="col_phone">Infos</th> </tr>
                </thead>
                <tbody>
                <?php foreach ($absencesM as $abs) :?>
                    <tr>
                        <td class="col_phone"><?php echo htmlspecialchars($abs->getLname()." ".$abs->getFname()." ".$abs->getDateStart()); ?></td>
                        <td class="col_ordi"><?php echo htmlspecialchars($abs->getLname()); ?></td>
                        <td class="col_ordi"><?php echo htmlspecialchars($abs->getFname()); ?></td>
                        <td class="col_ordi"><?php echo $abs->getDateStart(); ?></td>

                        <td class="col_tablet"><?php echo $abs->getDateEnd(); ?></td>

                        <td class="col_ordi"><?php echo $abs->getDateReturn(); ?></td>
                        <td class="col_ordi"><?php echo $abs->getMatiere(); ?></td>
                        <td class="col_ordi"><?php echo $abs->getCours(); ?></td>
                        <td class="col_ordi">
                            <?php echo $abs->getControle() ? 'Oui' : 'Non'; ?>
                        </td>

                        <td class="col_phone">
                            <a href="../controller/detail.php?datestart=<?= urlencode($abs->datestart) ?>&fname=<?= urlencode($abs->getFname()) ?>&lname=<?= urlencode($abs->getLname()) ?>">
                                Détails
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterTypeRadios = document.querySelectorAll('input[name="filter_type"]');
        const semestreSelect = document.getElementById('semestre_select');
        const moisSelect = document.getElementById('mois_select');

        function togglePeriodFields() {
            if (document.getElementById('filter_semestre').checked) {
                semestreSelect.style.display = 'block';
                moisSelect.style.display = 'none';
            } else {
                semestreSelect.style.display = 'none';
                moisSelect.style.display = 'block';
            }
        }

        filterTypeRadios.forEach(radio => {
            radio.addEventListener('change', togglePeriodFields);
        });

        // Initialisation au chargement de la page
        togglePeriodFields();
    });
</script>
</body>
</html>
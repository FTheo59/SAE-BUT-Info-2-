<?php
require_once "../../init.php";
// ÉTAPE 1 : GÉNÉRATION D'IDÉES [cite: 2026-01-07]
$chartData = isset($dataPoints) ? $dataPoints : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../view/tendance.css"> <title>GAE - Analyse des Absences</title>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>

    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script>
        window.onload = function () {
            // Pass PHP array to JavaScript
            var dataPoints = <?php echo json_encode($chartData, JSON_NUMERIC_CHECK); ?>;

            // If data is empty, handle gracefully (optional)
            if(dataPoints.length === 0) {
                dataPoints = [{label: "Aucune donnée", y: 1}];
            }

            var chart = new CanvasJS.Chart("chartContainer", {
                animationEnabled: true,
                exportEnabled: true,
                theme: "light2",
                title:{
                    text: "Répartition des Absences"
                },
                subtitles: [{
                    text: "Par Matière"
                }],
                data: [{
                    type: "pie",
                    showInLegend: true,
                    legendText: "{label}",
                    indexLabelFontSize: 14,
                    indexLabel: "{label} - #percent%",
                    yValueFormatString: "#,##0",
                    dataPoints: dataPoints
                }]
            });
            chart.render();
        }
    </script>
    <style>
        /* --- 1. CONFIGURATION PAR DÉFAUT (MOBILE < 600px) --- */
        .col_ordi, .col_tablet {
            display: none !important;
        }
        .col_phone {
            display: table-cell !important;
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
        <div class="dashboard-top">

            <div class="form-section">
                <form method="post" action="../controller/tendanceTest.php" id="ajaxForm" class="formu">

                    <?php if ($_SESSION["role"] != 3) : ?>
                        <label>Nom :</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">

                        <label>Prénom :</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                    <?php endif; ?>

                    <label>Matière :</label>
                    <select name="matieres" id="mat-select">
                        <option value="no_mat">Toutes</option>
                        <?php foreach ($matieres as $mat) : $nomMat = $mat->getNommatiere(); ?>
                            <option value="<?= htmlspecialchars($nomMat) ?>"><?= htmlspecialchars($nomMat) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <fieldset class="filter-type">
                        <legend>Filtrer par :</legend>
                        <input type="radio" id="filter_semestre" name="filter_type" value="semestre" checked>
                        <label for="filter_semestre">Semestre</label>
                        <input type="radio" id="filter_mois" name="filter_type" value="mois">
                        <label for="filter_mois">Mois</label>
                    </fieldset>

                    <div id="semestre_select">
                        <label>Semestre :</label>
                        <select name="semestres">
                            <option value="no_sem">Tous</option>
                            <option value="semestre1">Semestre 1</option>
                            <option value="semestre2">Semestre 2</option>
                        </select>
                    </div>

                    <div id="mois_select" class="hidden">
                        <label>Mois :</label>
                        <select name="mois">
                            <option value="nomonth">Tous</option>
                            <option value="sep">Septembre</option><option value="oct">Octobre</option>
                            <option value="nov">Novembre</option><option value="dec">Décembre</option>
                            <option value="jan">Janvier</option><option value="fev">Février</option>
                            <option value="mar">Mars</option><option value="avr">Avril</option>
                            <option value="mai">Mai</option><option value="juin">Juin</option>
                        </select>
                    </div>

                    <label>Année :</label>
                    <input name="annee" type="number" min="2020" max="2026" placeholder="Ex: 2024">

                    <div class="form-buttons">
                        <input type="submit" name="recherche" value="Rechercher" class="btn-search">
                        <a href="../controller/tendanceTest.php"><input type="button" value="Réinitialiser" class="btn-reset"></a>
                        <div>* Modifier une table ou recherchez pour commencez </div>
                    </div>
                </form>
            </div>

            <div class="chart-section">
                <div id="chartContainer"></div>
            </div>
        </div>
        <?php if (empty($absencesM)) { ?>
            <h2>Vous n'avez aucune absence</h2>
        <?php } else { ?>
            <br>
            <table border="1" cellpadding="8" cellspacing="0" class="tab-absences">
                <thead>
                <tr class="premiere">
                    <th class="col_ordi">Nom</th>
                    <th class="col_ordi">Prénom</th>
                    <th>Début</th>
                    <th class="col_tablet">Fin</th> <th class="col_ordi">Retour</th>
                    <th class="col_ordi">Matière</th>
                    <th class="col_ordi">Cours</th>
                    <th class="col_ordi">Contrôle</th>
                    <th class="col_phone">Infos</th> </tr>
                </thead>
                <tbody>
                <?php foreach ($absencesM as $abs) : ?>
                    <tr>
                        <td class="col_ordi"><?php echo htmlspecialchars($abs->getLname()); ?></td>
                        <td class="col_ordi"><?php echo htmlspecialchars($abs->getFname()); ?></td>

                        <td><?php echo $abs->getDateStart(); ?></td>

                        <td class="col_tablet"><?php echo $abs->getDateEnd(); ?></td>

                        <td class="col_ordi"><?php echo $abs->getDateReturn(); ?></td>
                        <td class="col_ordi"><?php echo $abs->getMatiere(); ?></td>
                        <td class="col_ordi"><?php echo $abs->getCours(); ?></td>
                        <td class="col_ordi">
                            <?php echo $abs->getControle() ? 'Oui' : 'Non'; ?>
                        </td>

                        <td class="col_phone">
                            <button type="button">Details</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

<script>
    const initialChartData = <?php echo json_encode($chartData, JSON_NUMERIC_CHECK); ?>;

</script>

<script src="../controller/tendanceTest.js"></script>

<script>
    // Gestion des toggles de l'interface
    document.querySelectorAll('input[name="filter_type"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const isSem = document.getElementById('filter_semestre').checked;
            document.getElementById('semestre_select').classList.toggle('hidden', !isSem);
            document.getElementById('mois_select').classList.toggle('hidden', isSem);
        });
    });
</script>
</body>
</html>
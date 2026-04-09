<?php
require_once "../../init.php";
$chartData = isset($dataPoints) ? $dataPoints : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../view/tendance.css">
    <title>GAE - Analyse des Absences</title>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <style>
        /* --- RESPONSIVE LOGIC --- */
        .col_ordi, .col_tablet { display: none !important; }
        .col_phone { display: table-cell !important; }

        @media screen and (min-width: 600px) and (max-width: 1100px) {
            .col_tablet { display: table-cell !important; }
            .col_ordi { display: none !important; }
        }

        @media screen and (min-width: 1101px) {
            .col_ordi { display: table-cell !important; }
            .col_tablet { display: none !important; }
            .col_phone { display: none !important; }
        }

        .tab-absences { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .hidden { display: none !important; }
    </style>
</head>
<body>
<?php include_once "../../Accueil/vue/navbar.php"; echo navbar(); ?>

<main>
    <div class="displayMatiere">
        <div class="dashboard-top">
            <!-- Section Formulaire -->
            <div class="form-section">
                <form method="post" id="ajaxForm" class="formu">
                    <?php if ($_SESSION["role"] != 3) : ?>
                        <label>Nom :</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                        <label>Prénom :</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                    <?php endif; ?>

                    <label>Matière :</label>
                    <select name="matieres">
                        <option value="no_mat">Toutes</option>
                        <?php foreach ($matieres as $mat) : ?>
                            <option value="<?= htmlspecialchars($mat->getNommatiere()) ?>"><?= htmlspecialchars($mat->getNommatiere()) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <fieldset class="filter-type">
                        <legend>Filtrer par :</legend>
                        <input type="radio" id="f_sem" name="filter_type" value="semestre" checked>
                        <label for="f_sem">Semestre</label>
                        <input type="radio" id="f_mois" name="filter_type" value="mois">
                        <label for="f_mois">Mois</label>
                    </fieldset>

                    <div id="semestre_select">
                        <select name="semestres">
                            <option value="no_sem">Tous les semestres</option>
                            <option value="semestre1">Semestre 1</option>
                            <option value="semestre2">Semestre 2</option>
                        </select>
                    </div>

                    <div id="mois_select" class="hidden">
                        <select name="mois">
                            <option value="nomonth">Tous les mois</option>
                            <option value="sep">Septembre</option><option value="oct">Octobre</option>
                            <option value="nov">Novembre</option><option value="dec">Décembre</option>
                            <option value="jan">Janvier</option><option value="fev">Février</option>
                        </select>
                    </div>

                    <label>Année :</label>
                    <input name="annee" type="number" min="2020" max="2026" placeholder="Ex: 2024">

                    <div class="form-buttons">
                        <input type="submit" value="Rechercher" class="btn-search">
                        <a href="tendanceTest.php"><input type="button" value="Réinitialiser" class="btn-reset"></a>
                    </div>
                </form>
            </div>

            <!-- Section Camembert -->
            <div class="chart-section" style="display: flex;">
                <div id="chartContainer" style="height: 370px; width: 100%;"></div>
            </div>
        </div>

        <!-- Section Tableau -->
        <table border="1" class="tab-absences">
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
            <tbody id="table-body">
            <!-- Rempli par le JS via AJAX -->
            </tbody>
        </table>
    </div>
</main>

<script>
    // Données initiales envoyées par PHP
    const initialChartData = <?php echo json_encode($dataPoints ?? [], JSON_NUMERIC_CHECK); ?>;
</script>
<script src="../controller/tendanceTest.js"></script>
<script>
    // Toggle entre Semestre et Mois
    document.querySelectorAll('input[name="filter_type"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const isSem = document.getElementById('f_sem').checked;
            document.getElementById('semestre_select').classList.toggle('hidden', !isSem);
            document.getElementById('mois_select').classList.toggle('hidden', isSem);
        });
    });
</script>
</body>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</html>
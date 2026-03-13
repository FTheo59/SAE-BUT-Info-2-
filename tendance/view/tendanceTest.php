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

        <div id="table-container">
            <table>
                <thead>
                <tr class="premiere">
                    <th>Nom</th><th>Prénom</th><th>Date début</th><th>Matière</th><th>Cours</th><th>Contrôle</th>
                </tr>
                </thead>
                <tbody id="table-body">
                <?php if (!empty($absencesM)) : ?>
                    <?php foreach ($absencesM as $abs) : ?>
                        <tr>
                            <td><?= htmlspecialchars($abs->getLname()) ?></td>
                            <td><?= htmlspecialchars($abs->getFname()) ?></td>
                            <td><?= htmlspecialchars($abs->getDatestart()) ?></td>
                            <td><?= htmlspecialchars($abs->getMatiere()) ?></td>
                            <td><?= htmlspecialchars($abs->getCours()) ?></td>
                            <td><?= $abs->getControle() ? 'Oui' : 'Non' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px; color:#666;">
                            Aucune absence ne correspond à ces filtres.
                        </td>
                    </tr>
                <?php endif; ?>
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
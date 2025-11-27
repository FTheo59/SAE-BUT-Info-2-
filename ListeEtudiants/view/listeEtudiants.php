<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants - Tendances Absences</title>
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f4f9;
        }
        main {
            display: flex;
            flex-grow: 1;
            padding: 20px;
        }
        .sidebar {
            width: 300px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-right: 20px;
            height: 80vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .sidebar h3 {
            margin-top: 0;
        }
        .search-form {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .search-form input, .search-form select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .search-form button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-form button:hover {
            background-color: #0056b3;
        }
        .student-list {
            flex-grow: 1;
            overflow-y: auto;
        }
        .student-link {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #333;
            border-bottom: 1px solid #eee;
        }
        .student-link:hover, .student-link.active {
            background-color: #e0e0e0;
            color: #000;
        }
        .content {
            flex-grow: 1;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .stat-card {
            padding: 20px;
            border-radius: 8px;
            color: white;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .stat-card h4 {
            margin: 0 0 10px 0;
            font-size: 1.2em;
        }
        .stat-card .count {
            font-size: 2.5em;
            font-weight: bold;
        }
        .bg-green { background-color: #28a745; }
        .bg-orange { background-color: #fd7e14; }
        .bg-red { background-color: #dc3545; }
    </style>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>

<main>
    <div class="sidebar">
        <h3>Recherche</h3>
        <form method="POST" class="search-form">
            <input type="text" name="nom" placeholder="Nom" value="<?= htmlspecialchars($nom) ?>">
            <input type="text" name="prenom" placeholder="Prénom" value="<?= htmlspecialchars($prenom) ?>">
            
            <label for="range_filter">Période :</label>
            <select name="range_filter" id="range_filter">
                <option value="7_days" <?= $rangeFilter == '7_days' ? 'selected' : '' ?>>7 Jours</option>
                <option value="14_days" <?= $rangeFilter == '14_days' ? 'selected' : '' ?>>14 Jours</option>
                <option value="30_days" <?= $rangeFilter == '30_days' ? 'selected' : '' ?>>30 Jours</option>
                <option value="1_year" <?= $rangeFilter == '1_year' ? 'selected' : '' ?>>1 An</option>
                <option value="all_time" <?= $rangeFilter == 'all_time' ? 'selected' : '' ?>>Total</option>
            </select>
            
            <label for="min_absences">Min. Absences :</label>
            <input type="number" name="min_absences" id="min_absences" min="0" value="<?= htmlspecialchars($minAbsences) ?>">
            
            <button type="submit">Filtrer</button>
        </form>

        <h3>Étudiants</h3>
        <div class="student-list">
            <?php if (empty($students)): ?>
                <p style="padding: 10px; color: #666;">Aucun étudiant trouvé.</p>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <a href="?idStudent=<?= $student->getIduser() ?>&nom=<?= urlencode($nom) ?>&prenom=<?= urlencode($prenom) ?>&range_filter=<?= urlencode($rangeFilter) ?>&min_absences=<?= urlencode($minAbsences) ?>" 
                       class="student-link <?= ($selectedStudent && $selectedStudent->getIduser() == $student->getIduser()) ? 'active' : '' ?>">
                        <?= htmlspecialchars($student->getLname() . ' ' . $student->getFname()) ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="content">
        <?php if ($selectedStudent): ?>
            <h2>Tendances pour <?= htmlspecialchars($selectedStudent->getFname() . ' ' . $selectedStudent->getLname()) ?></h2>
            
            <div class="stats-grid">
                <?php
                $periods = [
                    '7_days' => '7 Jours',
                    '14_days' => '14 Jours',
                    '30_days' => '30 Jours',
                    '1_year' => '1 An',
                    'all_time' => 'Total'
                ];
                
                foreach ($periods as $key => $label): 
                    $count = $absenceStats[$key];
                    $colorClass = 'bg-green';
                    if ($count > 5) {
                        $colorClass = 'bg-red';
                    } elseif ($count > 2) {
                        $colorClass = 'bg-orange';
                    }
                ?>
                    <div class="stat-card <?= $colorClass ?>">
                        <h4><?= $label ?></h4>
                        <div class="count"><?= $count ?></div>
                        <div>Absences</div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <p>Veuillez sélectionner un étudiant pour voir ses tendances d'absences.</p>
        <?php endif; ?>
    </div>
</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../view/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>Historique des fichiers</title>

    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>

<div class="import-section">
    <form method="post" action="../controller/recupFichier.php" enctype="multipart/form-data">
        <label>Veuillez insérer un fichier CSV :</label>
        <input type="file" name="fichier" accept=".csv" required>
        <input type="submit" name="submition" value="Importer">
    </form>
</div>

<?php if ($erreur): ?>
    <div class="error-message">
        <?= isset($messageErreur) ? $messageErreur : "Erreur inconnue." ?>
    </div>
<?php endif; ?>

<?php if (empty($hist)): ?>
    <h2>Vous n'avez jamais importé de fichier.</h2>
<?php else: ?>
    <h2>Historique de vos fichiers importés</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Nom du fichier</th>
            <th>Date d’import</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($hist as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row->getLnameFichier()) ?></td>
                <td><?= htmlspecialchars($row->getFnameFichier()) ?></td>
                <td><?= htmlspecialchars($row->getNomFichier()) ?></td>
                <td><?= htmlspecialchars($row->getDateHistorique()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

</body>
</html>
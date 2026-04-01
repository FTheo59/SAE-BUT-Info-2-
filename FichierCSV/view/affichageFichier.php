<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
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



<?php if (empty($hist)): ?>
    <h2>Vous n'avez jamais importé de fichier.</h2>
<?php else: ?>
    <h2>Historique de vos fichiers importés</h2>
    <div class="scrollable-table">
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Nom du fichier</th>
                    <th>Date d’import</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($hist as $row){?>
                    <tr>
                        <td><?= htmlspecialchars($row->getLnameFichier()) ?></td>
                        <td><?= htmlspecialchars($row->getFnameFichier()) ?></td>
                        <td><?= htmlspecialchars($row->getNomFichier()) ?></td>
                        <td><?= $row->getDateHistorique() ?></td>

                        <td>
                            <form action="../controller/DetailsHistorique.php" method="post">
                                <input type="hidden" name="DateImport" value="<?= $row->getDateHistorique() ?>">
                                <input type="hidden" name="idFichier" value="<?= $row->getIdHistorique() ?>">
                                <button type="submit" name="Détails" value="Détails">Détails</button>
                            </form>
                        </td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
    </div>
<?php endif; ?>

<script>
    window.onload = function() {
        const div = document.createElement("div");
        div.innerHTML = `
            <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
                ✅ Fichier Inséré
            </div>
        `;
        document.body.appendChild(div);

        setTimeout(() => {
            div.remove();
        }, 3000);
    };
</script>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

</body>
</html>
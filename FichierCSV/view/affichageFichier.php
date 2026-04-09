<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <style>
        /* --- Base Commune --- */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }

        /* --- 1. MOBILE (< 600px) --- */
        /* On cache tout sauf ce qui est strictement 'phone' */
        .col_ordi, .col_tablet { display: none !important; }
        .col_phone { display: table-cell !important; }

        /* --- 2. TABLETTE (600px - 1100px) --- */
        @media screen and (min-width: 600px) {
            /* Ici, le nom/prénom devient visible */
            .col_tablet { display: table-cell !important; }
        }

        /* --- 3. ORDINATEUR (> 1101px) --- */
        @media screen and (min-width: 1101px) {
            /* Ici, la date d'import devient enfin visible */
            .col_ordi { display: table-cell !important; }
        }

        .table-container {
            margin-left: 75px;
            margin-right: 75px;
        }
    </style>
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
    <div class="table-container">
    <div class="scrollable-table">
        <table class="tab-absences">
            <thead>
            <tr>
                <th class="col_tablet col_ordi">Nom</th>
                <th class="col_tablet col_ordi">Prénom</th>
                <th class="col_phone col_tablet col_ordi">Nom du fichier</th>
                <th class="col_ordi">Date d’import</th> <th class="col_phone col_tablet col_ordi">Details</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($hist as $row){ ?>
                <tr>
                    <td class="col_tablet col_ordi"><?= htmlspecialchars($row->getLnameFichier()) ?></td>
                    <td class="col_tablet col_ordi"><?= htmlspecialchars($row->getFnameFichier()) ?></td>
                    <td class="col_phone col_tablet col_ordi"><?= htmlspecialchars($row->getNomFichier()) ?></td>
                    <td class="col_ordi"><?= $row->getDateHistorique() ?></td>
                    <td class="col_phone col_tablet col_ordi">
                        <form action="../controller/DetailsHistorique.php" method="post">
                            <input type="hidden" name="DateImport" value="<?= $row->getDateHistorique() ?>">
                            <input type="hidden" name="idFichier" value="<?= $row->getIdHistorique() ?>">
                            <button type="submit" name="Détails" class="btn-details">Détails</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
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
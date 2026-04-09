<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <style>
        /* --- RÈGLES DE BASE --- */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #fcfcfc; }

        /* --- LOGIQUE DE DISPARITION PROGRESSIVE --- */

        /* 1. La Date de fin part en premier (dès qu'on descend sous 1250px) */
        @media screen and (max-width: 1250px) {
            .col_date_fin { display: none !important; }
        }

        /* 2. Le type de Cours part ensuite (sous 1100px - Ton breakpoint Tablette) */
        @media screen and (max-width: 1100px) {
            .col_cours { display: none !important; }
        }

        /* 3. Le Nom et Prénom partent en dernier (sous 750px - Approche Mobile) */
        @media screen and (max-width: 750px) {
            .col_nom_prenom { display: none !important; }
            table { font-size: 90%; } /* On réduit un peu le texte sur mobile */
        }

        /* Les colonnes 'Matière', 'Date début' et 'Contrôle' n'ont pas de classe de cache,
           donc elles restent visibles PARTOUT */

        .table-container {
            margin-left: 75px;
            margin-right: 75px;
        }
    </style>
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main>

    <h2>Détails des absences ajoutées <?php echo $nomFichier ?></h2>
        <?php if (empty($row)) { ?>
            <p >Aucune absence ajouté !</p>
        <?php } else {?>
    <div class="table-container">
            <table >
                <thead>
                <tr>
                    <th class="col_nom_prenom">Nom</th>
                    <th class="col_nom_prenom">Prenom</th>

                    <th>Date début</th>

                    <th class="col_date_fin">Date fin</th>

                    <th>Matière</th>

                    <th class="col_cours">Cours</th>

                    <th>Contrôle</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($abss as $row) {
                    $dStart = new DateTime($row["datestart"]);
                    $dEnd = new DateTime($row["dateend"]);
                    ?>
                    <tr>
                        <td class="col_nom_prenom"><?= htmlspecialchars($row['lname']) ?></td>
                        <td class="col_nom_prenom"><?= htmlspecialchars($row['fname']) ?></td>

                        <td><?= $dStart->format('d/m H\hi') ?></td>

                        <td class="col_date_fin"><?= $dEnd->format('d/m H\hi') ?></td>

                        <td><?= htmlspecialchars($row["nommatiere"]) ?></td>

                        <td class="col_cours"><?= htmlspecialchars($row["typecours"]) ?></td>

                        <td><?= $row["controle"] ? 'Oui' : 'Non' ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
    </div>


        <?php } ?>

    <button onclick="window.location.href='../controller/HistoriqueFichier.php'">
        Retour
    </button>

    <script>
        // Quand on soumet un formulaire, copier la valeur du textarea dans le champ caché correspondant
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                const comment = document.getElementById('comment').value;
                form.querySelector('input[name="comment"]').value = comment;
            });
        });
    </script>

</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
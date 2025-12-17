<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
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
</head>
<body>
<main>

    <h2>Détails des absences ajoutées <?php echo $nomFichier ?></h2>
        <?php if (empty($row)) { ?>
            <p >Aucune absence ajouté !</p>
        <?php } else {?>
        <table>
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Matière</th>
                <th>Cours</th>
                <th>Contrôle</th>
            </tr>
            </thead>
            <tbody>
            <?php $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

            foreach ($abss as $row) { ?>
                <tr>
                    <td><?= $row['lname'] ?></td>
                    <td><?= $row['fname'] ?></td>
                    <td><?php
                        $date = new DateTime($row["datestart"]);
                        $day = $date->format('d');
                        $month = $months[(int)$date->format('m')];
                        $year = $date->format('Y');
                        $hourMinute = $date->format('H\hi');

                        echo "$day $month $year $hourMinute"; ?></td>
                    <td><?php
                        $date = new DateTime($row["dateend"]);
                        $day = $date->format('d');
                        $month = $months[(int)$date->format('m')];
                        $year = $date->format('Y');
                        $hourMinute = $date->format('H\hi');

                        echo "$day $month $year $hourMinute"; ?></td>
                    <td><?= $row["nommatiere"]; ?></td>
                    <td><?= $row["typecours"]; ?></td>
                    <td><?= $row["controle"] ? 'Oui' : 'Non'?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>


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
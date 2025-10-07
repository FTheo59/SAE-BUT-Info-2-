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
</head>
<body>
<div class="displayAbsences">
    <p class="noffers">Nombre d'absences trouvées : <?php echo $noffers ?></p>

    <p>Voici la liste de vos absences :</p>

    <?php if (empty($absences)) { ?>
        <h2>Vous n'avez aucune absence</h2>
    <?php } else { ?>


        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($abs->fname); ?></td>
                    <td><?php echo htmlspecialchars($abs->lname); ?></td>
                    <td><?php echo htmlspecialchars($abs->datestart); ?></td>
                    <td><?php echo htmlspecialchars($abs->dateend); ?></td>
                    <td><?php echo htmlspecialchars($abs->datereturn); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

    <?php
    include_once "../../Accueil/vue/footer.php";
    echo footer();
    ?>
</div>
</body>
</html>

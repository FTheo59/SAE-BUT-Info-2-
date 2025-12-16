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

    <h2>Justification d’absence</h2>
    <form method="post" action="approvedProof.php">

        <table>
            <thead>
            <tr>
                <th>Sélection</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Matière</th>
                <th>Cours</th>
                <th>Contrôle</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($res as $row) { ?>
                <tr>
                    <td>
                        <input type="checkbox" checked="checked" name="idabsSelect[]" value="<?= $row['idabs'] ?>">
                        <input type="hidden" name="idabsAll[]" value="<?= $row['idabs'] ?>">

                    </td>
                    <td><?= $row["datestart"]; ?></td>
                    <td><?= $row["dateend"]; ?></td>
                    <td><?= $row["datereturn"]; ?></td>
                    <td><?= $row["nommatiere"]; ?></td>
                    <td><?= $row["typecours"]; ?></td>
                    <td><?= $row["controle"] ? 'Oui' : 'Non'; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <h3>Commentaire : </h3> <br>
        <textarea id="commentApprouver" name="comment" placeholder="Commentaire..."></textarea> <br> <br>


        <input type="hidden" name="id2" value="<?= $id ?>">
        <button type="submit" name="validation">Valider</button>

    </form>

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
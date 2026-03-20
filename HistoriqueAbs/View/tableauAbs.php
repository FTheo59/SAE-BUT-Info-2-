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
<main class="displayAbsences">
    <div class="displayAbsences">
        <form method="Post" class="formu">
            Nom :
            <input type="text" id="nom" name="nom">
            Prénom :
            <input type="text" id="prenom" name="prenom">
        </form>
    <p>Voici l'historique des décisions d'absences avec justificatif/s donnée/s :</p>


    <?php if (count($absences) === 0) { ?>
        <h2>Vous n'avez aucune absence</h2>
        <!-- Si aucune absence n’est trouvée -->
    <?php } else { ?>

        <!-- Sinon, affichage du tableau des absences -->
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr class="premiere">
                <th>Nom</th>
                <th>Prenom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Motif</th>
                <th>Details</th>
            </tr>
            </thead>
            <tbody id="resultats">
            <?php foreach ($absences as $abs) { ?>
                <tr>
                    <td><?php echo $abs->getLname(); ?></td>
                    <td><?php echo $abs->getfname(); ?></td>
                    <!-- Affichage des différentes propriétés de l’objet Absence -->
                    <td><?php echo $abs->getDateStart(); ?></td>
                    <td><?php echo $abs->getDateEnd(); ?></td>
                    <td><?php echo $abs->getDateReturn() ?></td>
                    <td><?php echo $abs->getMotif() ?></td>
                    <td>
                        <form method="post" action="../controller/detailsAbsences.php">
                            <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                            <input type="hidden" name="lname" value="<?= $abs->getLname(); ?>">
                            <input type="hidden" name="fname" value="<?= $abs->getfname(); ?>">
                            <button type="submit" name="justification">Details</button>
                        </form>
                    </td>
                    <!-- Colonne prévue pour des actions futures (ex : bouton voir plus) -->
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

<script>
    let timer;

    document.getElementById("nom").addEventListener("keyup", rechercher);
    document.getElementById("prenom").addEventListener("keyup", rechercher);

    function rechercher() {
        clearTimeout(timer);

        timer = setTimeout(() => {
            let nom = document.getElementById("nom").value;
            let prenom = document.getElementById("prenom").value;

            fetch("../controller/AjaxRecherche.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "nom=" + encodeURIComponent(nom) + "&prenom=" + encodeURIComponent(prenom)
            })
                .then(res => res.text())
                .then(data => {
                    document.getElementById("resultats").innerHTML = data;
                });

        }, 300);
    }
</script>
</body>
</html>

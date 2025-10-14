<?php require_once "../../init.php";
?>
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

<?php
if ($_SESSION["role"] != 3) {
?>
<div class="displayAbsences">
    <form method="Post">
        nom : <input type="text" name="nom">
        prenom : <input type="text" name="prenom">
        prenom : <input type="submit" name="recherche">
    </form>
    <?php }?>
    <p>Voici la liste des absences à justifier :</p>


    <?php if (empty($absences)) {?>
        <h2>Vous n'avez aucune absence à justifier</h2>
    <?php } else { ?>


        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Justifier</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs) {?>
                <tr>
                    <td><?php echo $abs->getLname(); ?></td>
                    <td><?php echo $abs->getFname(); ?></td>
                    <td><?php echo $abs->getDateStart(); ?></td>
                    <td><?php echo $abs->getDateEnd(); ?></td>
                    <td><?php echo $abs->getDateReturn(); ?></td>
                    <td>
                        <form method="post" action="../view/affichageProof.php">
                            <input type="hidden" name="id" value="<?php echo $abs->getIdProof(); ?>">
                            <input type="hidden" name="lname" value="<?php echo $abs->getLname(); ?>">
                            <input type="hidden" name="fname" value="<?php echo $abs->getFname(); ?>">
                            <input type="hidden" name="date_start" value="<?php echo $abs->getDateStart(); ?>">
                            <input type="hidden" name="date_end" value="<?php echo $abs->getDateEnd(); ?>">
                            <input type="hidden" name="date_return" value="<?php echo $abs->getDateReturn(); ?>">
                            <button type="submit" name="justification">Approuver</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

</div>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>


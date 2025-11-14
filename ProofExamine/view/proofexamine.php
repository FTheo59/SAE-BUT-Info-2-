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
<main>


<?php
if ($_SESSION["role"] != 3) {
?>
<div class="displayAbsences">
    <form method="Post" class="formu">
        Nom :
        <input type="text" name="nom"
               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
        <br>Prénom :
        <input type="text" name="prenom"
               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
        <input type="submit" name="recherche" value="Rechercher">
    </form>
    <?php }?>
    <p>Voici la liste des absences à justifier :</p>


    <?php if (empty($absences)) {?>
        <h2>Vous n'avez aucune absence à justifier</h2>
    <?php } else { ?>


        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr class="premiere">
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Matiere</th>
                <th>Cours</th>
                <th>Controle</th>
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
                    <td><?php echo $abs->getMatiere(); ?></td>
                    <td><?php echo $abs->getCours(); ?></td>
                    <td><?php if ($abs->getControle()){ echo 'Oui'; } else{echo 'Non'; } ?></td>
                    <td>
                        <form method="post" action="../controller/affichageProof.php">
                            <input type="hidden" name="id" value="<?= $abs->getIdProof(); ?>">
                            <button type="submit" name="justification">Approuver</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

</div>
</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>


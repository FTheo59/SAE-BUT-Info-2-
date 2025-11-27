<?php
require_once "../../init.php"; ?>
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
    <?php } ?>
    <p>Voici la liste de toutes les absences :</p>


    <?php if (empty($absences)) { ?>
        <h2>Vous n'avez aucune absence</h2>


    <?php } else {
        if ($_SESSION["role"] == 3) {
            echo '<a href="../../Proof/controller/ProofPage.php">
                <button
                        id="justification">
                    Ajouter des justificatifs
                </button></a>';
        }

        ?>


    <div class="scrollable-table">
        <table>
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <?php if ($_SESSION["role"] != 3): ?>
                    <th>Date retour</th>
                <?php endif; ?>
                <th>Matiere</th>
                <th>Cours</th>
                <th>Controle</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs): ?>
                <tr>
                    <td><?= $abs->getLname(); ?></td>
                    <td><?= $abs->getFname(); ?></td>
                    <td><?= $abs->getDateStart(); ?></td>
                    <td><?= $abs->getDateEnd(); ?></td>
                    <?php if ($_SESSION["role"] != 3): ?>
                        <td><?= $abs->getDateReturn(); ?></td>
                    <?php endif; ?>
                    <td><?= $abs->getMatiere(); ?></td>
                    <td><?= $abs->getCours(); ?></td>
                    <td><?= $abs->getControle() ? 'Oui' : 'Non'; ?></td>
                </tr>
            <?php endforeach; }?>
            </tbody>
        </table>
    </div>
</div>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
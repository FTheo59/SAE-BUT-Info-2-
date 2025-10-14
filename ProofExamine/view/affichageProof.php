<?php
require_once "../../init.php";?>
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
if (isset($_POST['justification'])) {
    $id = htmlspecialchars($_POST['id']);
    $nom = htmlspecialchars($_POST['lname']);
    $prenom = htmlspecialchars($_POST['fname']);
    $dateDebut = htmlspecialchars($_POST['date_start']);
    $dateFin = htmlspecialchars($_POST['date_end']);
    $dateRetour = htmlspecialchars($_POST['date_return']);
    ?>

    <h2>Justification d’absence</h2>
    <p><strong>Nom :</strong> <?= $nom ?></p>
    <p><strong>Prénom :</strong> <?= $prenom ?></p>
    <p><strong>Date début :</strong> <?= $dateDebut ?></p>
    <p><strong>Date fin :</strong> <?= $dateFin ?></p>
    <p><strong>Date retour :</strong> <?= $dateRetour ?></p>

    <form method="post" action="../controller/approvedProof.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" name="valide" value="valide">Valider</button>
    </form>

    <form method="post" action="../controller/approvedProof.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" name="invalide" value="invalide">Invalide</button>
    </form>


    <?php
} else {
    echo "<p>Aucune donnée reçue.</p>";
}
?>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>

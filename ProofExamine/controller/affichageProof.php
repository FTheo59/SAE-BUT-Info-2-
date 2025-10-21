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

<?php
try {
    include_once "../../modele/Absence.php";
    include "../../InfosBDD.php";
    include "../../gestionDroits.php";

    $hostDBB = new InfosBDD();
    $host = $hostDBB->getHost();
    $dbname = $hostDBB->getDBname();
    $user = $hostDBB->getUser();
    $password = $hostDBB->getPassword();

    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_POST['id'];
    if (empty($id)){
        echo "id manquant";
    }

    $stmt = $conn->prepare("
        SELECT account.lname, account.fname, absence.datestart, absence.dateend, absence.datereturn
            FROM account join absence using(iduser)
            Join proof using (idproof)
            LEFT JOIN proofexamine using(idproof)
        WHERE proof.idProof = :id
    ");
    $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    $res = $stmt->fetchAll();

    $nom = $res[0]["lname"];
    $prenom = $res[0]["fname"];
    $dateDebut = $res[0]["datestart"];
    $dateFin = $res[0]["dateend"];
    $dateRetour = $res[0]["datereturn"];

}catch (PDOException $e) {
    echo $e;
}
?>

    <h2>Justification d’absence</h2>
    <p><strong>Nom :</strong> <?= $nom ?></p>
    <p><strong>Prénom :</strong> <?= $prenom ?></p>
    <p><strong>Date début :</strong> <?= $dateDebut ?></p>
    <p><strong>Date fin :</strong> <?= $dateFin ?></p>
    <p><strong>Date retour :</strong> <?= $dateRetour ?></p>

    <form method="post" action="approvedProof.php">
        <input type="hidden" name="id2" value="<?= $id; ?>">
        <button type="submit" name="validation" value="validation">Valider</button>
    </form>
    <form method="post" action="approvedProof.php">
        <input type="hidden" name="id2" value="<?= $id; ?>">
        <button type="submit" name="invalidation" value="invalidation">Invalide</button>
    </form>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>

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

    $stmt = $conn->prepare("
            FROM account join absence using(iduser)
            Join proof using (idproof)
            LEFT JOIN proofexamine using(idproof)
    ");
    $res = $stmt->fetchAll();

    $nom = $res[0]["lname"];
    $prenom = $res[0]["fname"];
}catch (PDOException $e) {
    echo $e;
}
?>


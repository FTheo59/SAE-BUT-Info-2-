<?php

require_once "../../init.php"; ?>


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
    $port = $hostDBB->getPort();

    $conn = new PDO("pgsql:host=$host;dbname=$dbname;port=$port", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_POST['id'];

    if (isset($id)) {

        $stmt = $conn->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved 
                FROM account join absence using(iduser)
                Join proof using (idproof)
                LEFT JOIN proofexamine using(idproof)
            WHERE idProof = :id
        ");
        $stmt->bindParam(":id", $id );
        $res = $stmt->fetchAll();

        $nom = $res[0]["lname"];
        $prenom = $res[0]["fname"];
        $dateDebut = $res[0]["dateStart"];
        $dateFin = $res[0]["dateEnd"];
        $dateRetour = $res[0]["dateReturn"];
    }
}catch (PDOException $e) {
    echo $e;
}
require "../view/affichageProof.php";
?>


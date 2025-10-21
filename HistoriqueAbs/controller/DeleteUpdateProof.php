<?php
include "../../InfosBDD.php";
include "../../gestionDroits.php";


$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

try {

    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $idProof = $_GET["idProof"];
    // Si aucun nom ni prénom n’est saisi, on récupère toutes les absences
    echo $idProof;
    // Requête SQL : récupère toutes les absences avec jointures sur les tables account et proofexamine
    $stmt = $pdo->prepare("SELECT idabs FROM absence join proof USING (idProof) WHERE idproof=:idproof");
    $stmt->bindParam(":idproof", $idProof);
    $stmt->execute();
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $idabs = $abss[0]["idabs"];
    echo $idabs;
    $upt = $pdo->prepare("Update absence SET idProof=null WHERE idabs=:idabs");
    $upt->bindParam(":idabs", $idabs);
    $upt->execute();

    $delete1 = $pdo->prepare("DELETE FROM proofexamine WHERE idProof=:idproof");
    $delete1->bindParam(":idproof", $idProof);
    $delete1->execute();

    $delete1 = $pdo->prepare("DELETE FROM proof WHERE idProof=:idproof");
    $delete1->bindParam(":idproof", $idProof);
    $delete1->execute();


} catch (PDOException $e) {
    echo $e->getMessage();
}
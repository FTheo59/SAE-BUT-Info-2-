<?php
include "../../init.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {

    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $idProof = $_GET["idProof"];

    if (isset($_GET['idProof'])) {
        $idProof = $_GET['idProof']; // Récupère la valeur
        echo "L'ID reçu est : " . htmlspecialchars($idProof);
    } else {
        echo "Aucun idProof reçu.";
    }
    // Requête SQL : récupère toutes les absences avec jointures sur les tables account et proofexamine
    $stmt = $pdo->prepare("SELECT idabs FROM absence join proof USING (idProof) WHERE idproof=:idproof");
    $stmt->bindParam(":idproof", $idProof);
    $stmt->execute();
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $idabs = $abss[0]["idabs"];
    $upt = $pdo->prepare("Update absence SET idProof=null WHERE idabs=:idabs");
    $upt->bindParam(":idabs", $idabs);
    $upt->execute();

    $delete1 = $pdo->prepare("Update proofexamine set idproof=null WHERE idProof=:idproof");
    $delete1->bindParam(":idproof", $idProof);
    $delete1->execute();

    $delete1 = $pdo->prepare("DELETE FROM proof WHERE idProof=:idproof");
    $delete1->bindParam(":idproof", $idProof);
    $delete1->execute();


} catch (PDOException $e) {
    echo $e->getMessage();
}

include_once "../View/tableauAbs.php";
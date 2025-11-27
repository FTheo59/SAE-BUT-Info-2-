<?php
include "../../init.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {

    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    if (isset($_POST['idProof'])) {
        $idProof = $_POST['idProof'];
    }

    if (isset($_POST['idAbs']))
    {
        $idAbs = $_POST['idAbs'];
    }

    $upt = $pdo->prepare("Update absence SET idProof=null WHERE idabs=:idabs and idproof=:idproof");
    $upt->bindParam(":idabs", $idAbs);
    $upt->bindParam(":idproof", $idProof);
    $upt->execute();

    print_r('passer');

    $delete1 = $pdo->prepare("Update proofexamine set idproof=null, blocked= false WHERE idabs=:idabs and idproof=:idproof");
    $delete1->bindParam(":idabs", $idAbs);
    $delete1->bindParam(":idproof", $idProof);
    $delete1->execute();

    print_r('passer');
} catch (PDOException $e) {
    echo $e->getMessage();
}

header("Location: ../controller/histAbs.php");
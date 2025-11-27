<?php
require_once "../../init.php";
require_once "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {
    include_once "../../modele/Absence.php";
    include "../../InfosBDD.php";


    $pdo = new InfosBDD();
    $conn = $pdo->connexion();

    $id = $_POST['id'];
    if (empty($id)){
        echo "id manquant";
    }

    $stmt = $conn->prepare("
    SELECT absence.idabs,absence.datestart,absence.dateend,absence.datereturn,matiere.nommatiere,absence.typecours,absence.controle,proof.comment,proofexamine.approved
    FROM proofexamine JOIN absence ON absence.idAbs = proofexamine.idAbs
    RIGHT JOIN proof ON proof.idProof = absence.idProof 
    JOIN matiere ON matiere.idMatiere = absence.idMatiere
    WHERE absence.idProof = :id
  AND Absence.idUser = :iduser;
");
    $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
    $stmt->bindValue(":iduser", $_SESSION['idUser'], PDO::PARAM_INT);
    $stmt->execute();
    $res = $stmt->fetchAll();



}catch (PDOException $e) {
    echo $e;
}
$comment = ' ';

require_once "../View/detailsAbsencesStudent.php";
?>

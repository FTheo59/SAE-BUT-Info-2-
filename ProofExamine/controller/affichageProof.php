<?php
require_once "../../init.php";

include "../../gestionDroits.php";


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
        SELECT absence.idabs, absence.datestart, absence.dateend, absence.datereturn, matiere.nommatiere, absence.typecours, absence.controle
            FROM account join absence using(iduser)
            Join proof using (idproof)
            join matiere using(idMatiere)
        WHERE proof.idProof = :id
        order by absence.datestart;
    ");
    $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    $res = $stmt->fetchAll();



}catch (PDOException $e) {
    echo $e;
}
$comment = ' ';
require_once '../view/affichageProof.php';
?>
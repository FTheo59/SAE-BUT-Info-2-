<?php
require_once "../../init.php";
require "../../InfosBDD.php";
include "../../gestionDroits.php";
include "../../modele/Mail.php";

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}



try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();
    $comment = $_POST['comment'] ?? "";
    $id = $_POST['id2'];

    // If the "validation" button was clicked
    if (isset($_POST['validation'])) {

        $SelectAbsence = $_POST['idabsSelect'] ?? [];
        $AllAbsence = $_POST['idabsAll'] ?? [];
        $UnselectAbsence = array_diff($AllAbsence, $SelectAbsence);


        $sql = $pdo->prepare('UPDATE proof set comment = :comment WHERE idProof = :id');
        $sql->bindValue(":comment", $comment, PDO::PARAM_STR);
        $sql->bindValue(":id", $id, PDO::PARAM_INT);
        $sql->execute();



        // SQL query: mark the proof as approved and blocked
        foreach ($SelectAbsence as $abs) {
            $stmt = $pdo->prepare("
                    UPDATE proofexamine SET approved = true, blocked = true, date = now() WHERE idAbs = :id
                ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $abs);
            $stmt->execute();

        }


        foreach ($UnselectAbsence as $abs) {
            $stmt = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now() WHERE idabs = :id
            ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $abs);
            $stmt->execute();
        }


        // Redirect the user back to the proof examination page
        header('Location: ../controller/proofexamine.php?proof=success' );
        exit();

    }

} catch (PDOException $e) {
    echo $e;
}
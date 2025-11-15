<?php
require_once "../../init.php";
require "../../InfosBDD.php";



try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();
    $commentApprouve = $_POST['commentApprouver'] ?? "";
    $commentRefuser = $_POST['commentRefuser'] ?? "";
    $id = $_POST['id2'];

    // If the "validation" button was clicked
    if (isset($_POST['validation'])) {

        $SelectAbsence = $_POST['idabsSelect'] ?? [];
        $AllAbsence = $_POST['idabsAll'] ?? [];
        $UnselectAbsence = array_diff($AllAbsence, $SelectAbsence);


        print_r($comment);


        // SQL query: mark the proof as approved and blocked
        foreach ($SelectAbsence as $abs) {
            $stmt = $pdo->prepare("
                    UPDATE proofexamine SET approved = true, blocked = true, date = now(), comment = :comment WHERE idAbs = :id
                ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $abs);
            $stmt->bindParam(":comment", $commentApprouve);
            $stmt->execute();

        }


        foreach ($UnselectAbsence as $abs) {
            $stmt = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now(), comment = :comment WHERE idabs = :id
            ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $abs);
            $stmt->bindParam(":comment", $commentRefuser);
            $stmt->execute();
        }

        // Redirect the user back to the proof examination page
        header('Location: ../controller/proofexamine.php' );
        exit();
    }

} catch (PDOException $e) {
    echo $e;
}
<?php
require_once "../../init.php";
require "../../InfosBDD.php";
include_once "../../modele/EnvoiMailJust.php";



try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();
    $comment = $_POST['comment'] ?? "";
    $id = $_POST['id2'];
    $envoyerMail = new Mail();
    $message = "<h1>Une ou plusieurs de vos absences a été prise en compte, veuillez vérifier vos absences.</h1><br><br>Cordialement,<br>GAE UPHF";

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

            // recupere l’email de cette absence
            $stmt = $pdo->prepare("
                SELECT a.email
                FROM Absence ab
                JOIN Account a ON a.idUser = ab.idUser
                WHERE ab.idAbs = :id
            ");
            $stmt->bindParam(":id", $abs);
            $stmt->execute();

            $email1 = $stmt->fetchColumn();
            foreach ($email1 as $mail) {
                $envoyerMail->envoieWithM($message, $mail);
            }

            $stmt2 = $pdo->prepare("
                UPDATE ProofExamine
                SET approved = true, blocked = true, date = now()
                WHERE idAbs = :id
            ");
            $stmt2->bindParam(":id", $abs);
            $stmt2->execute();
        }


        foreach ($UnselectAbsence as $abs) {

            // recupere l’email de cette absence
            $stmt = $pdo->prepare("
                SELECT a.email
                FROM Absence ab
                JOIN Account a ON a.idUser = ab.idUser
                WHERE ab.idAbs = :id
            ");
            $stmt->bindParam(":id", $abs);
            $stmt->execute();
            $email2 = $stmt->fetchColumn();

            foreach ($email2 as $mail) {
                $envoyerMail->envoieWithM($message, $mail);
            }

            $stmt2 = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now() WHERE idabs = :id
            ");
            // Bind the proof ID parameter to the query
            $stmt2->bindParam(":id", $abs);
            $stmt2->execute();
        }

        // Redirect the user back to the proof examination page
        header('Location: ../controller/proofexamine.php' );
        exit();

    }

} catch (PDOException $e) {
    echo $e;
}
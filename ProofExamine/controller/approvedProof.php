<?php
require_once "../../init.php";
require "../../InfosBDD.php";
include_once "../../modele/EnvoiMailJust.php";


try {
    $cpt = 0;
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();
    $comment = $_POST['comment'] ?? "";
    $id = $_POST['id2'];
    $envoyerMail = new Mail();
    $message = '
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333; line-height: 1.6;">
    <div style="background-color: #f8f9fa; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #0056b3; margin-top: 0;">Mise à jour de votre assiduité</h2>
        
        <p>Bonjour,</p>
        
        <p>Nous vous informons que <strong>le statut de vos absences a été mis à jour</strong>.</p>
        
        <p>Une ou plusieurs de vos justifications ont été traitées et prises en compte. Nous vous invitons à consulter votre espace personnel pour vérifier les détails.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <p style="font-size: 0.9em; color: #666;">
            Cordialement,<br>
            <strong>L\'équipe GAE - UPHF</strong>
        </p>
        
        <div style="font-size: 0.8em; color: #999; margin-top: 20px; text-align: center;">
            Ceci est un message automatique, merci de ne pas y répondre.
        </div>
    </div>
</div>';
    $test = null;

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
            if ($test == null) {
                $test = $abs;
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
            if ($test == null) {
                $test = $abs;
            }
            $stmt2 = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now() WHERE idabs = :id
            ");
            // Bind the proof ID parameter to the query
            $stmt2->bindParam(":id", $abs);
            $stmt2->execute();
        }

        print_r('caca');


        // recupere l’email de cette absence
        $stmt = $pdo->prepare("
                SELECT a.email 
                FROM Absence ab
                JOIN Account a ON a.idUser = ab.idUser
                WHERE ab.idAbs = :id
                LIMIT 1; 
            ");
        $stmt->bindParam(":id", $test);
        $stmt->execute();
        $email2 = $stmt->fetch();
        $envoyerMail->envoieWithM($message, $email2[0]);


        print_r('caca2');

        // Redirect the user back to the proof examination page
        //header('Location: ../controller/proofexamine.php');
        //exit();

    }


} catch (PDOException $e) {
    echo $e;
}
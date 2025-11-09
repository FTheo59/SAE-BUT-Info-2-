<?php
require "../../init.php";
include "../../InfosBDD.php";

try {

    //database connection
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    if (isset($_POST['Soumettre'])) {
        if (isset($_SESSION["idUser"])) {
            $email = $_SESSION["email"];
            $fname = $_SESSION["fname"];
            $lname = $_SESSION["lname"];

            $dateDebut = str_replace("T", " ", $_POST['dateDebut']) . ":00";
            $dateFin = str_replace("T", " ", $_POST['dateFin']) . ":00";
            $motif = $_POST['motif'];
            $description = $_POST['description'];

            $timestamp = time();
            $justificatif = $_FILES['proof']['name'];

            //Ajoute un justificatif dans la base de donnee
            $req = $pdo->prepare('
            INSERT INTO Proof (idproof, datestart, dateend, motif, fileproof, comment, creationdate)
            VALUES (DEFAULT, :dateDebut, :dateFin, :motif, :justificatif, :comment, now())
            RETURNING idproof
            ');
            $req->bindParam(":dateDebut", $dateDebut);
            $req->bindParam(":dateFin", $dateFin);
            $req->bindParam(":motif", $motif);
            $req->bindParam(":justificatif", $justificatif);
            $req->bindParam(":comment", $description);

            $req->execute();
            $idProof = $req->fetchColumn();

            //ajoute l'examination de la justification dans la base de donnee
            $req3 = $pdo->prepare('
            INSERT INTO proofexamine(idproofexamine, idproof, approved, blocked, date, comment)
            VALUES (DEFAULT, :idProof, false, false, null, null)
            ');
            $req3->bindParam(":idProof", $idProof);

            $req3->execute();

            if (isset($idProof)) {
                //Ajoute la justifiaction pour l'absence justifiée
                $req2 = $pdo->prepare('
                UPDATE absence SET idproof = :id where absence.datestart >= :dateDebut AND absence.dateend <= :dateFin and absence.idproof is null
            ');
                $req2->bindParam(":id", $idProof);
                $req2->bindParam(":dateDebut", $dateDebut);
                $req2->bindParam(":dateFin", $dateFin);

                if ($req2->execute()) {
                    header("location: ../../Accueil/controleur/Accueil.php");
                    exit();
                }
            }
        }
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
require_once "../Vue/proofpage.php";
?>
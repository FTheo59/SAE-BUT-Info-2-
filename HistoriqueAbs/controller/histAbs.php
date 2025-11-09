<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    // Check if the 'nom' (last name) field was submitted via POST
    $nom = $_POST["nom"] ?? "";
    // Check if the 'prenom' (first name) field was submitted via POST
    $prenom = $_POST["prenom"] ?? "";

    // If the search button was clicked
    if (isset($_POST["recherche"])) {
        // Case 1: No first name and no last name provided → select all non-blocked absences
        if ($nom == '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof, matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                    FROM matiere join absence using(idmatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof) 
                    where proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
        } // Case 2: Only first name provided → filter by first name (case insensitive)
        elseif ($nom == '' && $prenom != '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof,matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                    FROM  matiere join absence using(idmatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":prenom", $prenom);
        } // Case 3: Only last name provided → filter by last name (case insensitive)
        elseif ($nom != '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof,matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                    FROM  matiere join absence using(idmatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(lname, :nom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
        }  // Case 4: Both first name and last name provided → filter by both (case insensitive)
        else {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof,matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                    FROM  matiere join absence using(idmatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 and similarity(lname, :nom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
        }

        // Execute the prepared query and fetch all results
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        // Default case: if no search is made, retrieve all unblocked absences that have a proof examined
        $stmt = $pdo->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof,matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                                     FROM  matiere join absence using(idmatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                                     where proofexamine.blocked is true");
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if (count($abss) != 0) {

        // Ensure $abss is defined even if no results were found
        $abss = $abss ?? [];

        // Convert the fetched associative arrays into Absence objects
        $absences = [];
        foreach ($abss as $row) {
            $absenceA = new Absence(
                $row['lname'],
                $row['fname'],
                $row['datestart'],
                $row['dateend'],
                $row['datereturn'],
                $row['idproof'],
                $row['nommatiere'],
                $row['typecours'],
                $row['controle']
            );
            $absenceA->setCommentaire($row['comment']);
            $absences[] = $absenceA;
        }

        $noffers = count($absences);
        $conn = null;
        $stmt = null;
        $abss = null;
    }else{
        $absences = [];
    }

} catch (PDOException $e) {
    echo $e->getMessage();

}

require_once "../View/tableauAbs.php";
?>





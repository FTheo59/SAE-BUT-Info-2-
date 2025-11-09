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
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof, matiere.nommatiere, absence.typecours, absence.controle
                    FROM matiere
                    JOIN absence USING (idMatiere)
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    where blocked is false";
            $stmt = $pdo->prepare($sql);
        } // Case 2: Only first name provided → filter by first name (case insensitive)
        elseif ($nom == '' && $prenom != '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof, matiere.nommatiere, absence.typecours, absence.controle
                    FROM matiere
                    JOIN absence USING (idMatiere) 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":prenom", $prenom);
        } // Case 3: Only last name provided → filter by last name (case insensitive)
        elseif ($nom != '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof, matiere.nommatiere, absence.typecours, absence.controle
                    FROM matiere
                    JOIN absence USING (idMatiere) 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(lname, :nom) > 0.3 and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
        }         // Case 4: Both first name and last name provided → filter by both (case insensitive)
        else {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof, matiere.nommatiere, absence.typecours, absence.controle
                    FROM matiere
                    JOIN absence USING (idMatiere) 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 AND similarity(lname, :nom) > 0.3 and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
        }

        // Execute the prepared query and fetch all results
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        // Default case: if no search is made, retrieve all unblocked absences that have a proof examined
        $stmt = $pdo->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idProof, matiere.nommatiere, absence.typecours, absence.controle
            FROM account 
            join absence USING (idUser)
            join matiere USING (idMatiere)
            Join proof using (idproof)
            JOIN proofexamine using(idproof)
            where blocked is false
            
        ");
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Ensure $abss is defined even if no results were returned
    $abss = $abss ?? [];

    // Initialize an array to store Absence objects
    $absences = [];
    // Convert each database row into an Absence object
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

        $absences[] = $absenceA;

    }

    $noffers = count($absences);

} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/proofexamine.php";
?>

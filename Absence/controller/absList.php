<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}



try {
    $hostDBB = new InfosBDD();
    $conn = $hostDBB->connexion();

    // Retrieve form input values (if provided) for first and last name
    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';

    // If the logged-in user has the "student" role (role = 3)
    if ($_SESSION['role'] == 3) {


        // Use the student's own first and last name from the session
        $nom = $_SESSION["lname"];
        $prenom = $_SESSION["fname"];
        // Prepare a query to get the student's absences without proof
        $stmt = $conn->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, absence.idproof, nommatiere, absence.typecours, absence.controle
            FROM account left join absence using (iduser) join matiere using(idmatiere)
            WHERE fname = :prenom AND lname = :nom and absence.idproof is null
            ORDER BY datestart, dateend desc;
        ");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);



    } else {

        // If the user is not a student (e.g., admin or responsible)
        if (isset($_POST["recherche"])) {
            // When the search button is clicked

            // Case 1: No first name and no last name provided → select all absences
            if ($nom == '' && $prenom == '') {
                //requete pour recuperer les absences des etudiant en tant qu'un autre role
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                        FROM absence  join matiere USING (idMatiere)
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        where datereturn is not null
                        ORDER BY datestart, dateend desc";
                $stmt = $conn->prepare($sql);
            }

            // Case 2: Only first name provided → filter by first name
            elseif ($nom == '' && $prenom != '') {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                        FROM absence  join matiere USING (idMatiere)
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname,:prenom) > 0.3 and datereturn is not null
                        ORDER BY datestart, dateend desc";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":prenom", $prenom);
            }

            // Case 3: Only last name provided → filter by last name
            elseif ($nom != '' && $prenom == '') {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                        FROM absence  join matiere USING (idMatiere)
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname,:nom) > 0.3 and datereturn is not null
                        ORDER BY datestart, dateend desc";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":nom", $nom);
            }
            // Case 4: Both first name and last name provided → filter by both
            else {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                        FROM absence join matiere USING (idMatiere)
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname,:prenom) > 0.3 AND similarity(lname,:nom) > 0.3 and datereturn is not null
                        ORDER BY datestart, dateend desc";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":nom", $nom);
                $stmt->bindParam(":prenom", $prenom);
            }

            // Execute the query and fetch all matching rows
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        // Default case: if no search is performed, display all absences
        else {
            $stmt = $conn->prepare("
                SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                FROM absence  join matiere USING (idMatiere)
                LEFT JOIN account USING (idUser) 
                LEFT JOIN proofexamine USING (idProof)
                where datereturn is not null
                ORDER BY datestart, dateend desc
            ");
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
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
    // Display a secure error message if a PDO exception occurs
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

// Finally, load the view that displays the absence table
require_once "../View/tableauAbs.php";
?>

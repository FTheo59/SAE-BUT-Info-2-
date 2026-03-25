<?php
require_once "../../init.php";
include_once "../../modele/ProofAValide.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}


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
            $sql = "SELECT Account.fname,Account.lname,proof.datestart as DateS,proof.dateend as dateE,datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    where ProofExamine.blocked is false
                    GROUP BY Proof.idProof, Account.fname, Account.lname,datereturn;";
            $stmt = $pdo->prepare($sql);
        } // Case 2: Only first name provided → filter by first name (case insensitive)
        elseif ($nom == '' && $prenom != '') {
            $sql = "SELECT Account.fname,Account.lname, proof.dateStart as dateS  ,Proof.dateEnd as dateE , datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    WHERE similarity(fname, :prenom) > 0.3 and blocked is false
                    GROUP BY Proof.idProof, Account.fname, Account.lname,datereturn;
                    ";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":prenom", $prenom);
        } // Case 3: Only last name provided → filter by last name (case insensitive)
        elseif ($nom != '' && $prenom == '') {
            $sql = "SELECT Account.fname,Account.lname, proof.dateStart as dateS  ,Proof.dateEnd as dateE , datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    WHERE similarity(lname, :nom) > 0.3 and blocked is false
                    GROUP BY Proof.idProof, Account.fname, Account.lname,datereturn;
                    ";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
        }         // Case 4: Both first name and last name provided → filter by both (case insensitive)
        else {
            $sql = "SELECT Account.fname,Account.lname, proof.dateStart as dateS  ,Proof.dateEnd as dateE , datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    WHERE similarity(fname, :prenom) > 0.3 AND similarity(lname, :nom) > 0.3 and blocked is false
                    GROUP BY Proof.idProof, Account.fname, Account.lname,datereturn;
                    ";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
        }

        // Execute the prepared query and fetch all results
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        // Default case: if no search is made, retrieve all unblocked absences that have a proof examined
        $stmt = $pdo->prepare("SELECT Account.fname,Account.lname, proof.dateStart as dateS  ,Proof.dateEnd as dateE , datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    where ProofExamine.blocked is false
                    group by Account.fname,Account.lname, proof.dateStart  ,proof.dateEnd, datereturn ,Proof.idProof;
            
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
        $absenceA = new ProofAValide(
            $row['lname'],
            $row['fname'],
            $row['dates'],
            $row['datee'],
            $row['datereturn'],
            $row['motif'],
            $row['id']
        );

        $absences[] = $absenceA;

    }

    $noffers = count($absences);

} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/proofexamine.php";
?>

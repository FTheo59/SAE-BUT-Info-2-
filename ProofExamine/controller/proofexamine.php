<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

try {

    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();


    if (isset($_POST["nom"])){
        $nom = $_POST["nom"];
    }
    else{
        $nom = "";
    }

    if (isset($_POST["prenom"])) {
        $prenom = $_POST["prenom"];
    }
    else{
        $prenom = "";
    }


    if (isset($_POST["recherche"])) {
        if ($nom == '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                    FROM absence 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    where blocked is false";
            $stmt = $pdo->prepare($sql);
        } elseif ($nom == '' && $prenom != '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                    FROM absence 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE LOWER(fname) = LOWER(:prenom) and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":prenom", $prenom);
        } elseif ($nom != '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                    FROM absence 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE LOWER(lname) = LOWER(:nom) and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
        } else {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                    FROM absence 
                    LEFT JOIN account USING (idUser) 
                    LEFT JOIN proofexamine USING (idProof)
                    WHERE LOWER(fname) = LOWER(:prenom) AND LOWER(lname) = LOWER(:nom) and blocked is false";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
        }

        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        $stmt = $pdo->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idProof
            FROM account join absence USING (idUser)
            Join proof using (idproof)
            JOIN proofexamine using(idproof)
            where blocked is false
            
        ");
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    $abss = $abss ?? [];

    $absences = [];
    foreach ($abss as $row) {
        $absenceA = new Absence(
            $row['lname'],
            $row['fname'],
            $row['datestart'],
            $row['dateend'],
            $row['datereturn'],
            $row['idproof']
        );

        $absences[] = $absenceA;

    }

    $noffers = count($absences);

} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/proofexamine.php";
?>

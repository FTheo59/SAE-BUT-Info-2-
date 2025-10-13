<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];

    if ($_SESSION['role'] == 3) {
        $nom = $_SESSION["lname"];
        $prenom = $_SESSION["fname"];

        $stmt = $conn->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved 
                              FROM absence LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                              WHERE fname = :prenom and lname = :nom");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    else {
        if ($nom == '' and $prenom == '') {
            $stmt = $conn->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved 
                                      FROM absence LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)");
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }


    if (isset($_POST["recherche"]) and $_SESSION["role"] != 3) {


        // Requête SQL
        $stmt = $conn->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved 
                              FROM absence LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                              WHERE fname = :prenom and lname = :nom");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    $absences = [];
    foreach ($abss as $row) {
        $absenceA = new Absence(
            $row['lname'],
            $row['fname'],
            $row['datestart'],
            $row['dateend'],
            $row['datereturn']
        );
        $absences[] = $absenceA;
    }
    $noffers = count($absences);

} catch (PDOException $e) {
    echo $e->getMessage();

}

require_once "../View/tableauAbs.php";
?>





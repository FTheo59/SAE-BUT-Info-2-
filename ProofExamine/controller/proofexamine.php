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
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';

    if ($_SESSION['role'] == 3) {
        $nom = $_SESSION["lname"];
        $prenom = $_SESSION["fname"];

        $stmt = $conn->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved 
            FROM absence 
            LEFT JOIN account USING (idUser) 
            LEFT JOIN proofexamine USING (idProof)
            WHERE fname = :prenom AND lname = :nom
        ");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        if (isset($_POST["recherche"])) {
            if ($nom == '' && $prenom == '') {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)";
                $stmt = $conn->prepare($sql);
            } elseif ($nom == '' && $prenom != '') {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE LOWER(fname) = LOWER(:prenom)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":prenom", $prenom);
            } elseif ($nom != '' && $prenom == '') {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE LOWER(lname) = LOWER(:nom)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":nom", $nom);
            } else {
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idProof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE LOWER(fname) = LOWER(:prenom) AND LOWER(lname) = LOWER(:nom)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":nom", $nom);
                $stmt->bindParam(":prenom", $prenom);
            }

            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } else {
            $stmt = $conn->prepare("
                SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idProof
                FROM account join absence using(iduser)
                Join proof using (idproof)
                JOIN proofexamine using(idproof)
                where not blocked
                
            ");
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
            json_encode($abss);
        }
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

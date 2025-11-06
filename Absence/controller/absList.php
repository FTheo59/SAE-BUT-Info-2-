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

        //requete pour recuperer les information des absences concernant l'etudiant connecte
        $stmt = $conn->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, absence.idproof
            FROM account left join absence using (iduser)
            WHERE fname = :prenom AND lname = :nom and absence.idproof is null
        ");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        if (isset($_POST["recherche"])) {
            if ($nom == '' && $prenom == '') {
                //requete pour recuperer les absences des etudiant en tant qu'un autre role
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)";
                $stmt = $conn->prepare($sql);
            } elseif ($nom == '' && $prenom != '') {
                //requete pour recuperer les absences des etudiant en tant qu'un autre role en recherchant son nom
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idproof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE LOWER(fname) = LOWER(:prenom)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":prenom", $prenom);
            } elseif ($nom != '' && $prenom == '') {
                //requete pour recuperer les absences des etudiant en tant qu'un autre role en recherchant son prenom
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof
                        FROM absence 
                        LEFT JOIN account USING (idUser) 
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE LOWER(lname) = LOWER(:nom)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":nom", $nom);
            } else {
                //requete pour recuperer les absences des etudiant en tant qu'un autre role en recherchant son nom et son prenom
                $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved , proofexamine.idproof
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

            //requete pour recuperer les absences des etudiant en tant qu'un autre role
            $stmt = $conn->prepare("
                SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof
                FROM absence 
                LEFT JOIN account USING (idUser) 
                LEFT JOIN proofexamine USING (idProof)
            ");
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    $abss = $abss ?? [];

    //recupère les informations des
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
    $conn=null;
    $stmt=null;
    $abss=null;
} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../View/tableauAbs.php";
?>

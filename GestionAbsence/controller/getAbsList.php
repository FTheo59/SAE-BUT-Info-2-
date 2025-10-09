<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";
if (!isset($_SESSION['user']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);

    // Requête SQL
    $stmt = $conn->prepare("SELECT lname, fname, datestart, dateend, datereturn FROM absence");
    $stmt->execute();
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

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





<?php
require_once "../../init.php";
require("../../Absence/View/tableauAbs.php");

include "../../InfosBDD.php";

$hostDBB = new InfosBDD(); // BDD connection area
$host=$hostDBB->getHost(); // Host request
$dbname=$hostDBB->getDBname(); // DBname request
$user=$hostDBB->getUser(); // User request
$password=$hostDBB->getPassword(); // Password request

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password); // BDD connection


// Requête SQL avec jointure sur account
    $stmt = $conn->prepare("SELECT lname, fname, datestart, dateend, datereturn FROM absence JOIN account USING (idUser);");

    $stmt->execute();
    $abss = $stmt->fetchAll();
    $absences = array();
    foreach ($abss as $abs) {
        $absenceA = new Absence($abs);
        $absences[] = $absenceA;
    }

    if (!$stmt) {
        echo "REQUETE NON FAITE";
    }
} catch (PDOException $e) {
    echo $e->getMessage();
}

?>



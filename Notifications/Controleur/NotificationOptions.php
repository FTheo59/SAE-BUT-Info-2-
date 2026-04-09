<?php //c-r
// Include necessary files
require_once "../../init.php";
include "../../InfosBDD.php";


// Include file for managing user rights
include "../../gestionDroits.php";

// Check if user is logged in and has the necessary rights
if (!isset($_SESSION['user']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    // Redirect to home page if not authorized
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

// Create an instance of InfosBDD to get database connection information
$hostDBB = new InfosBDD();

// Get database connection information
$host = $hostDBB->getHost(); // Host request
$dbname = $hostDBB->getDbname(); // DBname request
$user = $hostDBB->getUser(); // User request
$password = $hostDBB->getPassword(); // Password request

try {
    // Create a PDO connection to the database
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password); // BDD connection in a try

    $stmt = $conn->prepare("SELECT ng.groupid, ng.groupname, CASE WHEN nga.idUser IS NOT NULL THEN TRUE ELSE FALSE END AS activer FROM NotificationsGroup ng LEFT JOIN NotificationsGroupAccount nga ON ng.groupid = nga.groupid AND nga.idUser = :idUser;");
    $stmt->bindParam(':idUser', $_SESSION['user']['iduser']);
    $stmt->execute();
    $groups = $stmt->fetchAll();


} catch (PDOException $e) {
    // Display any errors that occur during database operations
    echo "Erreur: " . $e->getMessage();
}


require("../vue/NotificationOptions.php");
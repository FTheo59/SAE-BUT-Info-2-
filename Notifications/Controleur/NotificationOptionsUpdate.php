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
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password); // BDD connection in a try


    //delte all the notification group for the user
    $stmt = $conn->prepare("DELETE FROM NotificationsGroupAccount WHERE idUser = :idUser;");
    $stmt->bindParam(':idUser', $_SESSION['user']['iduser']);
    $stmt->execute();


    // Query to get skill data from database
    $ngroups = $conn->prepare("SELECT * FROM NotificationsGroup;");
    $ngroups->execute();

    // Loop through skill data and insert into skilloffer table if selected
    foreach ($ngroups->fetchAll() as $ngroup) {
        if (isset($_POST[$ngroup['groupid']])) {
            $stmt = $conn->prepare("INSERT INTO NotificationsGroupAccount VALUES (:groupid, :iduser)");
            $stmt->bindParam(':groupid', $ngroup['groupid']);
            $stmt->bindParam(':iduser', $_SESSION['user']['iduser']);
            $stmt->execute();
        }
    }

    header("Location: NotificationOptions.php");

} catch (PDOException $e) {
    // Display any errors that occur during database operations
    echo "Erreur: " . $e->getMessage();
}


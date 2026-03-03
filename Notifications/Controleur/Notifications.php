<?php


include "../../modele/Notification.php";
include_once "../../InfosBDD.php";



if(isset($_GET['user'])) {
    echo json_encode(getNotifications());
}

function getNotifications()
{
    global $conn;
    try {

        $userid = $_GET['user'];

        $hostDBB = new InfosBDD();

// Retrieve database connection settings
        $host = $hostDBB->getHost(); // Get host name
        $dbname = $hostDBB->getDbname(); // Get database name
        $user = $hostDBB->getUser(); // Get database user
        $password = $hostDBB->getPassword();

        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

        $stmt = $conn->prepare("SELECT * FROM notification WHERE iduser = :iduser ORDER BY date DESC");
        $stmt->bindParam(':iduser', $userid);
        $stmt->execute();
        return $stmt->fetchAll();


    } catch (PDOException $e) {
        // If an exception occurs, print an error message
        echo "Error: " . $e->getMessage();
    }

    return null;
}


function getNotificationsNb()
{
    try {
        $hostDBB = new InfosBDD();

        // Retrieve database connection settings
        $host = $hostDBB->getHost(); // Get host name
        $dbname = $hostDBB->getDbname(); // Get database name
        $user = $hostDBB->getUser(); // Get database user
        $password = $hostDBB->getPassword();

        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

        $userid = $_SESSION['user']['iduser'];

        $stmt = $conn->prepare("SELECT * FROM notification WHERE iduser = :iduser and seen = false");
        $stmt->bindParam(':iduser', $userid);
        $stmt->execute();
        $notifications = $stmt->fetchAll();

        return count($notifications);

    } catch (PDOException $e) {
        // If an exception occurs, print an error message
        echo "Error: " . $e->getMessage();
    }

    return null;
}

function notify($iduser, $title, $message, $link)
{
    try {
        $hostDBB = new InfosBDD();

        // Retrieve database connection settings
        $host = $hostDBB->getHost(); // Get host name
        $dbname = $hostDBB->getDbname(); // Get database name
        $user = $hostDBB->getUser(); // Get database user
        $password = $hostDBB->getPassword();

        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);


        $stmt = $conn->prepare("INSERT INTO notification (iduser, title, message, date, link) VALUES (:iduser, :title, :message, :date, :link)");

        $stmt->bindParam(':iduser', $iduser);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':message', $message);
        $stmt->bindValue(':date', time());
        $stmt->bindParam(':link', $link);

        $stmt->execute();

    } catch (PDOException $e) {
        // If an exception occurs, print an error message
        echo "Error: " . $e->getMessage();
    }

    return null;
}

function notifygroup($groupid, $title, $message, $link)
{
    try {
        $hostDBB = new InfosBDD();

        // Retrieve database connection settings
        $host = $hostDBB->getHost(); // Get host name
        $dbname = $hostDBB->getDbname(); // Get database name
        $user = $hostDBB->getUser(); // Get database user
        $password = $hostDBB->getPassword();

        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

        $stmt = $conn->prepare("SELECT * FROM NotificationsGroupAccount WHERE groupid = :idgroup");
        $stmt->bindParam(':idgroup', $groupid);
        $stmt->execute();
        $users = $stmt->fetchAll();

        foreach ($users as $user) {
            notify($user['iduser'], $title, $message, $link);
        }

    } catch (PDOException $e) {
        // If an exception occurs, print an error message
        echo "Error: " . $e->getMessage();
    }

    return null;
}
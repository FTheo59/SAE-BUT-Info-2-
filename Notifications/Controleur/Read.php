<?php

if (isset($_GET['idnotification'])) {

    include_once "../../InfosBDD.php";
    include_once "../../init.php";

    $hostDBB = new InfosBDD();

    // Retrieve database connection settings
    $host = $hostDBB->getHost(); // Get host name
    $dbname = $hostDBB->getDbname(); // Get database name
    $user = $hostDBB->getUser(); // Get database user
    $password = $hostDBB->getPassword();

    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

    // Check if 'idnotification' is set to "all" to update all notifications as seen
    if ($_GET['idnotification'] == "all") {
        // Prepare a SQL statement to update all notifications as seen for the current user
        $sql2 = $conn->prepare("UPDATE notification SET seen = true WHERE iduser = :iduser");
        $sql2->bindParam(':iduser', $_SESSION['user']['iduser']);
        $sql2->execute();

        echo "ok";

    } else {
        // If a specific 'idnotification' is passed, get details about the specific notification
        $sql1 = $conn->prepare("SELECT * FROM notification WHERE idnotification = :idnotification");
        $sql1->bindParam(':idnotification', $_GET['idnotification']);
        $sql1->execute();
        $notification = $sql1->fetch();
        // If the notification is not already marked as seen, update it
        if (!$notification['seen']) {
            $sql2 = $conn->prepare("UPDATE notification SET seen = true WHERE idnotification = :idnotification");
            $sql2->bindParam(':idnotification', $_GET['idnotification']);
            $sql2->execute();
        }

        // If the notification contains a link, redirect to that link
        if ($notification['link'] != null) {
            header("Location: $notification[link]");
        } else {
            // If no link exists, redirect to the referring URL (the page the request came from)
            $url = $_SERVER['HTTP_REFERER'];
            header("Location: $url");
        }


    }

}
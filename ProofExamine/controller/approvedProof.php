
<?php
require_once "../../init.php";
require "../../InfosBDD.php";



$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if (isset($_POST['id2'])) {
        if (isset($_POST['validation'])) {
            $stmt = $conn->prepare("
            UPDATE proofexamine SET approved = true, blocked = true WHERE idproof = :id
        ");
            $stmt->bindParam(":id", $_POST['id2']);
            $stmt->execute();

            header('Location: ../controller/proofexamine.php' );
            exit();

        }

        if (isset($_POST["invalidation"])) {
            $stmt = $conn->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now() WHERE idproof = :id
            ");
            $stmt->bindParam(":id", $_POST["id2"]);
            $stmt->execute();

            header('Location: ../controller/proofexamine.php' );
            exit();

        }
    }
} catch (PDOException $e) {
    echo $e;
}

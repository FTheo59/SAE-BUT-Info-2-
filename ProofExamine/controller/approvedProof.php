<?php
require "../../init.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

$conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['id'])) {

    if (isset($_POST["valide"])) {
        $stmt = $conn->prepare("
            UPDATE proofExamine
            set approved = true, blocked = true
            where idproof = :id
        ");
        $stmt->bindParam(":id", $_POST["id"]);
        $stmt->execute();

        header('Location: http://localhost:63342/SAE-BUT-Info-2/ProofExamine/controller/proofexamine.php');

    }

    if (isset($_POST["invalide"])) {
        $stmt = $conn->prepare("
                UPDATE proofExamine
                set approved = false, blocked = true
                where idproof = :id
            ");
        $stmt->bindParam(":id", $_POST["id"]);
        $stmt->execute();

        header('Location: ../controller/proofexamine.php');
    }
}
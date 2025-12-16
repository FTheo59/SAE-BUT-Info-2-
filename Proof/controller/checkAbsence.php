<?php
require "../../init.php";
include "../../InfosBDD.php";

header('Content-Type: application/json');

if (!isset($_SESSION["idUser"])) {
    echo json_encode(['exists' => false, 'error' => 'User not logged in']);
    exit;
}

if (!isset($_POST['dateDebut']) || !isset($_POST['dateFin'])) {
    echo json_encode(['exists' => false, 'error' => 'Missing dates']);
    exit;
}

try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $idUser = $_SESSION["idUser"];
    $dateDebut = str_replace("T", " ", $_POST['dateDebut']) . ":00";
    $dateFin = str_replace("T", " ", $_POST['dateFin']) . ":00";

    $sql = $pdo->prepare("SELECT COUNT(*) FROM absence WHERE datestart >= :dateDebut AND dateend <= :dateFin AND idUser = :idUser");
    $sql->bindParam(":dateDebut", $dateDebut);
    $sql->bindParam(":dateFin", $dateFin);
    $sql->bindParam(":idUser", $idUser);
    $sql->execute();
    
    $count = $sql->fetchColumn();

    file_put_contents('debug_absence.log', date('Y-m-d H:i:s') . " - User: $idUser, Start: $dateDebut, End: $dateFin, Count: $count\n", FILE_APPEND);

    echo json_encode(['exists' => $count > 0]);

} catch (Exception $e) {
    echo json_encode(['exists' => false, 'error' => $e->getMessage()]);
}

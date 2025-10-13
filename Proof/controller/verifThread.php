<?php
require "../../init.php";
include "../../InfosBDD.php";
require_once "../../modele/Proof.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

$pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$proofverif = new Proof();

while (true) {
    $proofverif->verif($pdo);
    sleep(1800);
}
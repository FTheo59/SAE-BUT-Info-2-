<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

$proofs_json = "";
// Variables passées à la vue
$absences = $absences ?? [];
$proofs = [];

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Récupération des justificatifs examinés
    $requ = $conn->prepare('SELECT * FROM public.proof');
    $requ->execute();
    $proofs = $requ->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>Nombre de lignes: " . count($proofs) . "</pre>";


} catch (PDOException $e) {
    echo $e->getMessage();
    $proofs_json = json_encode(["error" => $e->getMessage()]);
    $proofs = [];
}

// Passage des justificatifs à la vue
require_once "../vue/tableauProof.php";
?>

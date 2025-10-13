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

    // Récupération de tous les justificatifs
    $requ = $conn->prepare('SELECT * FROM public.proof');
    $requ->execute();
    $allProofs = $requ->fetchAll(PDO::FETCH_ASSOC);

    // Récupération des décisions pour chaque justificatif
    $requ = $conn->prepare('SELECT idproof, approved, blocked FROM public.proofexamine ORDER BY date DESC');
    $requ->execute();
    $decisions = $requ->fetchAll(PDO::FETCH_ASSOC);

    // Indexation des décisions par idproof
    $decisionMap = [];
    foreach ($decisions as $d) {
        if (!isset($decisionMap[$d['idproof']])) {
            $decisionMap[$d['idproof']] = $d;
        }
    }

    // Tri des justificatifs
    $proofs_no_decision = [];
    $proofs_accepted = [];
    $proofs_refused = [];

    foreach ($allProofs as $proof) {
        $idproof = $proof['idproof'] ?? $proof['id'] ?? $proof['proof_id'];
        if (!isset($decisionMap[$idproof])) {
            $proofs_no_decision[] = $proof;
        } else {
            $dec = $decisionMap[$idproof];
            if ($dec['approved'] === 't' || $dec['approved'] === true) {
                $proofs_accepted[] = $proof;
            } elseif ($dec['blocked'] === 't' || $dec['blocked'] === true) {
                $proofs_refused[] = $proof;
            } else {
                $proofs_refused[] = $proof;
            }
        }
    }

    // Passage des tableaux triés à la vue
    $proofs = [
        'no_decision' => $proofs_no_decision,
        'accepted' => $proofs_accepted,
        'refused' => $proofs_refused
    ];

} catch (PDOException $e) {
    echo $e->getMessage();
    $proofs_json = json_encode(["error" => $e->getMessage()]);
    $proofs = [
        'no_decision' => [],
        'accepted' => [],
        'refused' => []
    ];
}

// Passage des justificatifs à la vue
require_once "../vue/tableauProof.php";
?>

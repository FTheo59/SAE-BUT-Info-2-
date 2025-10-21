<?php
require "../../init.php";
include "../../InfosBDD.php";
require_once "../../modele/Proof.php";

try {
    $pdo = new InfosBDD();
    $pdo = $pdo->connexion();

    $proofverif = new Proof();

    while (true) {
        $proofverif->verif($pdo);
        sleep(1800);
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
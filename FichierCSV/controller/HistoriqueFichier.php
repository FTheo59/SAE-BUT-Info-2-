<?php

require_once "../../init.php";
require_once "../../modele/Historique.php";
require_once "../../InfosBDD.php";
require_once "../../gestionDroits.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

$hist = [];
$erreur = false;

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ✅ Vérifie la session avant la requête
    if (!isset($_SESSION["idUser"])) {
        throw new Exception("Aucun utilisateur connecté !");
    }

    $stmt = $pdo->prepare("
        SELECT idfichier, nomfichier, lname, fname, dateimport 
        FROM historiquefichier 
        JOIN account USING(iduser) 
        ORDER BY dateimport DESC
    ");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $r) {
        $hist[] = new Historique(
            $r['nomfichier'],
            $r['lname'],
            $r['fname'],
            $r['dateimport'],
            $r['idfichier']
        );
    }

} catch (PDOException $e) {
    $erreur = true;
    $messageErreur = "Erreur PDO : " . htmlspecialchars($e->getMessage());
} catch (Exception $e) {
    $erreur = true;
    $messageErreur = htmlspecialchars($e->getMessage());
}

require_once "../view/affichageFichier.php";
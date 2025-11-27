<?php

require_once "../../init.php";
require_once "../../modele/Historique.php";
require_once "../../InfosBDD.php";
require_once "../../gestionDroits.php";




if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

$hist = [];
$erreur = false;

try {
    $hostDBB = new InfosBDD();
    $pdo = $hostDBB->connexion();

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
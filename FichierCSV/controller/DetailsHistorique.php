<?php

require_once "../../init.php";
require_once "../../modele/Historique.php";
require_once "../../InfosBDD.php";
require_once "../../gestionDroits.php";
include "../../modele/Absence.php";



if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}


try {
    if (isset($_POST['DateImport'])) {
        $hostDBB = new InfosBDD();
        $pdo = $hostDBB->connexion();

        $dateStr = trim($_POST["DateImport"]); // ex: "15 novembre 2025 15h55"

        $moisFr = [
            "janvier" => "01",
            "février" => "02", "fevrier" => "02",
            "mars" => "03",
            "avril" => "04",
            "mai" => "05",
            "juin" => "06",
            "juillet" => "07",
            "août" => "08", "aout" => "08",
            "septembre" => "09",
            "octobre" => "10",
            "novembre" => "11",
            "décembre" => "12", "decembre" => "12"
        ];

        preg_match(
            '/(\d{1,2}) ([\p{L}]+) (\d{4}) (\d{1,2})h(\d{2})/u',
            $dateStr,
            $matches
        );


        if (!$matches) {
            die("Format de date invalide : $dateStr");
        }

        $jour = str_pad($matches[1], 2, "0", STR_PAD_LEFT);
        $moisTxt = strtolower($matches[2]);
        $annee = $matches[3];
        $heure = str_pad($matches[4], 2, "0", STR_PAD_LEFT);
        $minute = $matches[5];

        if (!isset($moisFr[$moisTxt])) {
            die("Mois invalide : $moisTxt");
        }

        $mois = $moisFr[$moisTxt];
        $dateImportSql = "$annee-$mois-$jour $heure:$minute:00";

        $test = $pdo->prepare("SELECT dateImport FROM historiquefichier WHERE idfichier = :idFichier");
        $test->bindValue(":idFichier", $_POST['idFichier'] + 1);
        $test->execute();
        $dateImportSuivant = $test->fetchColumn();

        $test2 = $pdo->prepare("SELECT nomfichier FROM historiquefichier WHERE idfichier = :idFichier");
        $test2->bindValue(":idFichier", $_POST['idFichier']);
        $test2->execute();
        $nomFichier = $test2->fetchColumn();

        if ($dateImportSuivant != '') {

            $sql = $pdo->prepare("Select lname, fname, datestart, dateend, nommatiere, typecours, controle from account join absence using (iduser) join matiere using(idmatiere) join proofexamine using (idabs) WHERE proofexamine.date > :dateImport and proofexamine.date < :dateImportSuivant");
            $sql->bindValue(':dateImport', $dateImportSql);
            $sql->bindValue(':dateImportSuivant', $dateImportSuivant);
            $sql->execute();
            $abss = $sql->fetchAll();
        }else{

            $sql = $pdo->prepare("Select lname, fname, datestart, dateend, nommatiere, typecours, controle from account join absence using (iduser) join matiere using(idmatiere) join proofexamine using (idabs) WHERE proofexamine.date > :dateImport");
            $sql->bindValue(':dateImport', $dateImportSql);
            $sql->execute();
            $abss = $sql->fetchAll();

        }





        // Convert the fetched associative arrays into Absence objects
        $absences = [];
        foreach ($abss as $row) {
            $absenceA = new Absence(
                $row['lname'],
                $row['fname'],
                $row['datestart'],
                $row['dateend'],
                null,
                null,
                $row['nommatiere'],
                $row['typecours'],
                $row['controle']
            );
            $absences[] = $absenceA;
        }

    }
} catch (PDOException $e) {
    $erreur = true;
    $messageErreur = "Erreur PDO : " . htmlspecialchars($e->getMessage());
} catch (Exception $e) {
    $erreur = true;
    $messageErreur = htmlspecialchars($e->getMessage());
}

require_once "../view/affichageDetailsHistorique.php";

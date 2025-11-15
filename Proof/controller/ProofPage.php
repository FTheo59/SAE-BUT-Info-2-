<?php
require "../../init.php";
include "../../InfosBDD.php";

function calculerDateRetour(string $dateDebut, string $dateFin): string
{
    $start = new DateTime($dateDebut);
    $end = new DateTime($dateFin);

    $dayOfWeek = $end->format('N'); // 1=Lundi ... 7=Dimanche
    $heureFinJournee = ($dayOfWeek == 4 || $dayOfWeek == 6) ? '12:30:00' : '17:00:00';
    $finJournee = new DateTime($end->format('Y-m-d') . " $heureFinJournee");


    if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
        // Même jour : retour = fin de l’absence si avant fin de journée

        if ($end < $finJournee) {
            $dateRetour = $end;
        } else {
            $dateRetour = clone $start;
            $dateRetour->modify('+1 day');
            $day = $dateRetour->format('N');
            if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
            if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi
        }
    } else {
        // Absence sur plusieurs jours : retour = lendemain matin
        $dateRetour = clone $end;
        $dateRetour->modify('+1 day');

        // Ajuster pour week-end
        $day = $dateRetour->format('N');
        if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
        if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi

        $dateRetour->setTime(8, 0, 0); // retour à 08:00
    }

    return $dateRetour->format('Y-m-d H:i:s');
}

try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    if (isset($_POST['Soumettre']) && isset($_SESSION["idUser"])) {

        $idUser = $_SESSION["idUser"];
        $email = $_SESSION["email"];
        $fname = $_SESSION["fname"];
        $lname = $_SESSION["lname"];

        $dateDebut = str_replace("T", " ", $_POST['dateDebut']) . ":00";
        $dateFin = str_replace("T", " ", $_POST['dateFin']) . ":00";
        $motif = ($_POST['motif'] === "Autre" && !empty($_POST['autreOption'])) ? $_POST['autreOption'] : $_POST['motif'];
        $description = $_POST['description'];
        $justificatif = $_FILES['proof']['name'];

        // --- Détecter si justification trop tardive (>2 jours) ---
        $now = new DateTime();
        $finAbs = new DateTime($dateFin);

        $diff = $finAbs->diff($now)->days;
        $retard = false;
        if ($finAbs < $now && $diff > 2) {
            $retard = true;
            $motif = $motif . " (Effectué en retard)";
        }

        $sql = $pdo->prepare("SELECT idabs FROM absence WHERE datestart >= :dateDebut AND dateend <= :dateFin and idUser = :idUser");
        $sql->bindParam(":dateDebut", $dateDebut);
        $sql->bindParam(":dateFin", $dateFin);
        $sql->bindParam(":idUser", $idUser);
        $sql->execute();
        $nb = $sql->fetchAll();



        $dateReturn = calculerDateRetour($dateDebut, $dateFin);




        // --- Insertion dans Proof ---
        $req = $pdo->prepare('
            INSERT INTO Proof (idproof, datestart, dateend, motif, fileproof, comment, creationdate)
            VALUES (DEFAULT, :dateDebut, :dateFin, :motif, :justificatif, :comment, now())
            RETURNING idproof
        ');

        $req->bindParam(":dateDebut", $dateDebut);
        $req->bindParam(":dateFin", $dateFin);
        $req->bindParam(":motif", $motif);
        $req->bindParam(":justificatif", $justificatif);
        $req->bindParam(":comment", $description);

        $req->execute();
        $idProof = $req->fetchColumn();


        // --- Mise à jour des absences liées ---
        $req3 = $pdo->prepare('
            UPDATE absence
            SET idproof = :id, datereturn = :dateReturn
            WHERE datestart >= :dateDebut AND dateend <= :dateFin AND idproof IS NULL
        ');
        print_r($idProof); '\n';
        $req3->bindParam(":id", $idProof);
        print_r($dateDebut);
        $req3->bindParam(":dateDebut", $dateDebut);
        print_r($dateFin);
        $req3->bindParam(":dateFin", $dateFin);
        print_r($dateReturn);
        $req3->bindParam(":dateReturn", $dateReturn);
        $req3->execute();

        foreach ($nb as $value) {



            // --- Insertion dans ProofExamine ---
            $req2 = $pdo->prepare('
            INSERT INTO ProofExamine(idproofexamine, idproof, approved, blocked, date, comment, idabs)
            VALUES (DEFAULT, :idProof, false, false, null, null, :idAbs)
        ');
            $req2->bindParam(":idProof", $idProof);
            $req2->bindParam(":idAbs", $value['idabs']);
            $req2->execute();
        }




        header("location: ../../Accueil/controleur/Accueil.php");
        exit();

    }

} catch (Exception $e) {
    echo $e->getMessage();
}

require_once "../Vue/proofpage.php";
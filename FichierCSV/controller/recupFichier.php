<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

$pdoc = new InfosBDD();
$pdo = $pdoc->connexion();
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // pour voir les erreurs

if (isset($_POST["submition"])) {

    if (isset($_FILES["fichier"]) && $_FILES["fichier"]["error"] === UPLOAD_ERR_OK) {

        $handle = fopen($_FILES["fichier"]["tmp_name"], "r");

        $data = [];
        while (($row = fgetcsv($handle, 1000, ",")) !== false) {
            $data[] = $row;
        }
        fclose($handle);

    } else {
        echo "Erreur lors de l'upload du fichier.";
    }




    for ($i = 1; $i < count($data); $i++) {
        $ligne = $data[$i];

        $nom = trim($ligne[0]);
        $prenom = trim($ligne[1]);

        // Récupération ID utilisateur
        $recupIdUser = $pdo->prepare("SELECT iduser FROM account WHERE fname = :prenom AND lname = :nom");
        $recupIdUser->bindParam(":nom", $nom);
        $recupIdUser->bindParam(":prenom", $prenom);
        $recupIdUser->execute();
        $user = $recupIdUser->fetch(PDO::FETCH_ASSOC);
        $idUser = (int)$user['iduser'];

        if ($idUser == 0){
            continue;
        }

        if (trim($ligne[17]) === "Non justifié") {

            $sql = $pdo->prepare("
                SELECT COUNT(*) 
                FROM absence
                WHERE datestart = :dateS AND dateend = :dateE and iduser = :idUser
            ");

            $sql->bindParam(":dateS", $dateStartSQL);
            $sql->bindParam(":dateE", $dateEndSQL);
            $sql->bindParam(":idUser", $idUser);
            $sql->execute();
            $nb = $sql->fetchColumn();

            if ($nb != 0){
                continue;
            }

            // Extraction date, heure début et durée
            $dateStr = trim($ligne[8]);
            $heureDebut = substr(trim($ligne[9]), 0, strpos($ligne[9], 'H'));
            $minuteDebut = substr(trim($ligne[9]), strpos($ligne[9], 'H') + 1);
            $heureDuree = substr(trim($ligne[10]), 0, strpos($ligne[10], 'H'));
            $minuteDuree = substr(trim($ligne[10]), strpos($ligne[10], 'H') + 1);

            // Calcul date de fin
            $date = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut");
            if (!$date) {
                echo "Erreur de format date sur la ligne $i<br>";
                continue;
            }
            $date->modify("+{$heureDuree} hours");
            $date->modify("+{$minuteDuree} minutes");
            $dateFinAbsence = $date->format('d/m/Y H:i');


            // Insertion si pas de doublon
            $sql = $pdo->prepare("
            INSERT INTO absence(datestart, dateend, iduser, idproof, datereturn, class)  
            VALUES (:dateStart, :dateEnd, :idUser, null, null, null)
        ");
            $dateStartSQL = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut")->format('Y-m-d H:i:s');
            $dateEndSQL = DateTime::createFromFormat('d/m/Y H:i', $dateFinAbsence)->format('Y-m-d H:i:s');

            $sql->bindParam(":dateStart", $dateStartSQL);
            $sql->bindParam(":dateEnd", $dateEndSQL);
            $sql->bindParam(":idUser", $idUser, PDO::PARAM_INT);

            $sql->execute();
        } elseif (trim($ligne[17]) === "Absence justifiée") {
            $dateStr = trim($ligne[8]);
            $heureDebut = substr(trim($ligne[9]), 0, strpos($ligne[9], 'H'));
            $minuteDebut = substr(trim($ligne[9]), strpos($ligne[9], 'H') + 1);
            $heureDuree = substr(trim($ligne[10]), 0, strpos($ligne[10], 'H'));
            $minuteDuree = substr(trim($ligne[10]), strpos($ligne[10], 'H') + 1);

            $date = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut");
            $date->modify("+{$heureDuree} hours");
            $date->modify("+{$minuteDuree} minutes");
            $dateFinAbsence = $date->format('d/m/Y H:i');

            $dateStartSQL = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut")->format('Y-m-d H:i:s');
            $dateEndSQL = DateTime::createFromFormat('d/m/Y H:i', $dateFinAbsence)->format('Y-m-d H:i:s');

            $motif = trim($ligne[18]);
            $comment = trim($ligne[19]);

            $sql = $pdo->prepare("
                SELECT COUNT(*) 
                FROM absence join proof using(idproof) join proofexamine using(idproof)
                WHERE proof.datestart = :dateS 
                  AND proof.dateend = :dateE 
                  AND motif = :motif 
                  AND comment = :comment
                  AND iduser = :idUser
            ");

            $sql->bindParam(":dateS", $dateStartSQL);
            $sql->bindParam(":dateE", $dateEndSQL);
            $sql->bindParam(":motif", $motif);
            $sql->bindParam(":comment", $comment);
            $sql->bindParam(":idUser", $idUser);
            $sql->execute();
            $nb = $sql->fetchColumn();


            if ($nb == 0) {

                $sql2 = $pdo->prepare("INSERT into proof(idproof, datestart, dateend, motif, fileproof, comment, creationdate)
                                    values (DEFAULT, :dateS, :dateE, :motif, null, :comment, now())
                                    returning idproof");
                $sql2->bindParam(":dateS", $dateStartSQL);
                $sql2->bindParam(":dateE", $dateEndSQL);
                $sql2->bindParam(":motif", $motif);
                $sql2->bindParam(":comment", $comment);
                $sql2->execute();

                $idu = $sql2->fetchColumn();


                $sql3 = $pdo->prepare("INSERT INTO proofexamine(idproofexamine, idproof, approved, blocked, date)
                                        VALUES (DEFAULT, :idProof, true, true, now())");
                $sql3->bindParam(":idProof", $idu);
                $sql3->execute();

                $sql4 = $pdo->prepare("INSERT INTO absence(datestart, dateend,idabs, iduser, idproof, datereturn ,class)
                                             VALUES (:dateS, :dateE, DEFAULT, :idUser, :idProof, :dateE, null)");
                $sql4->bindParam(":dateS", $dateStartSQL);
                $sql4->bindParam(":dateE", $dateEndSQL);
                $sql4->bindParam(":idUser", $idUser, PDO::PARAM_INT);
                $sql4->bindParam(":idProof", $idu);
                $sql4->execute();

            }
        }
    }

}
require_once "../view/affichageFichier.php";

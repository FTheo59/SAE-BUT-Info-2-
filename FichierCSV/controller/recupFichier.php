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

        if (trim($ligne[17]) === "Non justifié") {

            $nom = trim($ligne[0]);
            $prenom = trim($ligne[1]);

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

            // Récupération ID utilisateur
            $recupIdUser = $pdo->prepare("SELECT iduser FROM account WHERE fname = :prenom AND lname = :nom");
            $recupIdUser->bindParam(":nom", $nom);
            $recupIdUser->bindParam(":prenom", $prenom);
            $recupIdUser->execute();
            $user = $recupIdUser->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                echo "Utilisateur $prenom $nom non trouvé<br>";
                continue;
            }

            $idUser = (int)$user['iduser'];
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
        }
        elseif (trim($ligne[17]) === "Absence justifiée"){
            $sql = $pdo->prepare('Insert into proof(datestart, dateend, motif, fileproof, comment)
                                         VALUES ()')
        }
    }
}
require "../view/affichageFichier.php";

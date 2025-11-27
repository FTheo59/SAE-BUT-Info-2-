<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";
include "../../modele/CalculDateRetour.php";


/*

Fonctionnalité Fichier csv

Cette fonctionnalité à pour objectif de récupérer des informations depuis un fichier csv
et de les insérer dans la base de donnée

*/

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}



$pdoc = new InfosBDD();
$pdo = $pdoc->connexion();
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // pour voir les erreurs

$erreur = false;

if (isset($_POST["submition"])) {

    if (isset($_FILES["fichier"]) && $_FILES["fichier"]["error"] === UPLOAD_ERR_OK) {

        $fileName = $_FILES["fichier"]["name"];
        $fileTmpPath = $_FILES["fichier"]["tmp_name"];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExtension !== "csv") {
            $erreur = true;
            $messageErreur = "Le fichier doit être au format CSV.";
        } else {

            $handle = fopen($fileTmpPath, "r");
            if ($handle === false) {
                $erreurFichier = "Erreur : impossible d'ouvrir le fichier.";
            } else {
                $data = [];
                while (($row = fgetcsv($handle, 1000, ",", '"', "\\")) !== false) {
                    $row = array_map('trim', $row);
                    $data[] = $row;
                }
                fclose($handle);
            }
        }

    } else {
        $erreur = true;
        $messageErreur = "Le fichier n'as pas pu s'ouvrir.";
    }



    if (!$erreur) {
        $insertHistorique = $pdo->prepare("INSERT INTO historiquefichier(nomfichier, iduser, dateImport) 
                                                 VALUES (:nomFichier, :idUser, now())");
        $insertHistorique->bindParam(":nomFichier", $fileName);
        $insertHistorique->bindParam("idUser", $_SESSION['idUser']);
        $insertHistorique->execute();


        // Pour toutes les lignes du fichier
        for ($i = 1; $i < count($data); $i++) {

            //Ligne regarder
            $ligne = $data[$i];

            //Récupération du nom est du prénom de l'utilisateur
            $nom = trim($ligne[0]);
            $prenom = trim($ligne[1]);

            //Récupération ID utilisateur
            $recupIdUser = $pdo->prepare("SELECT iduser FROM account WHERE Lower(fname) = Lower(:prenom) AND Lower(lname) = Lower(:nom)");
            $recupIdUser->bindParam(":nom", $nom);
            $recupIdUser->bindParam(":prenom", $prenom);
            $recupIdUser->execute();
            $user = $recupIdUser->fetch(PDO::FETCH_ASSOC);

            if ($user == null) {
                continue;
            }
            $idUser = $user["iduser"];

            //Si l'utilisateur n'esxiste pas aucune requête n'est pas éxecuter pour cette ligne
            if ($idUser == 0) {
                continue;
            }

            $recupIdMatiere = $pdo->prepare("SELECT count(*) as nb, idmatiere FROM matiere WHERE idmatiere = :idMatiere group by idmatiere");
            $recupIdMatiere->bindParam(":idMatiere", $ligne[13]);
            $recupIdMatiere->execute();
            $idMatiere = $recupIdMatiere->fetch(PDO::FETCH_ASSOC);

            if ($idMatiere["nb"] == 0) {
                $insertNewMatiere = $pdo->prepare("INSERT INTO matiere(idmatiere, nommatiere) VALUES (:idMatiere, :nommatiere) returning idmatiere");
                $insertNewMatiere->bindParam(":idMatiere", $ligne[13]);
                $insertNewMatiere->bindParam(":nommatiere", $ligne[12]);
                $insertNewMatiere->execute();
                $idMatiere = $pdo->lastInsertId();
            } else {
                $selectIdMatiere = $idMatiere["idmatiere"];
            }



            if ($ligne[23] == "Oui") {
                $controle = true;
            } else {
                $controle = false;
            }

            $typeCours = $ligne[11];


            //Cas ou l'absence n'est pas justifié le jour même
            if (trim($ligne[17]) === "Non justifié") {

                // Extraction date et heure
                $dateStr = trim($ligne[8]);
                $heureDebut = substr(trim($ligne[9]), 0, strpos($ligne[9], 'H'));
                $minuteDebut = substr(trim($ligne[9]), strpos($ligne[9], 'H') + 1);
                $heureDuree = substr(trim($ligne[10]), 0, strpos($ligne[10], 'H'));
                $minuteDuree = substr(trim($ligne[10]), strpos($ligne[10], 'H') + 1);

                // Création date de début
                $date = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut");
                if (!$date) {
                    echo "⚠️ Erreur date ligne $i : $dateStr $heureDebut:$minuteDebut<br>";
                    continue;
                }

                // Calcul date de fin
                $date->modify("+{$heureDuree} hours");
                $date->modify("+{$minuteDuree} minutes");
                $dateFinAbsence = $date->format('d/m/Y H:i');

                // Transformation en TIMESTAMP
                $dateStartSQL = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut")->format('Y-m-d H:i:s');
                $dateEndSQL = DateTime::createFromFormat('d/m/Y H:i', $dateFinAbsence)->format('Y-m-d H:i:s');


                //Permet de regarder si l'absence existe dèja
                $sql = $pdo->prepare("
                    SELECT COUNT(*) 
                    FROM absence
                    WHERE datestart = :dateS AND dateend = :dateE and iduser = :idUser and idproof is null
                ");
                $sql->bindParam(":dateS", $dateStartSQL);
                $sql->bindParam(":dateE", $dateEndSQL);
                $sql->bindParam(":idUser", $idUser);
                $sql->execute();
                $nb = $sql->fetchColumn();

                //Si elle n'existe pas le code si dessous s'éxecute
                if ($nb == 0) {


                    // Calcul date de fin
                    $date = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut");
                    if (!$date) {
                        echo "Erreur de format date sur la ligne $i<br>";
                        continue;
                    }
                    $date->modify("+{$heureDuree} hours");
                    $date->modify("+{$minuteDuree} minutes");
                    $dateFinAbsence = $date->format('d/m/Y H:i');


                    //Insertion de l'absence dans la base de donnée
                    $sql = $pdo->prepare("
                        INSERT INTO absence(datestart, dateend, iduser, idproof, datereturn, idmatiere, typecours, controle)  
                        VALUES (:dateStart, :dateEnd, :idUser, null, null, :idMatiere, :typecours, :controle)
                        RETURNING idabs
                    ");

                    $sql->bindParam(":dateStart", $dateStartSQL);
                    $sql->bindParam(":dateEnd", $dateEndSQL);
                    $sql->bindParam(":idUser", $idUser, PDO::PARAM_INT);
                    $sql->bindParam(":idMatiere", $selectIdMatiere, PDO::PARAM_INT);
                    $sql->bindParam("typecours", $typeCours);
                    $sql->bindParam(":controle", $controle, PDO::PARAM_BOOL);
                    $sql->execute();

                    $idAbs = $sql->fetchColumn();

                    $sql2 = $pdo->prepare("INSERT INTO proofexamine(idproofexamine, idproof, approved, blocked, date, idabs) 
                                                 VALUES (DEFAULT, null, false, false, now(), :idabs) ");
                    $sql2->bindParam(":idabs", $idAbs, PDO::PARAM_INT);
                    $sql2->execute();
                }

                //Cas ou l'absence est justifié le jour même
            } elseif (trim($ligne[17]) === "Absence justifiée") {

                // Extraction date, heure début et durée
                $dateStr = trim($ligne[8]);
                $heureDebut = substr(trim($ligne[9]), 0, strpos($ligne[9], 'H'));
                $minuteDebut = substr(trim($ligne[9]), strpos($ligne[9], 'H') + 1);
                $heureDuree = substr(trim($ligne[10]), 0, strpos($ligne[10], 'H'));
                $minuteDuree = substr(trim($ligne[10]), strpos($ligne[10], 'H') + 1);

                //Date en Timestamp
                $date = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut");
                $date->modify("+{$heureDuree} hours");
                $date->modify("+{$minuteDuree} minutes");
                $dateFinAbsence = $date->format('d/m/Y H:i');

                //Date en Timestamp
                $dateStartSQL = DateTime::createFromFormat('d/m/Y H:i', "$dateStr $heureDebut:$minuteDebut")->format('Y-m-d H:i:s');
                $dateEndSQL = DateTime::createFromFormat('d/m/Y H:i', $dateFinAbsence)->format('Y-m-d H:i:s');

                //Récupération du motif et du commentaire
                $motif = trim($ligne[18]);
                $comment = trim($ligne[19]);


                //Regarde si le justificatif existe dèja
                $sql = $pdo->prepare("
                    SELECT COUNT(*) 
                    FROM absence join proof using(idproof) join proofexamine using(idproof)
                    WHERE proof.datestart = :dateS 
                      AND proof.dateend = :dateE 
                      AND motif = :motif 
                      AND iduser = :idUser
                ");
                $sql->bindParam(":dateS", $dateStartSQL);
                $sql->bindParam(":dateE", $dateEndSQL);
                $sql->bindParam(":motif", $motif);
                $sql->bindParam(":idUser", $idUser);
                $sql->execute();
                $nb = $sql->fetchColumn();

                //Si le justificatif n'existe pas
                if ($nb == 0) {

                    //Insertion du justificatif
                    $sql2 = $pdo->prepare("INSERT into proof(idproof, datestart, dateend, motif, fileproof, comment, creationdate)
                                        values (DEFAULT, :dateS, :dateE, :motif, null, :comment, now())
                                        returning idproof");
                    $sql2->bindParam(":dateS", $dateStartSQL);
                    $sql2->bindParam(":dateE", $dateEndSQL);
                    $sql2->bindParam(":motif", $motif);
                    $sql2->bindParam(":comment", $comment);
                    $sql2->execute();

                    //Recupération de l'idProof
                    $idu = $sql2->fetchColumn();



                    //Insertion de l'absence avec le justificatif
                    $sql4 = $pdo->prepare("INSERT INTO absence(datestart, dateend, idabs, iduser, idproof, datereturn, idmatiere, typecours, controle)
                                                 VALUES (:dateS, :dateE, DEFAULT, :idUser, :idProof, :dateReturn, :idMatiere, :typecours, :controle)
                                                 RETURNING idabs");

                    $fr = new CalculDateRetour();

                    $dateReturn = $fr->calculerDateRetour($dateStartSQL, $dateEndSQL);

                    $sql4->bindParam(":dateReturn",$dateReturn);
                    $sql4->bindParam(":dateS", $dateStartSQL);
                    $sql4->bindParam(":dateE", $dateEndSQL);
                    $sql4->bindParam(":idUser", $idUser, PDO::PARAM_INT);
                    $sql4->bindParam(":idProof", $idu);
                    $sql4->bindParam(":idMatiere", $selectIdMatiere, PDO::PARAM_INT);
                    $sql4->bindParam(":typecours", $typeCours, PDO::PARAM_STR);
                    $sql4->bindParam(":controle", $controle, PDO::PARAM_BOOL);
                    $sql4->execute();
                    $idAbs = $sql4->fetchColumn();


                    //Insertion de ProofExamine
                    $sql3 = $pdo->prepare("INSERT INTO proofexamine(idproofexamine, idproof, approved, blocked, date, idabs)
                                            VALUES (DEFAULT, :idProof, true, true, now(), :idabs)");
                    $sql3->bindParam(":idProof", $idu);
                    $sql3->bindParam(":idabs", $idAbs, PDO::PARAM_INT);
                    $sql3->execute();



                }
            }
        }
    }

}

if ($erreur): ?>
    <div class="error-message">
        <?= isset($messageErreur) ? $messageErreur : "Erreur inconnue." ?>
    </div>
<?php endif; ?>
<?php
require_once "../controller/HistoriqueFichier.php";
?>






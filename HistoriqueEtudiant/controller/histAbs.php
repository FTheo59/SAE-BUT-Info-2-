<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


try {

    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $nom = $_SESSION["lname"];
    $prenom = $_SESSION["fname"];

    // Si aucun nom ni prénom n’est saisi, on récupère toutes les absences

    // Préparation d’une requête SQL filtrée selon le nom et le prénom
    $stmt = $pdo->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof, matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                                            FROM matiere join absence using (idMatiere) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                                            WHERE LOWER(fname) = LOWER(:prenom) and LOWER(lname) = LOWER(:nom) AND blocked != FALSE");
    $stmt->bindParam(":nom", $_SESSION["lname"]);
    $stmt->bindParam(":prenom", $_SESSION["fname"]);
    $stmt->execute();
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $absences = [];
    // Création d’un tableau d’objets Absence à partir des résultats de la requête
    foreach ($abss as $row) {

        if ($row['idproof'] != null) {
            // Instanciation d’un objet Absence avec les données de la BDD
            $absenceA = new Absence(
                $row['lname'],
                $row['fname'],
                $row['datestart'],
                $row['dateend'],
                $row['datereturn'],
                $row['idproof'],
                $row['nommatiere'],
                $row['typecours'],
                $row['controle']
            );
            $absences[] = $absenceA;
            $absenceA->setApproved($row['approved']);
            $absenceA->setBlocked($row['blocked']);
        }
    }
    // Compte le nombre d’absences trouvées (non utilisé ici, mais potentiellement utile)
    $noffers = count($absences);

    $conn = null;
    $stmt = null;
    $abss = null;

} catch (PDOException $e) {
    echo $e->getMessage();

}

require_once "../View/tableauAbs.php";
?>





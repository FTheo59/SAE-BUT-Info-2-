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

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];

    // Si aucun nom ni prénom n’est saisi, on récupère toutes les absences
    if ($nom == '' and $prenom == '') {
        echo "Recherche : +";
        // Requête SQL : récupère toutes les absences avec jointures sur les tables account et proofexamine
        $stmt = $conn->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof
                                  FROM absence LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)");
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {

        // Si des valeurs ont été saisies dans le formulaire
        if (isset($_POST["recherche"])) {

            // Préparation d’une requête SQL filtrée selon le nom et le prénom
            $stmt = $conn->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.blocked, proofexamine.idproof
                                            FROM absence LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                                            WHERE LOWER(fname) = LOWER(:prenom) and LOWER(lname) = LOWER(:nom)");
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
    }
    $absences = [];
    // Création d’un tableau d’objets Absence à partir des résultats de la requête
    foreach ($abss as $row) {

        // Instanciation d’un objet Absence avec les données de la BDD
        $absenceA = new Absence(
            $row['lname'],
            $row['fname'],
            $row['datestart'],
            $row['dateend'],
            $row['datereturn'],
            $row['idproof']
        );
        // Définition des états d’approbation et de blocage
        $absenceA->setIdProof($row['idproof']);
        if ($absenceA->getIdProof() != null) {
        $absenceA->setApproved($row['approved']);
        $absenceA->setBlocked($row['blocked']);
        }else{
        }
        $absences[] = $absenceA;
    }
    // Compte le nombre d’absences trouvées (non utilisé ici, mais potentiellement utile)
    $noffers = count($absences);

    $conn=null;
    $stmt=null;
    $abss=null;

} catch (PDOException $e) {
    echo $e->getMessage();

}

require_once "../View/tableauAbs.php";
?>





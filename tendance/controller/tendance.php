<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Matiere.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve form input values (if provided) for first and last name
    $nom = $_SESSION["lname"] ?? '';
    $prenom = $_SESSION["fname"] ?? '';
    $matiereChoisie = $_POST["matieres"] ?? '';

    // Charger matières
    $stmt = $conn->prepare("select matiere.nommatiere from matiere");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $matieres = [];
    foreach ($rows as $row) {
        $matieres[] = new Matiere($row['nommatiere']);
    }

    if ($_SESSION['role'] == 3) {
        if ($_POST["matieres"] != 'nothing') {

            $stmt = $conn->prepare("
            select datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
            where similarity(lname, :nom)>0.3
              and similarity(fname, :prenom)>0.3
              and nomMatiere ilike :matiere;
        ");

            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':matiere', $matiereChoisie);

            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $abss = $abss ?? [];

            // Initialize an array to store Absence objects
            $absencesM = [];
            // Convert each database row into an Absence object
            foreach ($abss as $row) {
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

                $absencesM[] = $absenceA;
            }
        } else {
            $stmt = $conn->prepare("
            select datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
            where lname ilike :nom
              and fname ilike :prenom
        ");

            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->execute();
            $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $abss = $abss ?? [];

            // Initialize an array to store Absence objects
            $absencesM = [];
            // Convert each database row into an Absence object
            foreach ($abss as $row) {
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

                $absencesM[] = $absenceA;
            }
        }
    }
} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/tendance.php";
?>
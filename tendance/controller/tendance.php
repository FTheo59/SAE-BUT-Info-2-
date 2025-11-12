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
    $matiereChoisie = $_POST["matieres"] ?? '';
    // Charger matières
    $stmt = $conn->prepare("select matiere.nommatiere from matiere");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $matieres = [];
    foreach ($rows as $row) {
        $matieres[] = new Matiere($row['nommatiere']);
    }
    if (isset($_POST['recherche'])) {
        if ($_SESSION['role'] == 3) {
            $id = $_SESSION["idUser"];
            if ($_POST["matieres"] != 'nothing') {
                if ($_POST["semestres"] == 'semestre1') {
                    $stmt = $conn->prepare("
                select a.lname, a.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
                from Absence
                join Matiere using(idMatiere)
                join Account a using(idUser) 
                  where nomMatiere ilike :matiere
                and a.iduser = :idUser
                and EXTRACT(MONTH FROM datestart) >= 9 AND EXTRACT(MONTH FROM dateend) <= 1;
                ");
                    $stmt->bindParam(':matiere', $matiereChoisie);
                    $stmt->bindParam(":idUser", $id);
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
                } else if ($_POST["semestres"] == 'semestre2') {
                    $stmt = $conn->prepare("
                select a.lname, a.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
                from Absence
                join Matiere using(idMatiere)
                join Account a using(idUser)
                  where nomMatiere ilike :matiere
                and a.iduser = :idUser
                and EXTRACT(MONTH FROM datestart) >= 2 AND EXTRACT(MONTH FROM dateend) <= 7;
                ");
                    $stmt->bindParam(':matiere', $matiereChoisie);
                    $stmt->bindParam(":idUser", $id);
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
            } else {
                if ($_POST["semestres"] == 'semestre1') {
                    $stmt = $conn->prepare("
            select a.lname, a.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account a using(idUser)
                where a.iduser = :idUser
                and EXTRACT(MONTH FROM datestart) >= 9 AND EXTRACT(MONTH FROM dateend) <= 1;
        ");
                    $stmt->bindParam(":idUser", $id);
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
                } else if ($_POST["semestres"] == 'semestre2') {
                    $stmt = $conn->prepare("
            select a.lname, a.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence 
            join Matiere using(idMatiere)
            join Account a using(idUser)
                where a.iduser = :idUser
                and EXTRACT(MONTH FROM datestart) >= 2 AND EXTRACT(MONTH FROM dateend) <= 7;
        ");
                    $stmt->bindParam(":idUser", $id);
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
        }
        else if ($_SESSION['role'] == 1) {
            if ($_POST["matieres"] != 'nothing') {
                if ($_POST["semestres"] == 'semestre1') {
                    $stmt = $conn->prepare("
            select account.lname, account.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
              where nomMatiere ilike :matiere
                and EXTRACT(MONTH FROM datestart) >= 9 AND EXTRACT(MONTH FROM dateend) <= 1;
        ");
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
                } else if ($_POST["semestres"] == 'semestre2') {
                    $stmt = $conn->prepare("
            select account.lname, account.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
              where nomMatiere ilike :matiere
                and EXTRACT(MONTH FROM datestart) >= 2 AND EXTRACT(MONTH FROM dateend) <= 7;
        ");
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
                }
            } else {
                if ($_POST["semestres"] == 'semestre1') {
                    $stmt = $conn->prepare("
            select account.lname, account.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
                where EXTRACT(MONTH FROM datestart) >= 9 AND EXTRACT(MONTH FROM dateend) <= 1;
        ");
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
                } else if ($_POST["semestres"] == 'semestre2') {
                    $stmt = $conn->prepare("
            select account.lname, account.fname, datestart, dateend, datereturn, nomMatiere, typecours, controle
            from Absence
            join Matiere using(idMatiere)
            join Account using(idUser)
                where EXTRACT(MONTH FROM datestart) >= 2 AND EXTRACT(MONTH FROM dateend) <= 7;
        ");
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
        }
    }
} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/tendance.php";
?>
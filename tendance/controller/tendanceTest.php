<?php
// Activation du débogage pour voir l'erreur réelle au lieu de la page 500
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Matiere.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {
    $infos = new InfosBDD();
    $conn = $infos->connexion();

    $stmt_mat = $conn->query("SELECT nommatiere FROM matiere");
    $matieres = [];
    while ($row = $stmt_mat->fetch(PDO::FETCH_ASSOC)) {
        $matieres[] = new Matiere($row['nommatiere']);
    }

    $absencesM = [];
    $dataPoints = [];

    // Utilisation de $_REQUEST pour capter POST et AJAX
    if (isset($_REQUEST['recherche']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
        $role = $_SESSION['role'];
        $idUser = $_SESSION['idUser'] ?? null;

        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $matiere = $_POST['matieres'] ?? 'no_mat';
        $filterType = $_POST['filter_type'] ?? 'semestre';
        $semestre = $_POST['semestres'] ?? 'no_sem';
        $annee = $_POST['annee'] ?? '';
        $moisInput = $_POST['mois'] ?? 'nomonth';

        $bind_params = [];
        // Correction : S'assurer que les noms de colonnes correspondent à votre base (ex: datestart ou dateStart)
        $sql = "SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof 
                FROM Absence 
                JOIN Matiere USING(idMatiere) 
                JOIN Account a USING(idUser) 
                WHERE 1=1";

        if ($role != 3) {
            if (!empty($nom)) {
                $sql .= " AND a.lname ILIKE :nom";
                $bind_params[':nom'] = '%' . $nom . '%';
            }
            if (!empty($prenom)) {
                $sql .= " AND a.fname ILIKE :prenom";
                $bind_params[':prenom'] = '%' . $prenom . '%';
            }
        } else {
            $sql .= " AND a.idUser = :idUser";
            $bind_params[':idUser'] = $idUser;
        }

        if ($matiere && $matiere != 'no_mat') {
            $sql .= " AND nomMatiere ILIKE :matiere";
            $bind_params[':matiere'] = $matiere;
        }

        if (!empty($annee)) {
            $sql .= " AND EXTRACT(YEAR FROM datestart) = :annee";
            $bind_params[':annee'] = $annee;
        }

        if ($filterType === 'semestre' && $semestre !== 'no_sem') {
            if ($semestre === 'semestre1') {
                $sql .= " AND (EXTRACT(MONTH FROM datestart) IN (9,10,11,12,1))";
            } else if ($semestre === 'semestre2') {
                $sql .= " AND (EXTRACT(MONTH FROM datestart) IN (2,3,4,5,6))";
            }
        } elseif ($filterType === 'mois' && $moisInput !== 'nomonth') {
            $moisMap = ['jan'=>1,'fev'=>2,'mar'=>3,'avr'=>4,'mai'=>5,'juin'=>6,'juil'=>7,'sep'=>9,'oct'=>10,'nov'=>11,'dec'=>12];
            if (isset($moisMap[$moisInput])) {
                $sql .= " AND EXTRACT(MONTH FROM datestart) = :mois";
                $bind_params[':mois'] = $moisMap[$moisInput];
            }
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($bind_params);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Sécurité : On vérifie l'existence des clés avant de créer l'objet Absence
            $absencesM[] = new Absence(
                $row['lname'] ?? '',
                $row['fname'] ?? '',
                $row['datestart'] ?? '',
                $row['dateend'] ?? '',
                $row['datereturn'] ?? '',
                $row['idproof'] ?? null,
                $row['nommatiere'] ?? '',
                $row['typecours'] ?? '',
                isset($row['controle']) ? (bool)$row['controle'] : false
            );
        }

        $stats = [];
        foreach ($absencesM as $abs) {
            $m = $abs->getMatiere();
            $stats[$m] = ($stats[$m] ?? 0) + 1;
        }
        foreach ($stats as $label => $y) {
            $dataPoints[] = array("label" => $label, "y" => $y);
        }

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            $jsonTable = [];
            foreach ($absencesM as $abs) {
                $jsonTable[] = [
                    'lname' => $abs->getLname(),
                    'fname' => $abs->getFname(),
                    'dateStart' => $abs->getDatestart(),
                    'matiere' => $abs->getMatiere(),
                    'cours' => $abs->getCours(),
                    'controle' => $abs->getControle() ? 'Oui' : 'Non'
                ];
            }
            echo json_encode(['absences' => $jsonTable, 'dataPoints' => $dataPoints]);
            exit;
        }
    }
} catch (Exception $e) {
    // Log de l'erreur pour éviter la page blanche
    error_log("Erreur TendanceTest: " . $e->getMessage());
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}

require_once "../view/tendanceTest.php";
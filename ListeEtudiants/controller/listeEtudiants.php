<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Account.php";
include "../../InfosBDD.php";

$infos = new InfosBDD();
$students = [];
$selectedStudent = null;
$absenceStats = [];

// Filter parameters
$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$rangeFilter = $_POST['range_filter'] ?? 'all_time';
$minAbsences = isset($_POST['min_absences']) && $_POST['min_absences'] !== '' ? (int)$_POST['min_absences'] : 0;

try {
    $conn = new PDO("pgsql:host={$infos->getHost()};dbname={$infos->getDBname()}", $infos->getUser(), $infos->getPassword());
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Calcule les dates pour le filtering
    $intervalMap = [
        '7_days' => '7 DAY',
        '14_days' => '14 DAY',
        '30_days' => '30 DAY',
        '1_year' => '1 YEAR',
        'all_time' => '100 YEAR'
    ];
    $interval = $intervalMap[$rangeFilter] ?? '100 YEAR';

    // Construit la requète pour fetch les étudiants avec filtres
    // On utilise une sous-requête ou un LEFT JOIN pour compter les absences dans la marge
    $sqlStudents = "SELECT a.*, COUNT(ab.idAbs) as abs_count 
                    FROM Account a 
                    LEFT JOIN Absence ab ON a.idUser = ab.idUser 
                        AND ab.datestart >= NOW() - INTERVAL '$interval'
                    WHERE a.role = 3 ";

    $params = [];

    if ($nom) {
        $sqlStudents .= " AND a.lname ILIKE :nom";
        $params[':nom'] = "%$nom%";
    }
    if ($prenom) {
        $sqlStudents .= " AND a.fname ILIKE :prenom";
        $params[':prenom'] = "%$prenom%";
    }

    $sqlStudents .= " GROUP BY a.idUser ";

    if ($minAbsences > 0) {
        $sqlStudents .= " HAVING COUNT(ab.idAbs) >= :minAbsences";
        $params[':minAbsences'] = $minAbsences;
    }

    $sqlStudents .= " ORDER BY a.lname, a.fname";

    $stmtStudents = $conn->prepare($sqlStudents);
    $stmtStudents->execute($params);

    while ($row = $stmtStudents->fetch(PDO::FETCH_ASSOC)) {
        $students[] = new Account($row);
    }

    // Si un étudiant est séléctioné, fetch ses stats d'absences
    if (isset($_GET['idStudent'])) {
        $idStudent = $_GET['idStudent'];

        // Avoir les détails des étudiants
        $stmtStudent = $conn->prepare("SELECT * FROM Account WHERE iduser = :id");
        $stmtStudent->execute([':id' => $idStudent]);
        $studentData = $stmtStudent->fetch(PDO::FETCH_ASSOC);
        if ($studentData) {
            $selectedStudent = new Account($studentData);

            // Calcule les absences pour différentes marges de temps
            $ranges = [
                '7_days' => '7 DAY',
                '14_days' => '14 DAY',
                '30_days' => '30 DAY',
                '1_year' => '1 YEAR',
                'all_time' => '100 YEAR'
            ];

            foreach ($ranges as $key => $int) {
                $sqlCount = "SELECT COUNT(*) FROM Absence 
                             WHERE idUser = :idUser 
                             AND datestart >= NOW() - INTERVAL '$int'";
                $stmtCount = $conn->prepare($sqlCount);
                $stmtCount->execute([':idUser' => $idStudent]);
                $count = $stmtCount->fetchColumn();

                $absenceStats[$key] = $count;
            }
        }
    }

} catch (PDOException $e) {
    echo "Erreur : " . htmlspecialchars($e->getMessage());
}

require_once "../view/listeEtudiants.php";

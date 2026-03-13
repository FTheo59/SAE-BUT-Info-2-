<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Account.php";
include "../../InfosBDD.php";

header('Content-Type: application/json');

$infos = new InfosBDD();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

$nom         = $_POST['nom']          ?? '';
$prenom      = $_POST['prenom']       ?? '';
$rangeFilter = $_POST['range_filter'] ?? 'all_time';
$minAbsences = isset($_POST['min_absences']) && $_POST['min_absences'] !== ''
    ? (int)$_POST['min_absences'] : 0;

$intervalMap = [
    '7_days'   => '7 DAY',
    '14_days'  => '14 DAY',
    '30_days'  => '30 DAY',
    '1_year'   => '1 YEAR',
    'all_time' => '100 YEAR',
];

try {
    $conn = new PDO(
        "pgsql:host={$infos->getHost()};dbname={$infos->getDBname()}",
        $infos->getUser(),
        $infos->getPassword()
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /* ------------------------------------------------------------------ */
    /*  ACTION : get_students                                               */
    /* ------------------------------------------------------------------ */
    if ($action === 'get_students') {

        $interval = $intervalMap[$rangeFilter] ?? '100 YEAR';

        $sql = "SELECT a.*, COUNT(ab.idAbs) AS abs_count
                FROM Account a
                LEFT JOIN Absence ab
                       ON a.idUser = ab.idUser
                      AND ab.datestart >= NOW() - INTERVAL '$interval'
                WHERE a.role = 3 ";

        $params = [];

        if ($nom) {
            $sql .= " AND a.lname ILIKE :nom";
            $params[':nom'] = "%$nom%";
        }
        if ($prenom) {
            $sql .= " AND a.fname ILIKE :prenom";
            $params[':prenom'] = "%$prenom%";
        }

        $sql .= " GROUP BY a.idUser ";

        if ($minAbsences > 0) {
            $sql .= " HAVING COUNT(ab.idAbs) >= :minAbsences";
            $params[':minAbsences'] = $minAbsences;
        }

        $sql .= " ORDER BY a.lname, a.fname";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = [
                'id'    => $row['iduser'],
                'lname' => $row['lname'],
                'fname' => $row['fname'],
            ];
        }

        echo json_encode(['success' => true, 'students' => $students]);
        exit;
    }

    /* ------------------------------------------------------------------ */
    /*  ACTION : get_student_stats                                          */
    /* ------------------------------------------------------------------ */
    if ($action === 'get_student_stats') {

        $idStudent = isset($_GET['idStudent']) ? (int)$_GET['idStudent'] : 0;

        if (!$idStudent) {
            echo json_encode(['success' => false, 'error' => 'ID étudiant manquant.']);
            exit;
        }

        // Fetch student info
        $stmtS = $conn->prepare("SELECT * FROM Account WHERE iduser = :id");
        $stmtS->execute([':id' => $idStudent]);
        $studentData = $stmtS->fetch(PDO::FETCH_ASSOC);

        if (!$studentData) {
            echo json_encode(['success' => false, 'error' => 'Étudiant introuvable.']);
            exit;
        }

        // Count absences for every period
        $stats = [];
        foreach ($intervalMap as $key => $int) {
            $sqlCount = "SELECT COUNT(*) FROM Absence
                         WHERE idUser = :idUser
                           AND datestart >= NOW() - INTERVAL '$int'";
            $stmtC = $conn->prepare($sqlCount);
            $stmtC->execute([':idUser' => $idStudent]);
            $stats[$key] = (int)$stmtC->fetchColumn();
        }

        echo json_encode([
            'success' => true,
            'student' => [
                'id'    => $studentData['iduser'],
                'lname' => $studentData['lname'],
                'fname' => $studentData['fname'],
            ],
            'stats'   => $stats,
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Action inconnue.']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => htmlspecialchars($e->getMessage())]);
}

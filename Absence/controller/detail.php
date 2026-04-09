<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

// Vérification des droits d'accès
if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

$absence = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['dateStart'], $_GET['fname'], $_GET['lname'])) {
    $dateStart = $_GET['dateStart'];
    $fname     = $_GET['fname'];
    $lname     = $_GET['lname'];

    // Convertir "31 janvier 2024 08h00" → "2024-01-31 08:00:00"
    $mois = [
        'janvier'=>'01','février'=>'02','mars'=>'03','avril'=>'04',
        'mai'=>'05','juin'=>'06','juillet'=>'07','août'=>'08',
        'septembre'=>'09','octobre'=>'10','novembre'=>'11','décembre'=>'12'
    ];

    if (preg_match('/(\d{1,2})\s+(\w+)\s+(\d{4})\s+(\d{2})h(\d{2})/', $dateStart, $m)) {
        $dateStart = $m[3] . '-' . ($mois[$m[2]] ?? '01') . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT) . ' ' . $m[4] . ':' . $m[5] . ':00';
    }

    try {
        $infos = new InfosBDD();
        $conn  = $infos->connexion();

        $role   = $_SESSION['role'];
        $idUser = $_SESSION['idUser'];

        if ($role == 3) {
            $sql = "SELECT ac.lname, ac.fname, a.datestart, a.dateend, a.datereturn,
                           m.nommatiere, a.typecours, a.controle
                    FROM Absence a
                    JOIN Matiere m USING (idmatiere)
                    JOIN Account ac USING (iduser)
                    WHERE ac.iduser = :idUser
                      AND a.datestart = :dateStart
                      AND a.idproof is null";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idUser',    $idUser);
            $stmt->bindParam(':dateStart', $dateStart);

        } else {
            $sql = "SELECT ac.lname, ac.fname, a.datestart, a.dateend, a.datereturn,
                           m.nommatiere, a.typecours, a.controle, a.idproof
                    FROM Absence a
                    JOIN Matiere m USING (idmatiere)
                    JOIN Account ac USING (iduser)
                    WHERE a.datestart = :dateStart
                      AND ac.fname = :fname
                      AND ac.lname = :lname
                      AND a.idproof is null";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':dateStart', $dateStart);
            $stmt->bindParam(':fname',     $fname);
            $stmt->bindParam(':lname',     $lname);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $absence = new Absence(
                $row['lname'],
                $row['fname'],
                $row['datestart'],
                $row['dateend'],
                $row['datereturn'],
                $row['idproof'] ?? null,
                $row['nommatiere'],
                $row['typecours'],
                $row['controle']
            );
            $absence->setApproved($row['approved'] ?? false);
            $absence->setBlocked($row['blocked']   ?? false);
            $absence->setCommentaire($row['comment'] ?? '');
        }

    } catch (PDOException $e) {
        echo "Erreur : " . htmlspecialchars($e->getMessage());
        exit;
    }
}

require_once "../View/detail.php";
?>
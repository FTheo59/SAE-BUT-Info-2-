<?php
require_once "../../init.php";
include_once "../../modele/ProofAValide.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";

    // Requête de base
    $sql = "SELECT Account.fname, Account.lname, proof.dateStart as dates, Proof.dateEnd as datee, datereturn, motif, Proof.idProof as id
            FROM Proof
            JOIN ProofExamine USING (idProof)
            JOIN Absence USING (idProof)
            JOIN Account USING (idUser)
            WHERE ProofExamine.blocked is false";

    $params = [];

    if ($nom != '') {
        $sql .= " AND similarity(lname, :nom) > 0.3";
        $params[':nom'] = $nom;
    }
    if ($prenom != '') {
        $sql .= " AND similarity(fname, :prenom) > 0.3";
        $params[':prenom'] = $prenom;
    }

    $sql .= " GROUP BY Proof.idProof, Account.fname, Account.lname, datereturn, proof.dateStart, Proof.dateEnd, motif";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $absences = [];
    foreach ($abss as $row) {
        $absences[] = new ProofAValide(
            $row['lname'], $row['fname'], $row['dates'],
            $row['datee'], $row['datereturn'], $row['motif'], $row['id']
        );
    }

} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

require_once "../view/proofexamine.php"
?>
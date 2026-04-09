<?php
require_once "../../init.php";
include_once "../../modele/ProofAValide.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";

    if (isset($_POST["recherche"])) {
        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
            FROM proof 
            JOIN absence USING(idproof) 
            LEFT JOIN account USING (idUser) 
            LEFT JOIN proofexamine USING (idProof) 
            WHERE proofexamine.blocked IS TRUE";

        $params = [];

        // On ajoute le filtre Nom SEULEMENT s'il fait 4 caractères ou plus
        if (!empty($nom) && strlen($nom) >= 4) {
            $sql .= " AND similarity(lname, :nom) > 0.3";
            $params[':nom'] = $nom;
        }

        // On ajoute le filtre Prénom SEULEMENT s'il fait 4 caractères ou plus
        if (!empty($prenom) && strlen($prenom) >= 4) {
            $sql .= " AND similarity(fname, :prenom) > 0.3";
            $params[':prenom'] = $prenom;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->prepare("SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
                               FROM  proof join absence using(idproof) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                               where proofexamine.blocked is true");
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $absences = [];
    if (!empty($abss)) {
        foreach ($abss as $row) {
            $absences[] = new ProofAValide(
                $row['lname'], $row['fname'], $row['datestart'],
                $row['dateend'], $row['datereturn'], $row['motif'], $row['idproof']
            );
        }
    }

} catch (PDOException $e) {
    echo $e->getMessage();
}

require_once "../View/tableauAbs.php";
?>
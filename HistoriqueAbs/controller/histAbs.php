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
        if ($nom == '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
                    FROM  proof join absence using(idproof) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof) 
                    where proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
        } elseif ($nom == '' && $prenom != '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
                    FROM  proof join absence using(idproof) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":prenom", $prenom);
        } elseif ($nom != '' && $prenom == '') {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
                    FROM  proof join absence using(idproof) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(lname, :nom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
        } else {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proof.motif, absence.idproof
                    FROM  proof join absence using(idproof) LEFT JOIN account USING (idUser) LEFT JOIN proofexamine USING (idProof)
                    WHERE similarity(fname, :prenom) > 0.3 and similarity(lname, :nom) > 0.3 and proofexamine.blocked is true";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":nom", $nom);
            $stmt->bindParam(":prenom", $prenom);
        }
        $stmt->execute();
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
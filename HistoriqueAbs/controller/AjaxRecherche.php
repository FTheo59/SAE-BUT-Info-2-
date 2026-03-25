<?php
require_once "../../init.php";
include "../../InfosBDD.php";

try {
    $pdo = (new InfosBDD())->connexion();

    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';

    $sql = "SELECT account.lname, account.fname,
                   proof.dateStart as dateS,
                   proof.dateEnd as dateE,
                   datereturn,
                   proof.motif,
                   Proof.idProof as id
            FROM Proof
            JOIN ProofExamine USING (idProof)
            JOIN Absence USING (idProof)
            JOIN Account USING (idUser)
            where ProofExamine.blocked is true";

    // filtres dynamiques
    if ($nom !== '') {
        $sql .= " AND similarity(lname, :nom) > 0.3";
    }
    if ($prenom !== '') {
        $sql .= " AND similarity(fname, :prenom) > 0.3";
    }

    $stmt = $pdo->prepare($sql);

    if ($nom !== '') {
        $stmt->bindParam(":nom", $nom);
    }
    if ($prenom !== '') {
        $stmt->bindParam(":prenom", $prenom);
    }

    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // génération du tableau
    if (count($results) === 0) {
        echo "<tr><td colspan='7'>Aucun résultat</td></tr>";
    } else {
        foreach ($results as $row) {
            echo "<tr>
                <td>{$row['lname']}</td>
                <td>{$row['fname']}</td>
                <td>{$row['dates']}</td>
                <td>{$row['datee']}</td>
                <td>{$row['datereturn']}</td>
                <td>{$row['motif']}</td>
                <td>
                    <form method='post' action='../controller/detailsAbsences.php'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <input type='hidden' name='lname' value='{$row['lname']}'>
                        <input type='hidden' name='fname' value='{$row['fname']}'>
                        <button type='submit'>Details</button>
                    </form>
                </td>
            </tr>";
            exit;
        }
    }

} catch (PDOException $e) {
    echo "<tr><td colspan='7'>Erreur</td></tr>";
}
<?php
require_once "../../init.php";
include "../../InfosBDD.php";

try {
    $pdo = (new InfosBDD())->connexion();

    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';

    $sql = "SELECT Account.fname, Account.lname,
                   proof.dateStart as dateS,
                   proof.dateEnd as dateE,
                   datereturn,
                   Proof.idProof as id
            FROM Proof
            JOIN ProofExamine USING (idProof)
            JOIN Absence USING (idProof)
            JOIN Account USING (idUser)
            WHERE ProofExamine.blocked = false";

    // Ajout dynamique des filtres
    if ($nom != '') {
        $sql .= " AND similarity(lname, :nom) > 0.3";
    }
    if ($prenom != '') {
        $sql .= " AND similarity(fname, :prenom) > 0.3";
    }

    $stmt = $pdo->prepare($sql);

    if ($nom != '') {
        $stmt->bindParam(":nom", $nom);
    }
    if ($prenom != '') {
        $stmt->bindParam(":prenom", $prenom);
    }

    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['lname']}</td>
                <td>{$row['fname']}</td>
                <td>{$row['dates']}</td>
                <td>{$row['datee']}</td>
                <td>{$row['datereturn']}</td>
                <td>
                    <form method='post' action='../controller/affichageProof.php'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit'>Examiner</button>
                    </form>
                </td>
              </tr>";
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
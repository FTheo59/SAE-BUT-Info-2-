<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}



try {
    $hostDBB = new InfosBDD();
    $conn = $hostDBB->connexion();

    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';
    $isAjax = isset($_POST['ajax']); // On détecte si c'est de l'AJAX

    if ($_SESSION['role'] == 3) {
        // Logique Étudiant (inchangée)
        $nom = $_SESSION["lname"];
        $prenom = $_SESSION["fname"];
        $stmt = $conn->prepare("
            SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, absence.idproof, nommatiere, absence.typecours, absence.controle
            FROM proofexamine join absence using (idabs) join matiere using(idmatiere) join account using (iduser)
            WHERE fname = :prenom AND lname = :nom and absence.idproof is null
            ORDER BY datestart, dateend desc;
        ");
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Logique Admin/Responsable avec filtres similarity
        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn, proofexamine.approved, proofexamine.idproof, nommatiere, absence.typecours, absence.controle
                FROM proofexamine join absence using (idabs) join matiere using(idmatiere) join account using (iduser)
                WHERE datereturn is not null";

        if ($nom != '') $sql .= " AND similarity(lname, :nom) > 0.3";
        if ($prenom != '') $sql .= " AND similarity(fname, :prenom) > 0.3";

        $sql .= " ORDER BY lname, fname, datestart";

        $stmt = $conn->prepare($sql);
        if ($nom != '') $stmt->bindParam(":nom", $nom);
        if ($prenom != '') $stmt->bindParam(":prenom", $prenom);

        $stmt->execute();
        $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $absences = [];
    foreach ($abss as $row) {
        $absences[] = new Absence($row['lname'], $row['fname'], $row['datestart'], $row['dateend'], $row['datereturn'], $row['idproof'], $row['nommatiere'], $row['typecours'], $row['controle']);
    }

} catch (PDOException $e) {
    echo "Erreur PDO : " . htmlspecialchars($e->getMessage());
}

// Finally, load the view that displays the absence table
require_once "../View/tableauAbs.php";
?>

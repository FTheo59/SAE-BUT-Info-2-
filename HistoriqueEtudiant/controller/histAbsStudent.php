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


    // Si aucun nom ni prénom n’est saisi, on récupère toutes les absences

    // Préparation d’une requête SQL filtrée selon le nom et le prénom
    $stmt = $pdo->prepare("SELECT proof.dateStart as dateS  ,Proof.dateEnd as dateE , datereturn, motif ,Proof.idProof as id
                    FROM Proof
                    Join ProofExamine USING (idProof)
                    JOIN Absence USING (idProof)
                    JOIN Account USING (idUser)
                    where ProofExamine.blocked is true and iduser = :idUser 
                    group by Account.fname,Account.lname, proof.dateStart  ,proof.dateEnd, datereturn ,Proof.idProof;");
    $stmt->bindParam(":idUser", $_SESSION["idUser"]);
    $stmt->execute();
    $abss = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $absences = [];
    // Création d’un tableau d’objets Absence à partir des résultats de la requête
    foreach ($abss as $row) {

        if ($row['id'] != null) {
            // Instanciation d’un objet Absence avec les données de la BDD
            $absenceA = new ProofAValide(
                null,
                null,
                $row['dates'],
                $row['datee'],
                $row['datereturn'],
                $row['motif'],
                $row['id']

            );
            $absences[] = $absenceA;
            $absenceA->setBlocked(true);
            $absenceA->setApproved(true);
        }
    }
    // Compte le nombre d’absences trouvées (non utilisé ici, mais potentiellement utile)
    $noffers = count($absences);

    $conn = null;
    $stmt = null;
    $abss = null;

} catch (PDOException $e) {
    echo $e->getMessage();

}

require_once "../View/tableauAbs.php";
?>





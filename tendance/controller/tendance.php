<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Matiere.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['user']['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}



try {
    $infos = new InfosBDD();
    $conn = $infos->connexion();
    $stmt_mat = $conn->query("SELECT nommatiere FROM matiere");
    $matieres = [];
    while ($row = $stmt_mat->fetch(PDO::FETCH_ASSOC)) $matieres[] = new Matiere($row['nommatiere']);


    $absencesM = [];
    $stmt = null;

    if (isset($_POST['recherche']) || $_SERVER['REQUEST_METHOD'] === 'GET') {
        $role = $_SESSION['role'];
        $idUser = $_SESSION['idUser'] ?? null;
        $matiere = $_POST['matieres'] ?? 'no_mat';
        $semestre = $_POST['semestres'] ?? 'no_sem';
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $mois = $_POST['mois'] ?? 'nomonth';
        $moisMap = ['jan' => 1, 'fev' => 2, 'mar' => 3, 'avr' => 4, 'mai' => 5, 'juin' => 6, 'juil' => 7, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12];
        $mois = $moisMap[$_POST['mois']] ?? null;
        $bind_params = [];
        $sql = "";
        $annee = $_POST['annee'] ?? '';

        // Étudiant
        if ($role == 3 && $idUser) {
            $sql = "SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                    FROM Absence
                    JOIN Matiere USING(idMatiere)
                    JOIN Account a USING(idUser)
                    WHERE a.idUser = :idUser";
            $bind_params[':idUser'] = $idUser;
            if ($matiere && $matiere != 'no_mat') {
                $sql .= " AND nomMatiere ILIKE :matiere";
                $bind_params[':matiere'] = $matiere;
            }

            if ($semestre === 'semestre1') $sql .= " AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
            elseif ($semestre === 'semestre2') $sql .= " AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
            elseif ($mois) {
                $sql .= " AND EXTRACT(MONTH FROM datestart) = :mois";
                $bind_params[':mois'] = $mois;
            }

            if ($annee) {
                $sql .= " AND EXTRACT(YEAR FROM datestart) = :annee";
                $bind_params[':annee'] = $annee;
            }

            // Administration
        } elseif ($role == 1) {
            $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                           proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                           matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                    FROM matiere
                    JOIN absence USING(idMatiere)
                    LEFT JOIN account USING(idUser)
                    LEFT JOIN proofexamine USING(idProof)
                    WHERE 1=1";

            //le .sql permet de rajouter une ligne dans le requête, dans cet exemple, elle ajoute la condition de la matiere
            if ($matiere && $matiere != 'no_mat') {
                $sql .= " AND nomMatiere ILIKE :matiere";
                $bind_params[':matiere'] = $matiere;
            }

            if ($mois) {
                $sql .= " AND EXTRACT(MONTH FROM datestart) = :mois";
                $bind_params[':mois'] = $mois;
            }

            if ($semestre === 'semestre1') $sql .= " AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
            elseif ($semestre === 'semestre2') $sql .= " AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";


            if ($prenom) {
                $sql .= " AND similarity(fname, :prenom) > 0.3";
                $bind_params[':prenom'] = $prenom;
            }
            if ($nom) {
                $sql .= " AND similarity(lname, :nom) > 0.3";
                $bind_params[':nom'] = $nom;
            }

            if ($annee) {
                $sql .= " AND EXTRACT(YEAR FROM datestart) = :annee";
                $bind_params[':annee'] = $annee;
            }
        }
        if (!empty($sql)) {
            $stmt = $conn->prepare($sql);
            foreach ($bind_params as $key => &$value) $stmt->bindParam($key, $value);
            unset($value);
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $absencesM[] = new Absence(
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
        }
    }

} catch (PDOException $e) {
    echo "Erreur : " . htmlspecialchars($e->getMessage());
}

require_once "../view/tendance.php";
?>
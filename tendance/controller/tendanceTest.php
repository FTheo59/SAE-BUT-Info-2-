<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Matiere.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

try {
    $infos = new InfosBDD();
    $conn = $infos->connexion();

    // 1. Chargement des matières
    $stmt_mat = $conn->query("SELECT nommatiere FROM matiere");
    $matieres = [];
    while ($row = $stmt_mat->fetch(PDO::FETCH_ASSOC)) {
        $matieres[] = new Matiere($row['nommatiere']);
    }

    $absencesM = [];
    $dataPoints = [];

    // 2. Logique de Recherche SQL
    if (isset($_REQUEST['recherche']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
        $role = $_SESSION['role'];
        $idUser = $_SESSION['idUser'] ?? null;

        // Récupération des filtres
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $matiere = $_POST['matieres'] ?? 'no_mat';
        $filterType = $_POST['filter_type'] ?? 'semestre';
        $semestre = $_POST['semestres'] ?? 'no_sem';
        $annee = $_POST['annee'] ?? '';
        $moisInput = $_POST['mois'] ?? 'nomonth';

        $bind_params = [];
        $sql = "SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof 
            FROM Absence 
            JOIN Matiere USING(idMatiere) 
            JOIN Account a USING(idUser) 
            WHERE 1=1";

        // Filtre Nom/Prénom (si pas étudiant)
        if ($role != 3) {
            if (!empty($nom)) {
                $sql .= " AND a.lname ILIKE :nom";
                $bind_params[':nom'] = '%' . $nom . '%';
            }
            if (!empty($prenom)) {
                $sql .= " AND a.fname ILIKE :prenom";
                $bind_params[':prenom'] = '%' . $prenom . '%';
            }
        } else {
            $sql .= " AND a.idUser = :idUser";
            $bind_params[':idUser'] = $idUser;
        }

        // Filtre Matière
        if ($matiere && $matiere != 'no_mat') {
            $sql .= " AND nomMatiere ILIKE :matiere";
            $bind_params[':matiere'] = $matiere;
        }

        // Filtre Année
        if (!empty($annee)) {
            $sql .= " AND EXTRACT(YEAR FROM datestart) = :annee";
            $bind_params[':annee'] = $annee;
        }

        // --- NOUVEAU : Filtre Semestre ou Mois ---
        if ($filterType === 'semestre' && $semestre !== 'no_sem') {
            if ($semestre === 'semestre1') {
                // Exemple : Septembre (9) à Janvier (1)
                $sql .= " AND (EXTRACT(MONTH FROM datestart) IN (9,10,11,12,1))";
            } else if ($semestre === 'semestre2') {
                // Exemple : Février (2) à Juin (6)
                $sql .= " AND (EXTRACT(MONTH FROM datestart) IN (2,3,4,5,6))";
            }
        } elseif ($filterType === 'mois' && $moisInput !== 'nomonth') {
            $moisMap = ['jan' => 1, 'fev' => 2, 'mar' => 3, 'avr' => 4, 'mai' => 5, 'juin' => 6,
                'juil' => 7, 'aout' => 8, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12];
            if (isset($moisMap[$moisInput])) {
                $sql .= " AND EXTRACT(MONTH FROM datestart) = :mois";
                $bind_params[':mois'] = $moisMap[$moisInput];
            }
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($bind_params);
        // ... reste du code pour fetch les résultats

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Mapping vers l'objet Absence (typecours -> cours, controle -> controle)
            $absencesM[] = new Absence(
                $row['lname'],
                $row['fname'],
                $row['datestart'],
                $row['dateend'],
                $row['datereturn'],
                $row['idproof'] ?? null,
                $row['nommatiere'],
                $row['typecours'], // Remplit la colonne "Cours"
                $row['controle']   // Remplit la colonne "Contrôle"
            );
        }

        // 3. Statistiques pour le camembert
        $stats = [];
        foreach ($absencesM as $abs) {
            $m = $abs->getMatiere();
            $stats[$m] = ($stats[$m] ?? 0) + 1;
        }
        foreach ($stats as $label => $y) {
            $dataPoints[] = array("label" => $label, "y" => $y);
        }

        // 4. RÉPONSE AJAX (XMLHttpRequest)
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');

            $jsonTable = [];
            foreach ($absencesM as $abs) {
                $jsonTable[] = [
                    'lname' => $abs->getLname(),
                    'fname' => $abs->getFname(),
                    'dateStart' => $abs->getDatestart(),
                    'matiere' => $abs->getMatiere(),
                    'cours' => $abs->getCours(), // Ex: TD, TP, CM
                    'controle' => $abs->getControle() ? 'Oui' : 'Non'
                ];
            }

            echo json_encode(['absences' => $jsonTable, 'dataPoints' => $dataPoints]);
            exit;
        }
    }
} catch (PDOException $e) {
    echo "Erreur : " . htmlspecialchars($e->getMessage());
}

require_once "../view/tendanceTest.php";
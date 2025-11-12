<?php
require_once "../../init.php";
include_once "../../modele/Absence.php";
include_once "../../modele/Matiere.php";
include "../../InfosBDD.php";
include "../../gestionDroits.php";

$infos = new InfosBDD();

try {
    $conn = new PDO("pgsql:host={$infos->getHost()};dbname={$infos->getDBname()}", $infos->getUser(), $infos->getPassword());
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Charger les matières
    $stmt_mat = $conn->query("SELECT nommatiere FROM matiere");
    $matieres = [];
    while ($row = $stmt_mat->fetch(PDO::FETCH_ASSOC)) {
        $matieres[] = new Matiere($row['nommatiere']);
    }

    $absencesM = [];
    $stmt = null; // Initialiser $stmt à null pour éviter les erreurs d'exécution

    if (isset($_POST['recherche'])) {
        $role = $_SESSION['role'];
        $idUser = $_SESSION['idUser'] ?? null;
        $matiere = $_POST['matieres'] ?? 'no_mat';
        $semestre = $_POST['semestres'] ?? 'no_sem';
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';

        $bind_params = [];
        $sql = "";

        // Étudiant
        if ($role == 3) {
            if ($matiere != 'no_mat') {
                if ($semestre == 'no_sem') {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                        AND nomMatiere ILIKE :matiere
                    ";
                } elseif ($semestre == 'semestre1') {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                        AND nomMatiere ILIKE :matiere
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)
                    ";
                } else {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                        AND nomMatiere ILIKE :matiere
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7
                    ";
                }
                $bind_params[':idUser'] = $idUser;
                $bind_params[':matiere'] = $matiere;
            } else {
                if ($semestre == 'no_sem') {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                    ";
                } elseif ($semestre == 'semestre1') {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)
                    ";
                } else {
                    $sql = "
                        SELECT a.lname, a.fname, datestart, dateend, datereturn, nommatiere, typecours, controle, idproof
                        FROM Absence
                        JOIN Matiere USING(idMatiere)
                        JOIN Account a USING(idUser)
                        WHERE a.idUser = :idUser
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7
                    ";
                }
                $bind_params[':idUser'] = $idUser;
            }

            // Admin
        } elseif ($role == 1) {

            // Si la matière est sélectionnée
            if ($matiere != 'no_mat') {
                $bind_params[':matiere'] = $matiere;

                if ($semestre == 'no_sem') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE nomMatiere ILIKE :matiere";
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND nomMatiere ILIKE :matiere";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere ";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                } else if ($semestre == 'semestre1') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE nomMatiere ILIKE :matiere
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND nomMatiere ILIKE :matiere
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere 
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                } else if ($semestre == 'semestre2') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE nomMatiere ILIKE :matiere
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND nomMatiere ILIKE :matiere
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere 
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3
                        AND nomMatiere ILIKE :matiere
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                }
            }

            // Si la matière N'EST PAS sélectionnée
            else {
                if ($semestre == 'no_sem') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)";
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 ";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3 ";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                } else if ($semestre == 'semestre1') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)"; // Correction: WHERE au lieu de AND
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3
                        AND (EXTRACT(MONTH FROM datestart) >= 9 OR EXTRACT(MONTH FROM dateend) <= 1)";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                } else if ($semestre == 'semestre2') {
                    if ($nom == '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7"; // Correction: WHERE au lieu de AND
                    } elseif ($nom == '' && $prenom != '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":prenom"] = $prenom;
                    } elseif ($nom != '' && $prenom == '') {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(lname, :nom) > 0.3
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":nom"] = $nom;
                    } else {
                        $sql = "SELECT account.lname, account.fname, absence.datestart, absence.dateend, datereturn,
                            proofexamine.approved, proofexamine.blocked, proofexamine.idproof,
                            matiere.nommatiere, absence.typecours, absence.controle, proofexamine.comment
                        FROM matiere 
                        JOIN absence USING(idmatiere)
                        LEFT JOIN account USING (idUser)
                        LEFT JOIN proofexamine USING (idProof)
                        WHERE similarity(fname, :prenom) > 0.3 
                        AND similarity(lname, :nom) > 0.3
                        AND EXTRACT(MONTH FROM datestart) BETWEEN 2 AND 7";
                        $bind_params[":nom"] = $nom;
                        $bind_params[":prenom"] = $prenom;
                    }
                }
            }
        } // Fin du rôle 1

        // ----------------------------------------
        // Préparation et Exécution finale
        // ----------------------------------------

        if (!empty($sql)) {
            $stmt = $conn->prepare($sql);

            // Binding de TOUS les paramètres collectés
            foreach ($bind_params as $key => &$value) {
                $stmt->bindParam($key, $value);
            }
            unset($value); // Sécurité: déréférencer

            // Exécuter et transformer en objets
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $absencesM[] = new Absence(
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
    }

} catch (PDOException $e) {
    echo "Erreur : " . htmlspecialchars($e->getMessage());
}

require_once "../view/tendance.php";
?>
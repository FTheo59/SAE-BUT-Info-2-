<?php
require_once "../../init.php";

include "../../gestionDroits.php";


if (!isset($_SESSION['idUser']) || !checkAuthorization(basename($_SERVER["PHP_SELF"]), $_SESSION['role'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main>
    <?php
    try {
        include_once "../../modele/Absence.php";
        include "../../InfosBDD.php";
        include "../../gestionDroits.php";

        $pdo = new InfosBDD();
        $conn = $pdo->connexion();

        $id = $_POST['id'];
        if (empty($id)){
            echo "id manquant";
        }

        $stmt = $conn->prepare("
        SELECT absence.idabs as idAbs,absence.datestart,absence.dateend,absence.datereturn,matiere.nommatiere,absence.typecours,absence.controle,proof.comment,proofexamine.approved, absence.idproof
        FROM proofexamine JOIN absence ON absence.idAbs = proofexamine.idAbs
        RIGHT JOIN proof ON proof.idProof = absence.idProof 
        JOIN matiere ON matiere.idMatiere = absence.idMatiere
        WHERE absence.idProof = :id
    ");
        $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        $res = $stmt->fetchAll();



    }catch (PDOException $e) {
        echo $e;
    }
    $comment = ' ';
    ?>
    <h2>Justification d’absence</h2>
    <form method="post" action="DeleteUpdateProof.php">
        <table>
            <thead>
            <tr>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Matière</th>
                <th>Cours</th>
                <th>Validé</th>
                <th>Contrôle</th>
                <th>Renvoyer un justificatif pour cette absence</th>
            </tr>
            </thead>
            <tbody>
            <?php $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

            foreach ($res as $row) { ?>
                <tr>
                    <td><?php
                        $date = new DateTime($row["datestart"]);
                        $day = $date->format('d');
                        $month = $months[(int)$date->format('m')];
                        $year = $date->format('Y');
                        $hourMinute = $date->format('H\hi');

                        echo "$day $month $year $hourMinute"; ?></td>
                    <td><?php
                        $date = new DateTime($row["dateend"]);
                        $day = $date->format('d');
                        $month = $months[(int)$date->format('m')];
                        $year = $date->format('Y');
                        $hourMinute = $date->format('H\hi');

                        echo "$day $month $year $hourMinute"; ?></td>
                    <td><?php
                        $date = new DateTime($row["datereturn"]);
                        $day = $date->format('d');
                        $month = $months[(int)$date->format('m')];
                        $year = $date->format('Y');
                        $hourMinute = $date->format('H\hi');

                        echo "$day $month $year $hourMinute"; ?></td>
                    <td><?= $row["nommatiere"]; ?></td>
                    <td><?= $row["typecours"]; ?></td>
                    <?php if ($row["approved"]) { ?>
                        <td style="background: rgba(140,255,0,0.33);"><?= 'Oui';?></td>
                    <?php } else { ?>
                        <td style="background: rgba(255,0,0,0.33)"><?= 'non' ?></td>
                    <?php } ?>
                    <td><?= $row["controle"] ? 'Oui' : 'Non'; print_r($row['idabs'])?></td>
                    <td>
                        <input type="hidden" name="idProof" value="<?= $row['idproof'] ?>">
                        <input type="hidden" name="idAbs" value="<?= $row['idabs'] ?>">
                        <button type="submit">Renvoie</button>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <p>Commentaire : <?= $res[0]["comment"];?></p>


    </form>
    <button onclick="window.location.href='../controller/histAbs.php'">
        Retour
    </button>

    <script>
        // Quand on soumet un formulaire, copier la valeur du textarea dans le champ caché correspondant
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                const comment = document.getElementById('comment').value;
                form.querySelector('input[name="comment"]').value = comment;
            });
        });
    </script>
</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
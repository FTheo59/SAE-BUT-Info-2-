<?php
require_once "../../init.php"; ?>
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
        if (empty($id)) {
            echo "id manquant";
        }

        $stmt = $conn->prepare("
        SELECT proofexamine.blocked, absence.idabs,absence.datestart,absence.dateend,absence.datereturn,matiere.nommatiere,absence.typecours,absence.controle,proof.comment,proofexamine.approved
        FROM proofexamine JOIN absence ON absence.idAbs = proofexamine.idAbs
        RIGHT JOIN proof ON proof.idProof = absence.idProof 
        JOIN matiere ON matiere.idMatiere = absence.idMatiere
        WHERE absence.idProof = :id
    ");
        $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        $res = $stmt->fetchAll();


    } catch (PDOException $e) {
        echo $e;
    }
    $comment = ' ';
    ?>
    <h2>Justification d’absence</h2>
    <form method="post" action="detailsAbsences.php">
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
                <th>Renvoie de justificatif</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($res as $row) { ?>
                <tr>
                    <td><?= $row["datestart"]; ?></td>
                    <td><?= $row["dateend"]; ?></td>
                    <td><?= $row["datereturn"]; ?></td>
                    <td><?= $row["nommatiere"]; ?></td>
                    <td><?= $row["typecours"]; ?></td>
                    <td><?= $row["approved"] ? 'Oui' : 'Non';; ?></td>
                    <td><?= $row["controle"] ? 'Oui' : 'Non'; ?></td>
                    <td>
                        <?php if ($row["blocked"] === false) {?>
                            <button><a href="DeleteUpdateProof.php?idProof=<?php echo $row['idproof']; ?>" style="color: white;text-decoration: none">
                                Autoriser
                                </a></button>
                        <?php }?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <p>Commentaire : <?= $res[0]["comment"]; ?></p>

        <button><a href="histAbs.php" style="text-decoration: none;color: white">Retour</a></button>

    </form>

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
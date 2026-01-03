<?php
require_once "../../init.php"; ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../view/proofExamine.css">
    <title>GAE - Examen du justificatif</title>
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

            // Récupérer les absences liées au justificatif
            $stmt = $conn->prepare("
                SELECT absence.idabs, absence.datestart, absence.dateend, absence.datereturn, matiere.nommatiere, absence.typecours, absence.controle
                FROM account join absence using(iduser)
                Join proof using (idproof)
                join matiere using(idMatiere)
                WHERE proof.idProof = :id
                order by absence.datestart;
            ");
            $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
            $stmt->execute();
            $res = $stmt->fetchAll();

            // Récupérer le chemin des fichiers justificatifs
            $stmtProof = $conn->prepare("
                SELECT fileProof FROM Proof WHERE idProof = :id
            ");
            $stmtProof->bindValue(":id", (int) $id, PDO::PARAM_INT);
            $stmtProof->execute();
            $proofData = $stmtProof->fetch(PDO::FETCH_ASSOC);
            $fileProof = $proofData['fileproof'] ?? '';

        } catch (PDOException $e) {
            echo $e;
        }
        $comment = ' ';
        ?>
        <h2>Justification d'absence</h2>

        <!-- Section d'affichage du justificatif -->
        <div id="proofFilesContainer">
            <p class="loading">Chargement des justificatifs...</p>
        </div>
        <div id="proofFilePaths" data-files="<?= htmlspecialchars($fileProof ?? '') ?>"></div>

        <form method="post" action="approvedProof.php">

            <table>
                <thead>
                    <tr>
                        <th>Sélection</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Date retour</th>
                        <th>Matière</th>
                        <th>Cours</th>
                        <th>Contrôle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($res as $row) { ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="idabsSelect[]" value="<?= $row['idabs'] ?>">
                                <input type="hidden" name="idabsAll[]" value="<?= $row['idabs'] ?>">

                            </td>
                            <td><?= $row["datestart"]; ?></td>
                            <td><?= $row["dateend"]; ?></td>
                            <td><?= $row["datereturn"]; ?></td>
                            <td><?= $row["nommatiere"]; ?></td>
                            <td><?= $row["typecours"]; ?></td>
                            <td><?= $row["controle"] ? 'Oui' : 'Non'; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <h3>Commentaire : </h3> <br>
            <textarea id="commentApprouver" name="comment" placeholder="Commentaire..."></textarea> <br> <br>


            <input type="hidden" name="id2" value="<?= $id ?>">
            <button type="submit" name="validation">Valider</button>

        </form>

        <script type="module" src="proofViewer.js"></script>
    </main>

    <?php
    include_once "../../Accueil/vue/footer.php";
    echo footer();
    ?>
</body>

</html>
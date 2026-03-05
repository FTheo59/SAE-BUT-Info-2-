<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="stylesheet" href="../../ProofExamine/view/proofExamine.css">
    <title>GAE - Liste des absences</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main>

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
        <button type="submit" name="validation" id="valider">Valider</button>

    </form>

    <script type="module" src="proofViewer.js"></script>
</main>

<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>

<script>
    window.onload = function() {
        const div = document.createElement("div");
        div.innerHTML = `
            <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
                ✅ Validation validée !
            </div>
        `;
        document.body.appendChild(div);

        setTimeout(() => {
            div.remove();
        }, 3000);
    };
    document.getElementById("valider").onclick = function(){}
</script>

</body>
</html>
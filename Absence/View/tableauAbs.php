<?php
require_once "../../init.php"; ?>
<!DOCTYPE html>
<html>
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


<style>
    .scrollable-table {
        max-height: 295px; /* hauteur fixe */
        overflow-y: auto;   /* scroll vertical */
        overflow-x: auto;   /* scroll horizontal */
        border: 1px solid #ccc;
    }

    .scrollable-table table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px; /* pour forcer le scroll horizontal si nécessaire */
    }

    .scrollable-table th, .scrollable-table td {
        border: 1px solid #ccc;
        padding: 8px;
        white-space: nowrap; /* empêche le texte de se couper */
    }

    .scrollable-table th {
        background: #f2f2f2;
        position: sticky;
        top: 0; /* entête fixe */
        z-index: 1;
    }
</style>



<body>
<main>

<?php
    if ($_SESSION["role"] != 3) {
?>
<div class="displayAbsences">
    <form method="Post">
        nom : <input type="text" name="nom">
        prenom : <input type="text" name="prenom">
        <input type="submit" name="recherche">
    </form>
    <?php } ?>
    <p>Voici la liste de vos absences :</p>


    <?php if (empty($absences)) { ?>
        <h2>Vous n'avez aucune absence</h2>


    <?php } else {
        if ($_SESSION["role"] == 3) {
            echo '<a href="../../Proof/controller/ProofPage.php">
                <button
                        id="justification">
                    Ajouter des justificatifs
                </button></a>';
        }

        ?>


    <div class="scrollable-table">
        <table>
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <?php if ($_SESSION["role"] != 3): ?>
                    <th>Date retour</th>
                <?php endif; ?>
                <th>Matiere</th>
                <th>Cours</th>
                <th>Controle</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs): ?>
                <tr>
                    <td><?= $abs->getLname(); ?></td>
                    <td><?= $abs->getFname(); ?></td>
                    <td><?= $abs->getDateStart(); ?></td>
                    <td><?= $abs->getDateEnd(); ?></td>
                    <?php if ($_SESSION["role"] != 3): ?>
                        <td><?= $abs->getDateReturn(); ?></td>
                    <?php endif; ?>
                    <td><?= $abs->getMatiere(); ?></td>
                    <td><?= $abs->getCours(); ?></td>
                    <td><?= $abs->getControle() ? 'Oui' : 'Non'; ?></td>
                </tr>
            <?php endforeach; }?>
            </tbody>
        </table>
    </div>
</div>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
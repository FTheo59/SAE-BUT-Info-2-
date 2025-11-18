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
<body>
<main>


    <div class="displayAbsences">
        <form method="Post" class="formu">
            Nom :
            <input type="text" name="nom"
                   value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            <br>Prénom :
            <input type="text" name="prenom"
                   value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            <input type="submit" name="recherche" value="Rechercher">
        </form>
        <p>Voici l'historique des décisions d'absences :</p>

        <?php if (empty($absences)) {?>
            <h2>Vous n'avez aucune absence</h2>
            <!-- Si aucune absence n’est trouvée -->
        <?php } else { ?>

            <!-- Sinon, affichage du tableau des absences -->
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr class="premiere">
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Date retour</th>
                    <th>Matiere</th>
                    <th>Cours</th>
                    <th>Controle</th>
                    <th>Approuvation</th>
                    <th>Commentaire</th>
                    <th>Autoriser le renvoie d'un justificatif</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($absences as $abs) { ?>
                    <tr>
                        <!-- Affichage des différentes propriétés de l’objet Absence -->
                        <td><?php echo $abs->getLname(); ?></td>
                        <td><?php echo $abs->getFname(); ?></td>
                        <td><?php echo $abs->getDateStart(); ?></td>
                        <td><?php echo $abs->getDateEnd(); ?></td>
                        <td><?php echo $abs->getDateReturn(); ?></td>
                        <td><?php echo $abs->getMatiere(); ?></td>
                        <td><?php echo $abs->getCours(); ?></td>
                        <td><?php if ($abs->getControle() or $abs->getCours() == 'DS'){ echo 'Oui'; } else{echo 'Non'; } ?></td>
                        <!-- Affiche “Oui” ou “Non” selon la valeur des attributs -->
                        <td>
                            <?php
                            if (empty($abs->getIdProof())) {
                                echo "Pas de justificatif";
                            } elseif ($abs->getApproved() === true) {
                                echo "Oui";
                            } elseif ($abs->getApproved() === false) {
                                echo "Non";
                            } else {
                                echo "En attente";
                            }
                            ?>
                        <td><?php if($abs->getBlocked()) {echo "Oui";}else{echo "Non";}?></td>
                        <td><?php if (!empty($abs->getCommentaire())){ echo $abs->getCommentaire(); } else { echo 'Aucun commentaire';} ?></td>
                        <!-- Colonne prévue pour des actions futures (ex : bouton voir plus) -->
                        <td>
                            <?php if ($abs->getApproved() === false) {?>
                                <a href="../controller/DeleteUpdateProof.php?idProof=<?php echo $abs->getIdProof(); ?>" >
                                    abs
                                </a>
                            <?php }?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } ?>

    </div>
</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>

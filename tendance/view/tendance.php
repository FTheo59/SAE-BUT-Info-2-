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
<body>
<main>
    <div class="displayMatiere">
        <form method="post" action="../controller/tendance.php">
            <select name="matieres" id="mat-select">
                <option value="nothing">--Choisir--</option>
                <?php foreach ($matieres as $mat): ?>
                    <option value="<?php echo $mat->getNommatiere(); ?>">
                        <?php echo $mat->getNommatiere(); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="semestres" id="semestreId">
                <option value="semestre1">Semestre 1</option>
                <option value="semestre2">Semestre 2</option>
            </select>
            <input type="submit" name="recherche">
        </form>
        <p>Voici la liste de vos absences :</p>


        <?php if (empty($absencesM)) { ?>
            <h2>Vous n'avez aucune absence</h2>
        <?php } else { ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Date retour</th>
                    <th>Matiere</th>
                    <th>Cours</th>
                    <th>Controle</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($absencesM as $abs) { ?>
                    <tr>
                        <td><?php echo $abs->getLname();?> </td>
                        <td><?php echo $abs->getFname();?> </td>
                        <td><?php echo $abs->getDateStart(); ?></td>
                        <td><?php echo $abs->getDateEnd(); ?></td>
                        <td><?php echo $abs->getDateReturn(); ?></td>
                        <td><?php echo $abs->getMatiere(); ?></td>
                        <td><?php echo $abs->getCours(); ?></td>
                        <td><?php if ($abs->getControle()){ echo 'Oui'; } else{echo 'Non'; } ?></td>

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

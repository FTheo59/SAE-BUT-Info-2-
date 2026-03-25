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
    <style>
        /* --- 1. CONFIGURATION PAR DÉFAUT (MOBILE < 600px) --- */
        .col_ordi, .col_tablet {
            display: none !important;
        }
        .col_phone {
            display: table-cell !important;
        }
        table{
            font-size: 80%;
        }

        /* --- 2. CONFIGURATION TABLETTE (ENTRE 600px ET 800px UNIQUEMENT) --- */
        @media screen and (min-width: 600px) and (max-width: 1100px) {
            .col_tablet {
                display: table-cell !important; /* Elle s'affiche ici */
            }
            .col_ordi {
                display: none !important;      /* Mais pas encore l'ordi */
            }
            .col_phone {
                display: table-cell !important; /* On peut garder Infos ou le cacher */
            }
        }

        /* --- 3. CONFIGURATION ORDINATEUR (> 801px) --- */
        @media screen and (min-width: 1101px) {
            .col_ordi {
                display: table-cell !important;
            }
            .col_tablet {
                display: none !important; /* Elle disparaît sur grand écran comme demandé */
            }
            .col_phone {
                display: none !important;
            }
        }

        /* Propreté du tableau */
        .tab-absences { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>
<main>

<?php
    if ($_SESSION["role"] != 3) {
?>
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
    <?php } ?>
    <p>Voici la liste de toutes les absences :</p>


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
            <tr class="premiere">
                <th class="col_ordi">Nom</th>
                <th class="col_ordi">Prénom</th>
                <th>Début</th>
                <th class="col_tablet">Fin</th> <th class="col_ordi">Retour</th>
                <th class="col_ordi">Matière</th>
                <th class="col_ordi">Cours</th>
                <th class="col_ordi">Contrôle</th>
                <th class="col_phone">Infos</th> </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $abs): ?>
                <tr>
                    <td class="col_ordi"><?php echo htmlspecialchars($abs->getLname()); ?></td>
                    <td class="col_ordi"><?php echo htmlspecialchars($abs->getFname()); ?></td>

                    <td><?php echo $abs->getDateStart(); ?></td>

                    <td class="col_tablet"><?php echo $abs->getDateEnd(); ?></td>

                    <td class="col_ordi"><?php echo $abs->getDateReturn(); ?></td>
                    <td class="col_ordi"><?php echo $abs->getMatiere(); ?></td>
                    <td class="col_ordi"><?php echo $abs->getCours(); ?></td>
                    <td class="col_ordi">
                        <?php echo $abs->getControle() ? 'Oui' : 'Non'; ?>
                    </td>

                    <td class="col_phone">
                        <button type="button">Details</button>
                    </td>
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
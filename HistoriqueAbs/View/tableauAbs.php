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

<?php foreach ($absences as $abs) {
    echo $abs->getLname();
    echo $abs->getIdProof();
}?>
<div class="displayAbsences">
    <form method="Post">
        nom : <input type="text" name="nom">
        prenom : <input type="text" name="prenom">
        prenom : <input type="submit" name="recherche">
    </form>
    <p>Voici l'historique des décisions d'absences :</p>

<body>
<div class="user-profile">
    <div class="profile-header">
        <img src="../../image/profile_sample.png" alt="Photo de profil" class="profile-picture">
        <h1>  <?php echo $lname." ".$fname ?></h1>
    </div>
    <div class="profile-info">
        <ul>
            <li>
                <span>Adresse e-mail : <?php echo $email ?></span>
            </li>
            <li>
                <span>Role : <?php echo getRoleIdByName($role) ?></span>
            </li>

        <!-- Sinon, affichage du tableau des absences -->
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Date retour</th>
                <th>Approuvation</th>
                <th>Aucune Modification Possible</th>
                <th>Voir Plus</th>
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
                    <!-- Colonne prévue pour des actions futures (ex : bouton voir plus) -->
                    <td>
                        <a href="DeleteUpdateProof.php?idProof=<?php echo $abs->getIdProof(); ?>">
                            abs
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>

    <?php if(getRoleIdByName($role) == "etudiant") {
        echo "
        <div class='action-account'>
            <a href='../../Convention/Controller/PreConvention.php?Ide=".$_SESSION['user']['iduser']."'> <button>Preconvention</button></a>
</div>"; }?>
</div>
<?php
include_once "../../Accueil/vue/footer.php"; //we display the footer
echo footer();
?>
</body>
</html>

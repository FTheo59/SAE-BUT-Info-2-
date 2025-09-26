<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <meta property="og:type" content="website">
    <meta property="og:author" content="Stage UPHF">
    <meta property="og:title" content="Stage UPHF">
    <meta property="og:description"
          content="Stage UPHF est la plateforme pour gérer et trouver le stage qu'il vous faut. En tant qu'étudiant nous vous accompagnons à chaque étape de votre parcours.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">

    <title>GAE - Liste des absences</title>
</head>
<body>
<div class="displayAbsences">
<p class="noffers">Nombre d'absences trouvés : <?php echo $noffers ?></p>
<!-- Allows you to display the number of internships found -->
<p>
    Voici la liste de vos absences :
</p>
<ul class="absences">
    <?php
    if (count($absences) == 0) { //if there is no stage
        echo "<h1>Vous n'avez aucune absence</h1>"; //display a message
    }
    foreach ($absences

    as $abs) { //we get all the stages
    ?>
    <div>
        <div>
            <h1><?php echo $abs ?></h1>
        </div>
        <?php } ?>
</ul>
<?php
include_once "../../Accueil/vue/footer.php"; //we display the footer
echo footer();
?>
</div>
</body>
</html>
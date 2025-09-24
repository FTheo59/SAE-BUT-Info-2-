<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">

<meta property="og:type" content="website">
<meta property="og:author" content="Stage UPHF">
<meta property="og:title" content="Stage UPHF">
<meta property="og:description" content="Stage UPHF est la plateforme pour gérer et trouver le stage qu'il vous faut. En tant qu'étudiant nous vous accompagnons à chaque étape de votre parcours.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <title>Stage UPHF</title>
    <?php
    include_once "../vue/navbar.php";
    echo navbar();
    ?>
</head>

<body>
<div class="main">
    <div class="mainfond">
        <div class="maininfo">
        <h1>Le site pour visionner et gérer vos absences.</h1>
        <p>
         GAE UPHF (Gestion d'Absence Etudiant) est la plateforme pour gérer les absences. <br>En tant qu'étudiant, nous vous aidons à gérer vos absences.
        </p>
        </div>
    </div>
    <div class="mainavg">
    <h2>Nos avantages</h2>
    <ul>
        <li>Une bonne gestion : Accédez à la liste d'absences des étudiants (ou de vous si vous en êtes un).</li>
        <li>Gestion simplifiée : Lé démarche pour justifier, y consulter les horaires et les cours par exemple sont bien compréhensibles. </li>
    </ul>
    <h2>Comment ça marche ? </h2>
    <ul>
        <li>Connexion rapide : Récupérez vos identifiants de l'UPHF et c'est parti. </li>
        <li>Recherche avancée : Utilisez notre moteur de recherche pour vous retrouver facilement dans notre site. </li>
        <li>Suivi personnalisé : Suivez également l'avancement de vos absences, justificatifs, date et heures, tout est là.</li>
    </ul>
    </div>
</div>
<?php
include_once "../vue/footer.php";
echo footer();
?>
</body>
</html>

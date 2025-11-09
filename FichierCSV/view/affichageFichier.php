<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../view/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">

    <meta property="og:type" content="website">
    <meta property="og:author" content="GAE">
    <meta property="og:title" content="GAE">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <title>GAE</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>

</head>

<body>

<div>
    <form method="post" action="../controller/recupFichier.php" enctype="multipart/form-data">
        Veuillez insérer un fichier CSV/VT : <input type="file" name="fichier" accept=".csv"/>
        <input type="submit" name="submition">
    </form>
</div>

<?php if ($erreur) {
    echo "<div> Mauvais type de fichier ou erreur dans le fichier </div>";
}else{
    echo "<div> Insertion réussie </div>";
}
?>



<?php
    include_once "../../Accueil/vue/footer.php";
    echo footer();
?>

</body>
</html>

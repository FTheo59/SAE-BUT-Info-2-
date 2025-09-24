<?php
header('HTTP/1.0 404 Not Found');

$title = 'Page non trouvée';

?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
    </style>
</head>
<body>
<h1>Erreur 404 : Page non trouvée</h1>
<p>La page que vous avez demandée n'existe pas ou a été supprimée.</p>
<p>Vous pouvez revenir à la page d'accueil <a href="Accueil/controleur/Accueil.php">ici</a>.</p>
</body>
</html>
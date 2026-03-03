<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../vue/NotificationOptions.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <link rel="icon" href="../../image/icon_onglet.ico"/>
    <title>Stage UPHF</title>

    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>

<body>


<div class="main">
    <h2>Parametres de notifications</h2>
    <div class="inputs">
        <form action="../Controleur/NotificationOptionsUpdate.php" method="post" class="formulaire">
            <?php

            foreach ($groups as $group) {

                $checked = $group['activer'] ? 'checked' : '';

                echo '<span class="" >' . $group['groupname'] .  ' : <label class="switch"><input name="' . $group['groupid'] . '" type="checkbox"' .  $checked . ' ><span></span></label></span>';
            }
            ?>

            <button class="valide" type="submit">Valider</button>

        </form>
    </div>
</div>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">

    <title>GAE</title>
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>

</head>

<body>
<main class="containerLogin">
    <section class="login-box">
        <form action="../controller/conn.php" method="post">
            <div class="form-group">
                <label for="username">Adresse mail :</label>
                <input type="email" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <label class="psw">Mot de passe :
                    <input type="password" name="password" placeholder="Mot de passe">
                    <div class="password-icon">
                        <i data-feather="eye"></i>
                        <i data-feather="eye-off"></i>
                    </div>
                </label>
            </div>
            <button id="btnConnect" type="submit" class="login-button">Se connecter</button>
        </form>

        <p class="security-msg">
            Pour des raisons de sécurité, veuillez vous <a href="#">déconnecter</a> et fermer votre navigateur lorsque
            vous avez fini d'accéder aux services authentifiés.
        </p>
        <p class="confidential-msg">
            Vos identifiants sont strictement confidentiels et ne doivent en aucun cas être transmis à une tierce
            personne.
        </p>
    </section>

    <aside class="side-panel">
        <ul>
            <li><a href="#">Mot de passe oublié ?</a></li>
            <li><a href="#">Activer mon compte</a></li>
            <li><a href="#">Besoin d'aide ?</a></li>
        </ul>
    </aside>

</main>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>


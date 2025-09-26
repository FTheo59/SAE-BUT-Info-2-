<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAS - Authentification</title>
    <link rel="stylesheet" href="../../Connexion/view/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>
<body>
<main class="container">
    <section class="login-box">
        <h2>Service Central d'Authentification (CAS)</h2>
        <form action="../../Connexion/controller/conn.php">
            <label for="username">Identifiant : <span class="required">*</span></label>
            <input type="text" id="username" name="username" required>
            <p class="error-msg">Vous devez entrer votre identifiant.</p>

            <label for="password">Mot de passe : <span class="required">*</span></label>
            <div class="password-container">
                <input type="password" id="password" name="password" required>
                <span class="eye-icon">👁️</span>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p class="security-msg">
            Pour des raisons de sécurité, veuillez vous <a href="#">déconnecter</a> et fermer votre navigateur lorsque vous avez fini d'accéder aux services authentifiés.
        </p>
        <p class="confidential-msg">
            Vos identifiants sont strictement confidentiels et ne doivent en aucun cas être transmis à une tierce personne.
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


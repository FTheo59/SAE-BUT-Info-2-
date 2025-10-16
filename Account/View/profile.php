<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/profile.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>GAE</title>
</head>

<body>
<?php
include_once "../../Accueil/vue/navbar.php";
echo navbar();
?>
<div class="user-profile">
    <div class="profile-header">
        <img src="../../image/profile_sample.png" alt="Photo de profil" class="profile-picture">
    </div>
    <div class="infs">
        <h3>Informations sur le compte</h3>
        <p>
            <span>Nom : <?= htmlspecialchars($lname) ?></span><br>
            <span>Prénom : <?= htmlspecialchars($fname) ?></span><br>
            <span>Rôle : <?= htmlspecialchars(getRoleNameById($role)) ?></span>
        </p>
    </div>
</div>
<?php
include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>

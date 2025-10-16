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

        </ul>
    </div>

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

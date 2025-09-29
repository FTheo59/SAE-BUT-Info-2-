<?php
function navbar()
{
    $head = '
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    ';



    if (!isset($_SESSION['user'])) {
        return $head . '
        <div class="container">
            <a href="../../Accueil/controleur/Accueil.php">
                <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
            </a>
            <a class="button" href="../../Connexion/controller/conn.php">
                Connexion <i class="bi bi-person-circle"></i>
            </a>
        </div>';
    } else {
        require $head . '<div class="container">
<a href="../../Accueil/controleur/Accueil.php">
    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
</a>
    <a onclick="myFunction()" class="button dropbtn">' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' <i class="bi bi-person-circle"></i></a>
</div>

';
    }
}

?>
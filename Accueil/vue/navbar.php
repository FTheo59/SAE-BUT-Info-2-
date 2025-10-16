<?php
function navbar()
{
    $head = '
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    ';




    if (!isset($_SESSION['idUser'])) {
        return $head . '
        <div class="container">
            <a href="../../Accueil/controleur/Accueil.php">
                <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
            </a>
            <a class="button" href="../../Connexion/controller/conn.php">
                Connexion <i class="bi bi-person-circle"></i>
            </a>
        </div>';
    }
    else {
        if ($_SESSION['role'] == -1) {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a href="../../Proof/controller/proofpage.php" class="button dropbtn"> Absences </a>
                <a href="../../Connexion/controller/deconn.php" class="button dropbtn"> Deconnexion</a>
                <a onclick="" class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';
        }
        if ($_SESSION['role'] == 3) {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a href="../../Absence/controller/absList.php" class="button dropbtn"> liste absences </a>
                <a href="../../Connexion/controller/deconn.php" class="button dropbtn"> Deconnexion</a>
                <a onclick="" class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';
        }
        if ($_SESSION['role'] == 2) {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a href="../../Connexion/controller/deconn.php"> Deconnexion</a>
                <a onclick="" class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';

        }
        if ($_SESSION['role'] == 1) {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a href="../../GestionAbsence/controller/getProofList.php" class="button dropbtn"> À justifier</a>
                <a href="../../Connexion/controller/deconn.php" class="button dropbtn"> Deconnexion</a>
                <a onclick="" class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';
        }
        if ($_SESSION['role'] == 0) {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a href="../../HistoriqueAbs/controller/histAbs.php" class="button dropbtn"> historique </a>
                <a href="../../Absence/controller/absList.php" class="button dropbtn"> Absences </a>
                <a href="../../Connexion/controller/deconn.php" class="button dropbtn"> Deconnexion</a>
                <a onclick="" class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';
        }
        else {
            return $head .

                '<div class="container">
                <a href="../../Accueil/controleur/Accueil.php">
                    <img src="../../image/Logo_clair_1.png" class="logo" alt="Logo Stage UPHF">
                </a>
                <a onclick="" class="button dropbtn">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' 
                    <i class="bi bi-person-circle"></i>
                  </a>
            </div>';

        }
    }
}

?>
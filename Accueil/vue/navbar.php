<?php
function navbar()
{
    $head = '
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        function toggleMenu() {
            const menu = document.getElementById("navMenu");
            menu.classList.toggle("active");
        }

        function showNotification(message) {
            const div = document.createElement("div");
            div.innerHTML = `
        <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
            ${message}
        </div>`;
            document.body.appendChild(div);
            setTimeout(() => { div.remove(); }, 3000);
        }

        window.onload = function () {
            const params = new URLSearchParams(window.location.search);
            if (params.get("login") === "success") showNotification("✅ Connexion réussie !");
            if (params.get("proof") === "success") showNotification("✅ Justificatif envoyé !");
            if (params.get("logout") === "success") showNotification("✅ Déconnexion réussie !");
            window.history.replaceState({}, document.title, window.location.pathname);
        };
    </script>
    ';

    $logo = '
    <div class="inContainerL">
        <a href="../../Accueil/controleur/Accueil.php">
            <img src="../../image/uphfnoirfond.png" class="logo" alt="Logo Stage UPHF">
        </a>
    </div>';

    $burger = '
    <div class="burger" onclick="toggleMenu()">
        <i class="bi bi-list"></i>
    </div>';

    if (!isset($_SESSION['idUser'])) {
        return $head . '
        <div class="container">' . $logo . $burger . '
            <div class="inContainerR" id="navMenu">
                <a class="button" href="../../Connexion/controller/conn.php">Connexion <i class="bi bi-person-circle"></i></a>
            </div>
        </div>';
    } else {
        $userLinks = '';
        if ($_SESSION['role'] == 3) {
            $userLinks = '
                <a href="../../Absence/controller/absList.php" class="button dropbtn">Justifier mes absences</a>
                <a href="../../HistoriqueEtudiant/controller/histAbsStudent.php" class="button dropbtn">Absences justifiées</a>
                <a href="../../tendance/controller/tendanceTest.php" class="button dropbtn">Tendance des absences</a>';
        } elseif ($_SESSION['role'] == 1) {
            $userLinks = '
                <a href="../../ProofExamine/controller/proofexamine.php" class="button dropbtn">À valider</a>
                <a href="../../HistoriqueAbs/controller/histAbs.php" class="button dropbtn">Historique</a>
                <a href="../../tendance/controller/tendanceTest.php" class="button dropbtn">Tendance</a>
                <a href="../../ListeEtudiants/controller/listeEtudiants.php" class="button dropbtn">Étudiants</a>';
        } elseif ($_SESSION['role'] == 0) {
            $userLinks = '
                <a href="../../HistoriqueAbs/controller/histAbs.php" class="button dropbtn">Historique</a>
                <a href="../../Absence/controller/absList.php" class="button dropbtn">Absences</a>
                <a href="../../FichierCSV/controller/HistoriqueFichier.php" class="button dropbtn">Fichier</a>';
        }

        return $head . '
        <div class="container">' . $logo . $burger . '
            <div class="inContainerR" id="navMenu">
                ' . $userLinks . '
                <a href="../../Connexion/controller/deconn.php" class="button dropbtn">Déconnexion</a>
                <a class="button dropbtn" href="../../Account/Controler/profile.php">
                    ' . $_SESSION['lname'] . ' ' . $_SESSION['fname'] . ' <i class="bi bi-person-circle"></i>
                </a>
            </div>
        </div>';
    }
}
?>
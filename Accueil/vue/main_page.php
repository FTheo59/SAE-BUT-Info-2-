<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">

    <meta property="og:type" content="website">
    <meta property="og:author" content="GAE">
    <meta property="og:title" content="GAE">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

    <title>GAE</title>

    <?php
    include_once "../vue/navbar.php";
    echo navbar();
    ?>
</head>

<body>

<main>
    <div class="mainfond">
        <h1 id="titrePrincipal">
            GAE UPHF : La Plateforme de <br>
            <b>Gestion d'Absence Étudiant</b>
        </h1>
    </div>

    <div class="mainavg">
        <h2>Qu'est-ce que c'est ?</h2>
        <ul>
            <li>GAE UPHF (Gestion d'Absence Étudiant) est la plateforme centralisée...</li>
            <li>Interface unique pour consultation et suivi des justificatifs.</li>
        </ul>

        <h2>Fonctionnalités pour l'Étudiant :</h2>
        <ul>
            <li><b>Consultation :</b> Historique complet des absences.</li>
            <li><b>Dépôt :</b> Upload de justificatifs (PDF, JPEG).</li>
            <li><b>Notifications :</b> Alertes en temps réel.</li>
        </ul>

        <h2>Avantages :</h2>
        <ul>
            <li><b>Centralisation :</b> Données regroupées.</li>
        </ul>

        <p>
            GAE UPHF est l'outil indispensable pour garantir l'assiduité et la communication.
        </p>
    </div>
</main>

<?php
include_once "../vue/footer.php";
echo footer();
?>

<script>
    function showNotification(message) {
        const div = document.createElement("div");
        div.innerHTML = `
        <div class="notif">
            ${message}
        </div>
    `;
        document.body.appendChild(div);

        setTimeout(() => {
            div.remove();
        }, 3000);
    }

    window.onload = function () {
        const params = new URLSearchParams(window.location.search);

        if (params.get("login") === "success") {
            showNotification("✅ Connexion réussie !");
        }
        if (params.get("proof") === "success") {
            showNotification("✅ Justificatif envoyé !");
        }
        if (params.get("logout") === "success") {
            showNotification("✅ Déconnexion !");
        }

        window.history.replaceState({}, document.title, window.location.pathname);
    };
</script>

</body>
</html>
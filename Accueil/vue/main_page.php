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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">

    <title>GAE</title>
    <?php
    include_once "../vue/navbar.php";
    echo navbar();
    ?>
</head>

<body>
<main>
    <div class="mainfond">
        <h1 id="titrePrincipal">GAE UPHF : La Plateforme de <br><b>Gestion d'Absence Étudiant</b></h1>
        </div>
    <div class="mainavg">
        <h2>Qu'est-ce que c'est ?</h2>
        <ul>
            <li>GAE UPHF (Gestion d'Absence Étudiant) est la plateforme centralisée de l'Université Polytechnique
                Hauts-de-France, conçue pour simplifier, dématérialiser et optimiser la gestion de toutes les absences
                des étudiants.
            </li>
            <li>Elle offre une interface unique et sécurisée pour la consultation, la déclaration et le suivi en temps
                réel des justificatifs.
            </li>
        </ul>
        <h2>Fonctionnalités pour l'Étudiant :</h2>
        <ul>
            <li><b>Consultation en Temps Réel :</b> Visualisez l'historique complet de vos absences, y compris les heures, les matières (CM, TD, TP), et le statut (Justifiée, Non Justifiée, En Attente de Validation).</li>
            <li><b>Dépôt de Justificatifs :</b> Téléchargez facilement des documents (certificats médicaux, convocations, etc.) en format numérique (PDF, JPEG) pour justifier votre absence.</li>
            <li><b>Notifications et Alertes :</b> Recevez des alertes lorsque votre taux d'absence approche des seuils critiques fixés par l'UPHF ou lorsque le statut d'un justificatif change (Approuvé/Refusé).</li>
        </ul>
        <h2>Avantages pour l'Administration et la Pédagogie :</h2>
        <ul>
            <li><b>Centralisation des Données :</b> Toutes les données d'absence sont stockées dans une base unique, facilitant la production de statistiques et de rapports.</li>
        </ul>
        <p>GAE UPHF est l'outil indispensable pour garantir l'assiduité, la conformité réglementaire, et une communication fluide entre l'étudiant et l'administration de l'UPHF.</p>
    </div>
</main>
<?php
include_once "../vue/footer.php";
echo footer();
?>

<?php if (isset($_GET['login']) && $_GET['login'] == 'success') : ?>
<?php endif; ?>
<script>
    window.onload = function() {
        const div = document.createElement("div");
        div.innerHTML = `
            <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
                ✅ Connexion réussie !
            </div>
        `;
        document.body.appendChild(div);

        setTimeout(() => {
            div.remove();
        }, 3000);
    };
</script>

<?php if (isset($_GET['proof']) && $_GET['proof'] == 'success') : ?>
    <script>
        window.onload = function() {
            const div = document.createElement("div");
            div.innerHTML = `
        <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
            ✅ Justificatif envoyé avec succès !
        </div>
    `;
            document.body.appendChild(div);

            setTimeout(() => {
                div.remove();
            }, 3000);
        };
    </script>
<?php endif; ?>

<?php if (isset($_GET['logout']) && $_GET['logout'] == 'success') : ?>
    <script>
        window.onload = function() {
            const div = document.createElement("div");
            div.innerHTML = `
            <div style="position:fixed;bottom:20px;right:20px;background:#28a745;color:white;padding:15px 20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.2);z-index:9999;">
                ✅ Déconnexion réussie !
            </div>
        `;
            document.body.appendChild(div);

            setTimeout(() => {
                div.remove();
            }, 3000);
        };
    </script>
<?php endif; ?>
</body>
</html>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="../Vue/ExplainYourAbs.css"/>
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>Comment justifier une absence — IUT</title>
</head>
<body>
<?php
include_once "../../Accueil/vue/navbar.php";
echo navbar();
$test = null
?>

<main class="containermain">
    <h1>Comment justifier une absence</h1>
    <p>Voici la procédure à suivre pour justifier correctement une absence conformément au règlement intérieur de l’IUT.</p>

    <h2>1. Quand fournir le justificatif ?</h2>
    <p>Le justificatif doit être apporté <strong>dans les 48 heures ouvrées</strong> après votre retour. En cas d’absence prolongée (plus de deux jours ouvrés), informez Mme Roze.</p>

    <h2>2. Quels documents sont acceptés ?</h2>
    <ul>
        <li><strong>Maladie :</strong> certificat médical ou arrêt maladie.</li>
        <li><strong>Problème de transport :</strong> photo ou capture d’écran montrant la perturbation (horaires de train, message SNCF…).</li>
        <li><strong>Convocation :</strong> document officiel (permis, rendez‑vous administratif, convocation judiciaire…).</li>
        <li><strong>Autres motifs :</strong> toute preuve jugée valable par Mme Roze.</li>
    </ul>

    <div class="note">
        ⚠️ Un simple bulletin d’absence rempli au secrétariat ne suffit pas : il faut toujours un justificatif officiel.
    </div>
    <h2>3. Comment transmettre votre justificatif ?</h2>
    <ol>
        <li>Préparez le fichier justificatif (PDF, JPG ou PNG).</li>
        <li>Donnez‑le au secrétariat ou déposez‑le en ligne via la plateforme dédiée.</li>
        <li>Indiquez dans le message : votre <strong>nom</strong>, votre <strong>numéro étudiant</strong>, la ou les <strong>dates d’absence</strong> et le <strong>motif</strong>.</li>
    </ol>
    <div class="containermain">
        <img src="../Image/Example.png" alt="Illustration IUT" class="full-image">
    </div>
</main>

</body>
</html>
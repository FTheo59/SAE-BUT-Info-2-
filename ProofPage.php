<?php
require_once 'ConnectionBDD.php'


?>


<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <link rel="stylesheet" href="Accueil/vue/styles.css">
    <link rel="stylesheet" href="Accueil/vue/navbar_footer.css">
    <title>
        Gestion de note
    </title>
    <?php
    include_once "Accueil/vue/navbar.php";
    echo navbar();
    ?>
</head>


<form action="ProofPage.php" method="GET">
    Nom : <input type="text" name="nom" required/> <br>
    Prenom : <input type="text" name="preNom" required/> <br>
    Date début : <input type="Date" name="dateDebut" required>
    Date fin : <input type="Date" name="dateFin" required/> <br>
    Motif : <select>
        <option>Transport</option>
        <option>Malade</option>
        <option>Autre</option>
    </select> <br>
    Justificatif : <input type="file" name="justificatif" required> <br>
    Descritpion : <br>
    <textarea>
    </textarea><br>
    <input type=submit value="Annuler">
    <input type=submit value="Soumettre">

    <?php
    include_once "Accueil/vue/footer.php";
    echo footer();
    ?>


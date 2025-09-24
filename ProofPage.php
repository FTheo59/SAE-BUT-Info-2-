<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>
        Gestion de note
    </title>
</head>

<form action="ProofPage.php" method="GET">
    Nom : <input type="number" name="nom" required>
    Date début : <input type="Date" name="dateDebut" required>
    <br>
    Prenom : <input type="number" name="preNom" required>
    Date fin : <input type="Date" name="dateFin" required>
    <br>
    Motif : <select>
        <option>Transport</option>
        <option>Malade</option>
        <option>Autre</option>
    </select>
    <br>
    Justificatif : <input type="file" name="justificatif" required>
    <br>
    Descritpion : <br>
    <textarea>

    </textarea>

    <br>
    <input type=submit value="Annuler">
    <input type=submit value="Soumettre">

<?php


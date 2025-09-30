
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <link rel="stylesheet" href="../../Accueil/vue/styles.css">
    <link rel="stylesheet" href="../../Accueil/vue/navbar_footer.css">
    <title>
        Gestion de note
    </title>
<?php
    include_once "../../Accueil/vue/navbar.php";
    echo navbar();
?>

</head>

<form method="post" action="../controller/ProofPage.php">
    Date début : <input type="datetime-local" name="dateDebut" required>
    Date fin : <input type="datetime-local" name="dateFin" required/> <br>
    Motif : <select name="motif">
        <option name="Transport">Transport</option>
        <option name="Maladie">Malade</option>
        <option name="Autre">Autre</option>
    </select> <br>
    Justificatif : <input type="file" name="justificatif" required> <br>
    Descritpion : <br>
    <textarea name="description">
    </textarea><br>
    <input type=submit value="Annuler" name="Annuler">
    <input type=submit value="Soumettre" name="Soumettre">
</form>

<?php include_once "../../Accueil/vue/footer.php";
    echo footer();
?>



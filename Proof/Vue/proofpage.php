
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <link rel="stylesheet" href="../Vue/proof.css">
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


<form method="post" action="../controller/ProofPage.php" enctype="multipart/form-data">
    <label>Date début :</label>
    <input type="datetime-local" name="dateDebut" id="dateDebut" required>

    <label>Date fin :</label>
    <input type="datetime-local" name="dateFin" id="dateFin" required
           min=""
           oninput="this.setCustomValidity('');
                    if(this.value && dateDebut.value && this.value <= dateDebut.value){
                        this.setCustomValidity('La date de fin doit être supérieure à la date de début.');
                    }"><br>

    <label>Motif :</label>
    <select name="motif" id="motif" required>
        <option value="">-- Choisir un motif --</option>
        <option value="Transport">Transport</option>
        <option value="Maladie">Maladie</option>
        <option value="Convocation">Convocation</option>
        <option value="Autre">Autre</option>
    </select><br>

    <label>Justificatif :</label><p style="color: red; font-size: 11px">*pdf seulement compris, convertis ton image en pdf :<a href="https://www.freepdfconvert.com/fr">ici</a></p>
    <input type="file" name="justificatif" required><br>
    <input type="hidden" name="justificatif_path" value="">

    <label for="description">Description :</label><br>
    <textarea name="description" id="description" placeholder="Obligatoire si 'Autre'"></textarea>


    <input type="submit" value="Soumettre" id="sumbitBtn" name="Soumettre">

</form>
<?php if ($_SESSION["role"] != 3) {?>
<a href="../../Absence/controller/absList.php"><button name="Annuler">Annuler</button></a>
<?php }?>
<?php include_once "../../Accueil/vue/footer.php";
    echo footer();
?>



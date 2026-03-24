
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
    $test = null
    ?>

</head>
<body>
<main>

    <form method="post" action="../controller/ProofPage.php" enctype="multipart/form-data"
          data-proof-upload
          data-prenom="<?php echo $_SESSION['fname']; ?>"
          data-nom="<?php echo $_SESSION['lname']; ?>">
        <label>Date début :</label>
        <input type="datetime-local" name="dateDebut" required>

        <label>Date fin :</label>
        <input type="datetime-local" name="dateFin" required
               min=""
               oninput="this.setCustomValidity('');
                if(this.value && dateDebut.value && this.value <= dateDebut.value){
                    this.setCustomValidity('La date de fin doit être supérieure à la date de début.');
                }"><br>
        <div id="absenceStatus" style="margin-bottom: 10px; font-weight: bold;"></div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'no_absence_found'): ?>
            <p style="color: red;">Aucune absence trouvée pour les dates sélectionnées.</p>
        <?php endif; ?>

        <label>Motif :</label>
        <select name="motif" id="motif" required onchange="gererAutreMotif()">
            <option value="">-- Choisir un motif --</option>
            <option value="Transport">Transport</option>
            <option value="Maladie">Maladie</option>
            <option value="Convocation">Convocation</option>
            <option value="Autre">Autre</option>
        </select><br>

        <div id="autreMotifZone"></div>
        <script>
            function gererAutreMotif() {
                const select = document.getElementById("motif");
                const zone = document.getElementById("autreMotifZone");

                // Si "Autre" est sélectionné
                if (select.value === "Autre") {
                    zone.innerHTML = `
            <label>Précisez le motif :</label>
            <input type="text" name="autreOption" required placeholder="Entrez le motif ici">
            <br> <br>
        `;
                } else {
                    // Supprimer le champ si on change d’option
                    zone.innerHTML = "";
                }
            }
        </script>


        <label>Justificatif :</label><p style="color: red; font-size: 11px">*pdf seulement compris, convertis ton image en pdf :<a href="https://www.freepdfconvert.com/fr">ici</a></p>
        <input type="file" name="proof[]" id="proof" multiple><br>
        <input type="hidden" name="justificatif_path" id="justificatif_input">

        <label for="description">Description :</label><br>
        <textarea name="description" id="description" placeholder="Obligatoire si 'Autre'"></textarea>


        <input type="submit" value="Soumettre" name="Soumettre">

    </form>
    <script type="module" src="../controller/proofUpload.js"></script>
    <?php if ($_SESSION["role"] != 3) {?>
        <a href="../../Absence/controller/absList.php"><button name="Annuler">Annuler</button></a>
    <?php }?>
</main>
<?php include_once "../../Accueil/vue/footer.php";
echo footer();
?>
</body>
</html>
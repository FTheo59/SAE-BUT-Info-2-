<?php
global $conn1;
include "../../InfosBDD.php";
session_start();
$infoBDD= new InfosBDD();
$user = $infoBDD->getUser();

$session = $_SESSION['user'] = [
    'email' => 'dephine.milice@uphf.fr',
    'iduser' => -1,
    'lname' => 'Delphine',
    'fname' => 'Milice',
    'role' => 0
];
?>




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

<form method="POST">
    Date début : <input type="Date" name="dateDebut"> <br>
    Date fin : <input type="Date" name="dateFin"/> <br>
    Motif : <select name="motif">
        <option name="Transport">Transport</option>
        <option name="Maladie">Malade</option>
        <option name="Autre">Autre</option>
    </select> <br>
    Justificatif : <input type="file" name="justificatif"> <br>
    Descritpion : <br>
    <textarea name="description">
    </textarea><br>
    <input type=submit value="Annuler">
    <input type=submit value="Soumettre">
</form>



    <?php
    if ($_POST["Soumettre"]) {
        if (!isset($_SESSION["user"])) {
            $email = $_SESSION['user']["email"];
            $idUser = $_SESSION['user']["iduser"];
            $fname = $_SESSION['user']["fname"];
            $lname = $_SESSION['user']["lname"];

            $dateDebut = $_POST['dateDebut'];
            $dateFin = $_POST['dateFin'];
            $motif = $_POST['motif'];
            $description = $_POST['description'];
            $justificatif = $_POST['justificatif'];


            $req = $conn1->prepare('
            INSERT INTO Proof (idUser, dateStart, dateEnd, motif, fileproof, comment)
            VALUES (:idUser, :dateDebut, :dateFin, :motif, :justificatif, :comment)');
            $req->bindParam(":idUser", $idUser);
            $req->bindParam(":dateDebut", $dateDebut);
            $req->bindParam(":dateFin", $dateFin);
            $req->bindParam(":motif", $motif);
            $req->bindParam(":justificatif", $justificatif);
            $req->bindParam(":comment", $description);


            if ($req->execute()){
                echo("insertion réussie");
            }
            else{
                echo("pas réussie");
            }
        } else {
            echo("ok");
        }
    }


    include_once "../../Accueil/vue/footer.php";
    echo footer();
    ?>

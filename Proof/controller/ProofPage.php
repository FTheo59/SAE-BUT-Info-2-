<?php
global $conn1;
include "../../InfosBDD.php";
require_once "../Vue/proofpage.php";


?>





<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_SESSION["user"])) {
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
            INSERT INTO Proof
            VALUES (DEFAULT, :idUser, :dateDebut, :dateFin, :motif, :justificatif, :comment)');
            $req->bindParam(":idUser", $idUser);
            $req->bindParam(":dateDebut", $dateDebut);
            $req->bindParam(":dateFin", $dateFin);
            $req->bindParam(":motif", $motif);
            $req->bindParam(":justificatif", $justificatif);
            $req->bindParam(":comment", $description);


            if ($req->execute()) {
                echo("insertion réussie");
            } else {
                echo("pas réussie");
            }
        } else {
            echo("ok");
        }
    }


require_once "../Vue/proofpage.php";
    ?>



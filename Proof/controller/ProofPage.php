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





<?php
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


            if ($req->execute()){
                echo("insertion réussie");
            }
            else{
                echo("pas réussie");
            }
        } else {
            echo("ok");
    }


require_once "../Vue/proofpage.php";
    ?>



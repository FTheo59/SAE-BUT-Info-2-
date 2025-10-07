<?php
require_once "../../init.php";
include "../../InfosBDD.php";
require_once "../Vue/proofpage.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();

$pdo = new PDO("pgsql:host=$host;dbname=$dbname", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$session = $_SESSION['user'] =
    [   'email' => 'dephine.milice@uphf.fr',
        'iduser' => -1,
        'lname' => 'Delphine',
        'fname' => 'Milice',
        'role' => 0
    ];
?>





<?php
    if (isset($_POST['Soumettre'])) {
        print_r($_SESSION);
        if (isset($_SESSION["user"])) {
            $email = $_SESSION['user']["email"];
            $idUser = $_SESSION['user']["iduser"];
            $fname = $_SESSION['user']["fname"];
            $lname = $_SESSION['user']["lname"];

            $motif = $_POST['motif'];
            $description = $_POST['description'];
            $justificatif = $_POST['justificatif'];
            $dateDebut = str_replace("T", " ", $_POST['dateDebut']) . ":00";
            $dateFin   = str_replace("T", " ", $_POST['dateFin']) . ":00";



            $req = $pdo->prepare('
            INSERT INTO Proof(idProof, dateStart, dateEnd, motif, fileproof, comment)
            VALUES (DEFAULT, :dateDebut, :dateFin, :motif, :justificatif, :comment)');
            $req->bindParam(":dateDebut", $dateDebut);
            $req->bindParam(":dateFin", $dateFin);
            $req->bindParam(":motif", $motif);
            $req->bindParam(":justificatif", $justificatif);
            $req->bindParam(":comment", $description);


            if ($req->execute()) {
                echo("insertion réussie");
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                exit();
            } else {
                echo("pas réussie");
            }
        }
    }


require_once "../Vue/proofpage.php";
    ?>



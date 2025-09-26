<?php
require_once "../../init.php";
require("../view/conn.php");
include "../../InfosBDD.php";

$hostDBB = new InfosBDD(); // BDD connection area
$host=$hostDBB->getHost(); // Host request
$dbname=$hostDBB->getDBname(); // DBname request
$user=$hostDBB->getUser(); // User request
$password=$hostDBB->getPassword(); // Password request

if (isset($_POST["password"])){
    $conn = new PDO("pgsql:host=$host;dbname=$dbname",$user, $password); // BDD connection in a try
    $query="SELECT * FROM account WHERE email like :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $_POST["email"]);
    $stmt->execute();
    $user = $stmt->fetch();
    if($stmt->rowCount()==0){
        setcookie("popupmsg", "Mauvaise adresse mail ", time() + 3, "/");
        setcookie("popuptype", "error", time() + 3, "/");
        header('Location: ../../ConnexionComptes/controleur/login.php');
    } else {
        $password2=$user["password"];
        if (password_verify($_POST['password'], $password2)) {
            session_start();
            $_SESSION['user'] = [
                'email' => $user['email'],
                'iduser' => $user['iduser'],
                'lnameuser' => $user['lnameuser'],
                'fnameuser' => $user['fnameuser'],
                'role' => $user['typeuser']
            ];

            setcookie("popupmsg", "Vous êtes connecté", time() + 3, "/");
            setcookie("popuptype", "succes", time() + 3, "/");

            header('Location: ../../Accueil/controleur/Accueil.php');
        } else {
            setcookie("popupmsg", "Mauvais mot de passe", time() + 3, "/");
            setcookie("popuptype", "error", time() + 3, "/");
            header('Location: ../../ConnexionComptes/controleur/login.php');
        }
    }
}
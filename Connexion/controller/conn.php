<?php
require_once "../../init.php";
session_destroy();

include "../../InfosBDD.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();

try {

    //appelle a la connexion de la base de donnee
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = $_POST["email"] ?? "";
        $passwordInput = $_POST["password"] ?? "";

        //verifie si les inforamtions données dans la connexion sont dans la base donnée
        $sql = "SELECT * FROM Account WHERE LOWER(email) = LOWER(:email)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        //si oui, on le connecte
        if ($user && password_verify($passwordInput, $user["password"])) {
            session_start();
            $_SESSION["idUser"] = $user["iduser"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["fname"] = $user["fname"];
            $_SESSION["lname"] = $user["lname"];
            $_SESSION["role"] = $user["role"];
            header("Location: ../../Accueil/controleur/Accueil.php");
            exit();
        } else {
            //sinon on affiche un message
            echo "Email ou mot de passe incorrect.";
        }
    }
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
require "../view/conn.php";

<?php
require_once "../../init.php";
session_destroy();

include "../../InfosBDD.php";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<script>console.log('Connexion à la BDD réussie');</script>";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = $_POST["email"] ?? "";
        $passwordInput = $_POST["password"] ?? "";

        $sql = "SELECT * FROM Account WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);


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
            echo "Email ou mot de passe incorrect.";
        }
    }
} catch (PDOException $e) {
    // Log erreur connexion BDD
    echo "<script>console.error('Erreur de connexion à la BDD : " . addslashes($e->getMessage()) . "');</script>";
    die("Erreur de connexion : " . $e->getMessage());
}
require "../view/conn.php";

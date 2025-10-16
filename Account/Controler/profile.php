<?php
require_once "../../init.php";
include "../../gestionDroits.php";
include "roles.php";

session_start();

if (!isset($_SESSION['lname'])) {
    header('Location: ../../Accueil/controleur/Accueil.php');
    exit;
}

$lname = $_SESSION['lname'];
$fname = $_SESSION['fname'];
$role = $_SESSION['role'];

require "../View/profile.php";

?>
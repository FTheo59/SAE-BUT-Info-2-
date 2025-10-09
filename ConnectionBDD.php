<?php
include "InfosBDD.php";
try{
$infoBDD= new InfosBDD();
$host = $infoBDD->getHost();
$dbname = $infoBDD->getDbname();
$user = $infoBDD->getUser();
$password = $infoBDD->getPassword();
$port = $infoBDD->getPort();

// Ajout du port dans la chaîne de connexion
$conn1 = new pdo("pgsql:host=$host;port=$port;dbname=$dbname",  $user, $password);
$conn1->setAttribute(PDO::ATTR_ERRMODE, pdo::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    echo $e->getMessage();
}
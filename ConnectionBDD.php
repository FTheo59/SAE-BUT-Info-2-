<?php
include "InfosBDD.php";
try{
$infoBDD= new InfosBDD();
$host = $infoBDD->getHost(); ;
$dbname = $infoBDD->getDbname();
$user = $infoBDD->getUser();
$password = $infoBDD->getPassword();

$conn1 = new pdo("pgsql:host=$host dbname=$dbname",  $user, $password);
$conn1->setAttribute(PDO::ATTR_ERRMODE, pdo::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    echo $e->getMessage();
}
?>

<?php
$host = 'localhost';
$dbname = 'postgres';
$user = 'postgres';
$password = 'localhost';
$conn1 = new pdo("pgsql:host=$host dbname=$dbname",  $user, $password);
$conn1->setAttribute(PDO::ATTR_ERRMODE, pdo::ERRMODE_EXCEPTION);

?>

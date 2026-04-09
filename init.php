<?php

session_start();


function getAbsenceById($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM absences WHERE id = ?");
    $stmt->execute([$id]);

    return $stmt->fetchObject();
}



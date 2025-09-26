<?php

function checkAuthorization($page, $role): bool
{
    $roles = array('secrétariat' => 0,'responsable' => 1, 'enseignant' => 2,'etudiant' => 3, 'administrateur' => 4);    $autorizations = array(
        'ListeAbsence.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        );
  
    $roleName = array_search($role, $roles); // Find the role name corresponding to the value
    if (in_array($roleName, $autorizations[$page])) {
        return true;
    } else {
       return false;
    }
}
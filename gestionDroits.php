<?php

function checkAuthorization($page, $role): bool
{
    $roles = array('secrétariat' => 0,'responsable' => 1, 'enseignant' => 2,'etudiant' => 3, 'administrateur' => -1);
    $autorizations = array(
        'AbsList.php' => array('administrateur','responsable','etudiant','enseignant','secrétariat'),
        'profile.php' => array('administrateur','responsable','etudiant','enseignant','secrétariat'),
        'HistoriqueFichier.php' => array('administrateur','secrétariat'),
        'recupFichier.php' => array('administrateur','secrétariat'),
        'DeleteUpdateProof.php' => array('administrateur','responsable'),
        'detailsAbsence.php' => array('administrateur','enseignant','responsable'),
        'detailsAbsencesStudent.php' => array('administrateur','etudiant'),
        'histAbs.php' => array('administrateur','responsable'),
        'histAbsStudent.php' => array('administrateur','etudiant'),
        'ProofPage.php' => array('administrateur','etudiant'),
        'affichageProof.php' => array('administrateur','responsable'),
        'approvedProof.php' => array('administrateur','responsable'),
        'proofexamine.php' => array('administrateur','responsable'),
        'tendance.php' => array('administrateur','respondable','enseignant','etudiant'),
        );
  
    $roleName = array_search($role, $roles); // Find the role name corresponding to the value
    if (in_array($roleName, $autorizations[$page])) {
        return true;
    } else {
       return false;
    }
}
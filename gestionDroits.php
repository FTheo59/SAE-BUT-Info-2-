<?php

function checkAuthorization($page, $role): bool
{
    try {
        $roles = array('secrétariat' => 0, 'responsable' => 1, 'enseignant' => 2, 'etudiant' => 3, 'administrateur' => -1);
        $autorizations = array(
            'absList.php'                => array('administrateur', 'responsable', 'etudiant', 'enseignant', 'secrétariat'),
            'profile.php'               => array('administrateur', 'responsable', 'etudiant', 'enseignant', 'secrétariat'),
            'HistoriqueFichier.php'     => array('administrateur', 'secrétariat'),
            'recupFichier.php'          => array('administrateur', 'secrétariat'),
            'DeleteUpdateProof.php'     => array('administrateur', 'responsable'),
            'detailsAbsences.php'       => array('administrateur', 'responsable', 'secrétariat'),
            'detailsAbsencesStudent.php'=> array('administrateur', 'etudiant'),
            'histAbs.php'              => array('administrateur', 'responsable', 'secrétariat'),
            'histAbsStudent.php'       => array('administrateur', 'etudiant'),
            'ProofPage.php'            => array('administrateur', 'etudiant'),
            'affichageProof.php'       => array('administrateur', 'responsable'),
            'approvedProof.php'        => array('administrateur', 'responsable'),
            'proofexamine.php'         => array('administrateur', 'responsable'),
            'tendance.php'             => array('administrateur', 'responsable', 'enseignant', 'etudiant', 'secrétariat'),
            'tendanceTest.php'         => array('administrateur', 'responsable', 'enseignant', 'etudiant', 'secrétariat'),
            'DetailsHistorique.php'    => array('secrétariat'),
            'detail.php'               => array('administrateur', 'responsable', 'enseignant', 'etudiant', 'secrétariat'),
        );

        // Page non déclarée = accès refusé par défaut
        if (!isset($autorizations[$page])) {
            return false;
        }

        $roleName = array_search($role, $roles);

        if (in_array($roleName, $autorizations[$page])) {
            return true;
        } else {
            return false;
        }

    } catch (Exception $e) {
        echo $e->getMessage();
        echo $page;
    }
    return false;
}
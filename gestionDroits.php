<?php

function checkAuthorization($page, $role): bool
{
    $roles = array('etudiant' => 1, 'administrateur' => 2, 'secrétariat' => 3, 'enseignant' => 4, 'enseignant-tuteur' => 5,'entreprise'=>6,'enseignant-responsable' => 7);
    $autorizations = array(
        'AjoutStage.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'AjoutEntreprise.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'ListeStage.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SupprimerStage.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'InscrireListe.php' =>array('administrateur','secrétariat'),
        'UnStage.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'messagerie.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SupprimerStages.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'addConv.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'AjoutCompetence.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'Profile.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'InscrireCompte.php' => array('administrateur','secrétariat'),
        'ModifMDP.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'PreConvention.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'ListeCompte.php' =>array('administrateur','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SupprimerComptes.php' => array('administrateur','secrétariat'),
        'EtudiantValidation.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SecretariatValidation.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'EntrepriseValidation.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'ValidationInfo.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'MesStages.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'outilGestion.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'ListeEtudiantsTuteurResp.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'AssocierTuteurResponsable.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'NotificationOptions.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'NotificationOptionsUpdate.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'NoteTuteur.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'NoteEntreprise.php' =>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SuiviRendu.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SuiviStageRecapRDV.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SuiviStageAjoutValeurRDV.php' => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'AffichageRendu.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'AjouterUnStage.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SuiviStage.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'SuiviStageAccueil.php' =>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'Rendez-vous.php' =>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'addStep.php' =>array('administrateur','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'ContacterEtu.php'=>array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        'DesactiverComptes.php' =>array('administrateur', 'secrétariat'),
        'DatesStage.php' =>array('administrateur', 'secrétariat'),
        'RentrerMission.php' =>array('etudiant','secrétariat'),
        'ValidationMission.php' =>array('secrétariat'),
        "Workflow.php" => array('administrateur','etudiant','enseignant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable'),
        "makepdf.php" => array('administrateur','etudiant','enseignant-tuteur','secrétariat','entreprise','enseignant-responsable')
        );
  
    $roleName = array_search($role, $roles); // Find the role name corresponding to the value
    if (in_array($roleName, $autorizations[$page])) {
        return true;
    } else {
       return false;
    }
}
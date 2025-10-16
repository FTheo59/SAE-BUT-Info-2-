<?php

function getRoleNameById($id) {
    $roles = array(
        -1 => 'Administrateur',
        0 => 'Secrétariat',
        1 => 'Administrateur',
        2 => 'Enseignant',
        3 => 'Etudiant'
    );

    return $roles[$id] ?? 'inconnu';
}

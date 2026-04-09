<?php
session_start();
session_destroy();

// Redirection avec paramètre
header("Location: ../../Accueil/controleur/Accueil.php?logout=success");
exit;
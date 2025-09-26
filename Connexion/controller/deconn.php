<?php

require_once "../../init.php";
session_destroy();
header('Location: ../../Accueil/controleur/Accueil.php');
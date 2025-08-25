<?php
require_once 'classes/Utilisateur.php';

Utilisateur::deconnecter();
header('Location: index.php');
exit();
?>

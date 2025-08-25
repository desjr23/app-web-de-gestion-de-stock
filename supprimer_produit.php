<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Produit.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    Produit::supprimer($id);
} else {
    header('Location: dashboard.php');
    exit();
}
?>

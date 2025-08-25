<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Client.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    
    Client::insert($nom, $email, $telephone);
    
    // Rediriger vers la page d'ajout de vente
    header('Location: ajouter_vente.php');
    exit();
}
?>

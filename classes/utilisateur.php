<?php
require_once __DIR__ . '/../config/server.php';

class Utilisateur 
{
    public static function insert($nom_utilisateur, $mot_de_passe)
    {
        try {
        
            $requete = BDD::ConBase()->prepare("INSERT INTO utilisateurs(nom_utilisateur, mot_de_passe) VALUES (:nom_utilisateur, :mot_de_passe)");
            $requete->bindParam(':nom_utilisateur', $nom_utilisateur);
            $requete->bindParam(':mot_de_passe', $mot_de_passe);
            $requete->execute();
            echo "<script>alert('Utilisateur créé avec succès');</script>";
            return true;
        } catch (PDOException $e) {
            echo "<script>alert('Erreur: " . $e->getMessage() . "');</script>";
            return false;
        }
    }

    public static function authentifier($nom_utilisateur, $mot_de_passe)
    {
        try {
            $requete = BDD::ConBase()->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = :nom_utilisateur AND mot_de_passe = :mot_de_passe");
            $requete->bindParam(':nom_utilisateur', $nom_utilisateur);
            $requete->bindParam(':mot_de_passe', $mot_de_passe);
            $requete->execute();
            $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
            
            if ($utilisateur) {
                session_start();
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Erreur authentification: " . $e->getMessage());
            return false;
        }
    }

    public static function estConnecte()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['utilisateur_id']);
    }

    public static function deconnecter()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }
}
?>

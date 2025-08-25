<?php
require_once 'config/server.php';

class Client 
{
    public static function insert($nom, $email, $telephone)
    {
        $requete = BDD::ConBase()->prepare("INSERT INTO clients(nom, email, telephone)
                                            VALUES (:nom, :email, :telephone)");
        $requete->bindParam(':nom', $nom);
        $requete->bindParam(':email', $email);
        $requete->bindParam(':telephone', $telephone);
        $requete->execute();
        return BDD::ConBase()->lastInsertId();
    }

    public static function affiche()
    {
        $requete = BDD::ConBase()->prepare("SELECT * FROM clients ORDER BY nom");
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_OBJ);
    }

    public static function info($id, $DataSelect)
    {
        $regselect = BDD::ConBase()->prepare("SELECT * FROM clients WHERE id = :id");
        $regselect->bindParam(':id', $id);
        $regselect->execute();
        $data = $regselect->fetch(PDO::FETCH_ASSOC);
        return $data[$DataSelect];
    }
}
?>

<?php 
$host = 'localhost';
$passe = '';
$base = 'gestion_stock';
$user = 'root';

define('HOST', $host);
define('DNS', 'mysql:host=' . $host . ';dbname=' . $base);
define('PWD', $passe);
define('USER', $user);

class BDD 
{
    public static function ConBase()
    {
        try {
            $pdo = new PDO(DNS, USER, PWD);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
?>

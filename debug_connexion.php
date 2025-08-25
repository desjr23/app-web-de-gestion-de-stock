<?php
// Script de débogage pour identifier le problème

echo "<h2>Test de débogage de la connexion</h2>";

// 1. Test de la connexion à la base de données
echo "<h3>1. Test de connexion à la base de données</h3>";
try {
    require_once 'config/server.php';
    $pdo = BDD::ConBase();
    echo "✅ Connexion à la base de données réussie<br>";
} catch (Exception $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
    exit();
}

// 2. Vérifier si la table utilisateurs existe
echo "<h3>2. Vérification de la table utilisateurs</h3>";
try {
    $requete = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs");
    $requete->execute();
    $count = $requete->fetchColumn();
    echo "✅ Table utilisateurs trouvée avec $count utilisateur(s)<br>";
} catch (Exception $e) {
    echo "❌ Erreur table utilisateurs: " . $e->getMessage() . "<br>";
}

// 3. Afficher tous les utilisateurs
echo "<h3>3. Liste des utilisateurs dans la base</h3>";
try {
    $requete = $pdo->prepare("SELECT id, nom_utilisateur, mot_de_passe FROM utilisateurs");
    $requete->execute();
    while ($user = $requete->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $user['id'] . " | Nom: " . $user['nom_utilisateur'] . " | Hash: " . substr($user['mot_de_passe'], 0, 20) . "...<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur lecture utilisateurs: " . $e->getMessage() . "<br>";
}

// 4. Test de création d'un nouvel utilisateur
echo "<h3>4. Création d'un nouvel utilisateur de test</h3>";
$nouveau_hash = password_hash('password', PASSWORD_DEFAULT);
echo "Nouveau hash généré: " . $nouveau_hash . "<br>";

try {
    // Supprimer l'ancien admin s'il existe
    $delete = $pdo->prepare("DELETE FROM utilisateurs WHERE nom_utilisateur = 'admin'");
    $delete->execute();
    
    // Créer le nouvel admin
    $insert = $pdo->prepare("INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe) VALUES ('admin', :mot_de_passe)");
    $insert->bindParam(':mot_de_passe', $nouveau_hash);
    $insert->execute();
    
    echo "✅ Nouvel utilisateur admin créé avec succès<br>";
} catch (Exception $e) {
    echo "❌ Erreur création utilisateur: " . $e->getMessage() . "<br>";
}

// 5. Test de vérification du mot de passe
echo "<h3>5. Test de vérification du mot de passe</h3>";
try {
    $requete = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE nom_utilisateur = 'admin'");
    $requete->execute();
    $user = $requete->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $hash_db = $user['mot_de_passe'];
        echo "Hash dans la DB: " . $hash_db . "<br>";
        
        if (password_verify('password', $hash_db)) {
            echo "✅ Vérification du mot de passe réussie !<br>";
        } else {
            echo "❌ Échec de la vérification du mot de passe<br>";
        }
    } else {
        echo "❌ Utilisateur admin non trouvé<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur vérification: " . $e->getMessage() . "<br>";
}

echo "<br><a href='index.php'>Tester la connexion maintenant</a>";
?>

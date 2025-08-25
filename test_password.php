<?php
// Test du hashage du mot de passe
$mot_de_passe = 'password';
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

echo "Mot de passe: " . $mot_de_passe . "<br>";
echo "Hash généré: " . $hash . "<br>";

// Test de vérification
if (password_verify($mot_de_passe, $hash)) {
    echo "✅ La vérification fonctionne !";
} else {
    echo "❌ Problème de vérification";
}
?>

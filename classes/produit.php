<?php
require_once 'config/server.php';

class Produit 
{
    public static function insert($nom, $description, $prix_achat, $prix_vente, $quantite, $image)
    {
        // Vérifier que les paramètres ne sont pas null
        if ($nom === null || $prix_achat === null || $prix_vente === null || $quantite === null) {
            echo "<script>alert('Erreur: Données de produit incomplètes');</script>";
            return false;
        }
        
        // Si description est null, utiliser une chaîne vide
        if ($description === null) {
            $description = '';
        }
        
        // Si image est null, utiliser une chaîne vide
        if ($image === null) {
            $image = '';
        }
        
        try {
            $requete = BDD::ConBase()->prepare("INSERT INTO produits(nom, description, prix_achat, prix_vente, quantite, image)
                                                VALUES (:nom, :description, :prix_achat, :prix_vente, :quantite, :image)");
            $requete->bindParam(':nom', $nom);
            $requete->bindParam(':description', $description);
            $requete->bindParam(':prix_achat', $prix_achat);
            $requete->bindParam(':prix_vente', $prix_vente);
            $requete->bindParam(':quantite', $quantite);
            $requete->bindParam(':image', $image);
            $requete->execute();
            echo "<script>alert('Produit ajouté avec succès');</script>";
            return true;
        } catch (PDOException $e) {
            echo "<script>alert('Erreur: " . $e->getMessage() . "');</script>";
            return false;
        }
    }

    public static function affiche()
    {
        $requete = BDD::ConBase()->prepare("SELECT * FROM produits ORDER BY id DESC");
        $requete->execute();
        $i = 0;
        while($data = $requete->fetch(PDO::FETCH_OBJ))
        {
            $i++;
            // Déterminer la couleur selon le stock
            $stock_class = '';
            if ($data->quantite == 0) {
                $stock_class = 'text-danger fw-bold'; // Rouge pour stock épuisé
            } elseif ($data->quantite <= 5) {
                $stock_class = 'text-warning fw-bold'; // Orange pour stock faible
            } else {
                $stock_class = 'text-success'; // Vert pour stock normal
            }
            
            // Gestion sécurisée de l'affichage de l'image
            $image_html = '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 5px;">
                <i class="fas fa-image text-muted"></i>
            </div>';
            
            if (!empty($data->image) && file_exists($data->image)) {
                $image_html = '<img src="'.$data->image.'" width="50" height="50" class="img-thumbnail" style="object-fit: cover;">';
            }
            
            echo '
            <tr>
                <td>'.$i.'</td>
                <td>'.$data->nom.'</td>
                <td>'.$data->description.'</td>
                <td>'.number_format($data->prix_achat, 2).' FCFA</td>
                <td>'.number_format($data->prix_vente, 2).' FCFA</td>
                <td class="'.$stock_class.'">'.$data->quantite.'</td>
                <td>'.$image_html.'</td>
                <td>
                    <a href="modifier_produit.php?id='.$data->id.'" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer_produit.php?id='.$data->id.'" class="btn btn-danger btn-sm" onclick="return confirm(\'Êtes-vous sûr ?\')">Supprimer</a>
                </td>
            </tr>';
        }
    }

    public static function info($id, $DataSelect)
    {
        $regselect = BDD::ConBase()->prepare("SELECT * FROM produits WHERE id = :id");
        $regselect->bindParam(':id', $id);
        $regselect->execute();
        $data = $regselect->fetch(PDO::FETCH_ASSOC);
        return $data[$DataSelect];
    }

    public static function update($id, $nom, $description, $prix_achat, $prix_vente, $quantite, $image = null)
    {
        if ($image) {
            $requete = BDD::ConBase()->prepare("UPDATE produits SET nom=:nom, description=:description, prix_achat=:prix_achat, prix_vente=:prix_vente, quantite=:quantite, image=:image WHERE id=:id");
            $requete->bindParam(':image', $image);
        } else {
            $requete = BDD::ConBase()->prepare("UPDATE produits SET nom=:nom, description=:description, prix_achat=:prix_achat, prix_vente=:prix_vente, quantite=:quantite WHERE id=:id");
        }
        
        $requete->bindParam(':nom', $nom);
        $requete->bindParam(':description', $description);
        $requete->bindParam(':prix_achat', $prix_achat);
        $requete->bindParam(':prix_vente', $prix_vente);
        $requete->bindParam(':quantite', $quantite);
        $requete->bindParam(':id', $id);
        $requete->execute();
        echo "<script>alert('Produit modifié avec succès');</script>";
        echo '<script>document.location=("dashboard.php")</script>';
    }

    public static function supprimer($id)
    {
        // Récupérer le chemin de l'image avant suppression
        $image_path = self::info($id, 'image');
        
        // Supprimer le produit de la base de données
        $requete = BDD::ConBase()->prepare("DELETE FROM produits WHERE id = :id");
        $requete->bindParam(':id', $id);
        $requete->execute();
        
        // Supprimer le fichier image s'il existe
        if (!empty($image_path) && file_exists($image_path)) {
            unlink($image_path);
        }
        
        echo "<script>alert('Produit supprimé avec succès');</script>";
        echo '<script>document.location=("dashboard.php")</script>';
    }

    public static function getStatistiques()
    {
        $stats = [];
        
        // Total des ventes
        $requete = BDD::ConBase()->prepare("SELECT SUM(prix_total) as total_ventes FROM ventes");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['total_ventes'] = $result['total_ventes'] ?? 0;
        
        // Nombre de commandes
        $requete = BDD::ConBase()->prepare("SELECT COUNT(*) as nb_commandes FROM ventes");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['nb_commandes'] = $result['nb_commandes'] ?? 0;
        
        // Calcul du profit (prix_vente - prix_achat) * quantité vendue
        $requete = BDD::ConBase()->prepare("
            SELECT SUM((p.prix_vente - p.prix_achat) * v.quantite) as profit 
            FROM ventes v 
            JOIN produits p ON v.produit_id = p.id
        ");

        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['profit'] = $result['profit'] ?? 0;
        
        $stats['revenu'] = $stats['total_ventes']; // Revenu = total des ventes
        
        return $stats;
    }

    public static function getStatistiquesStock()
    {
        $stats = [];
        
        // Total des produits en stock
        $requete = BDD::ConBase()->prepare("SELECT SUM(quantite) as total_stock FROM produits");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['total_stock'] = $result['total_stock'] ?? 0;
        
        // Nombre de produits différents
        $requete = BDD::ConBase()->prepare("SELECT COUNT(*) as nb_produits FROM produits");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['nb_produits'] = $result['nb_produits'] ?? 0;
        
        // Produits en rupture de stock
        $requete = BDD::ConBase()->prepare("SELECT COUNT(*) as produits_rupture FROM produits WHERE quantite = 0");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['produits_rupture'] = $result['produits_rupture'] ?? 0;
        
        // Produits avec stock faible (≤ 5)
        $requete = BDD::ConBase()->prepare("SELECT COUNT(*) as stock_faible FROM produits WHERE quantite > 0 AND quantite <= 5");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['stock_faible'] = $result['stock_faible'] ?? 0;
        
        // Valeur totale du stock (prix d'achat * quantité)
        $requete = BDD::ConBase()->prepare("SELECT SUM(prix_achat * quantite) as valeur_stock FROM produits");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['valeur_stock'] = $result['valeur_stock'] ?? 0;
        
        // Valeur potentielle du stock (prix de vente * quantité)
        $requete = BDD::ConBase()->prepare("SELECT SUM(prix_vente * quantite) as valeur_potentielle FROM produits");
        $requete->execute();
        $result = $requete->fetch(PDO::FETCH_ASSOC);
        $stats['valeur_potentielle'] = $result['valeur_potentielle'] ?? 0;
        
        return $stats;
    }

    public static function getProduitsStockFaible()
    {
        $requete = BDD::ConBase()->prepare("SELECT * FROM produits WHERE quantite <= 5 ORDER BY quantite ASC");
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_OBJ);
    }
}
?>

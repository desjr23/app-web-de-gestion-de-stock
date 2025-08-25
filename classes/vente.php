<?php
require_once 'config/server.php';

class Vente 
{
    public static function insert($produit_id, $client_id, $quantite, $prix_total)
    {
        $requete = BDD::ConBase()->prepare("INSERT INTO ventes(produit_id, client_id, quantite, prix_total, date_vente)
                                            VALUES (:produit_id, :client_id, :quantite, :prix_total, NOW())");
        $requete->bindParam(':produit_id', $produit_id);
        $requete->bindParam(':client_id', $client_id);
        $requete->bindParam(':quantite', $quantite);
        $requete->bindParam(':prix_total', $prix_total);
        $requete->execute();
        
        // Mettre à jour le stock
        $requete_stock = BDD::ConBase()->prepare("UPDATE produits SET quantite = quantite - :quantite WHERE id = :produit_id");
        $requete_stock->bindParam(':quantite', $quantite);
        $requete_stock->bindParam(':produit_id', $produit_id);
        $requete_stock->execute();
        
        echo "<script>alert('Vente enregistrée avec succès');</script>";
    }

    public static function affiche()
    {
        $requete = BDD::ConBase()->prepare("
            SELECT v.*, p.nom as produit_nom, c.nom as client_nom 
            FROM ventes v 
            JOIN produits p ON v.produit_id = p.id 
            JOIN clients c ON v.client_id = c.id 
            ORDER BY v.date_vente DESC
        ");
        $requete->execute();
        $i = 0;
        while($data = $requete->fetch(PDO::FETCH_OBJ))
        {
            $i++;
            echo '
            <tr>
                <td>'.$i.'</td>
                <td>'.$data->produit_nom.'</td>
                <td>'.$data->client_nom.'</td>
                <td>'.$data->quantite.'</td>
                <td>'.number_format($data->prix_total, 2).' FCFA</td>
                <td>'.date('d/m/Y H:i', strtotime($data->date_vente)).'</td>
            </tr>';
        }
    }
}
?>

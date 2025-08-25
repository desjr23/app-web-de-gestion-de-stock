<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Produit.php';
require_once 'classes/Client.php';
require_once 'classes/Vente.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produit_id = $_POST['produit_id'];
    $client_id = $_POST['client_id'];
    $quantite = $_POST['quantite'];
    
    // Récupérer le prix du produit
    $prix_vente = Produit::info($produit_id, 'prix_vente');
    $prix_total = $prix_vente * $quantite;
    
    // Vérifier le stock disponible
    $stock_disponible = Produit::info($produit_id, 'quantite');
    
    if ($quantite <= $stock_disponible) {
        Vente::insert($produit_id, $client_id, $quantite, $prix_total);
        header('Location: ventes.php');
        exit();
    } else {
        $erreur = "Stock insuffisant ! Stock disponible : " . $stock_disponible;
    }
}

// Récupérer tous les produits et clients
$produits = BDD::ConBase()->query("SELECT * FROM produits WHERE quantite > 0")->fetchAll(PDO::FETCH_OBJ);
$clients = Client::affiche();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Vente - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg,rgb(37, 46, 85) 0%, #764ba2 100%);">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-shopping-cart"></i> Nouvelle Vente</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($erreur)): ?>
                            <div class="alert alert-danger"><?php echo $erreur; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="produit_id" class="form-label">Produit</label>
                                    <select class="form-control" id="produit_id" name="produit_id" required>
                                        <option value="">Sélectionner un produit</option>
                                        <?php foreach ($produits as $produit): ?>
                                            <option value="<?php echo $produit->id; ?>" data-prix="<?php echo $produit->prix_vente; ?>" data-stock="<?php echo $produit->quantite; ?>">
                                                <?php echo $produit->nom; ?> - <?php echo number_format($produit->prix_vente, 2); ?>FCFA (Stock: <?php echo $produit->quantite; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="client_id" class="form-label">Client</label>
                                    <select class="form-control" id="client_id" name="client_id" required>
                                        <option value="">Sélectionner un client</option>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?php echo $client->id; ?>">
                                                <?php echo $client->nom; ?> - <?php echo $client->email; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="quantite" class="form-label">Quantité</label>
                                    <input type="number" class="form-control" id="quantite" name="quantite" min="1" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="prix_total" class="form-label">Prix Total (FCFA)</label>
                                    <input type="text" class="form-control" id="prix_total" readonly>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Enregistrer la vente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Formulaire pour ajouter un nouveau client -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-user-plus"></i> Ajouter un nouveau client</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="ajouter_client.php">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="nom" placeholder="Nom du client" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="email" class="form-control" name="email" placeholder="Email">
                                </div>
                                <div class="col-md-2">
                                    <input type="tel" class="form-control" name="telephone" placeholder="Téléphone">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Calculer automatiquement le prix total
        document.getElementById('produit_id').addEventListener('change', calculateTotal);
        document.getElementById('quantite').addEventListener('input', calculateTotal);
        
        function calculateTotal() {
            const produitSelect = document.getElementById('produit_id');
            const quantiteInput = document.getElementById('quantite');
            const prixTotalInput = document.getElementById('prix_total');
            
            if (produitSelect.value && quantiteInput.value) {
                const selectedOption = produitSelect.options[produitSelect.selectedIndex];
                const prix = parseFloat(selectedOption.getAttribute('data-prix'));
                const quantite = parseInt(quantiteInput.value);
                const total = prix * quantite;
                
                prixTotalInput.value = total.toFixed(2) + ' FCFA';
            } else {
                prixTotalInput.value = '';
            }
        }
    </script>
</body>
</html>

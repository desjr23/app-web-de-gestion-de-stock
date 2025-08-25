<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Produit.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix_achat = $_POST['prix_achat'];
    $prix_vente = $_POST['prix_vente'];
    $quantite = $_POST['quantite'];
    
    // Gestion de l'upload d'image
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image = $upload_path;
        }
    }
    
    Produit::update($id, $nom, $description, $prix_achat, $prix_vente, $quantite, $image);
}

// Récupérer les informations du produit
$nom = Produit::info($id, 'nom');
$description = Produit::info($id, 'description');
$prix_achat = Produit::info($id, 'prix_achat');
$prix_vente = Produit::info($id, 'prix_vente');
$quantite = Produit::info($id, 'quantite');
$image_actuelle = Produit::info($id, 'image');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-edit"></i> Modifier le Produit</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom du produit</label>
                                    <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="quantite" class="form-label">Quantité</label>
                                    <input type="number" class="form-control" id="quantite" name="quantite" value="<?php echo $quantite; ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="prix_achat" class="form-label">Prix d'achat (FCFA)</label>
                                    <input type="number" step="0.01" class="form-control" id="prix_achat" name="prix_achat" value="<?php echo $prix_achat; ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="prix_vente" class="form-label">Prix de vente (FCFA)</label>
                                    <input type="number" step="0.01" class="form-control" id="prix_vente" name="prix_vente" value="<?php echo $prix_vente; ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Nouvelle image du produit</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <?php if ($image_actuelle): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">Image actuelle :</small><br>
                                        <img src="<?php echo $image_actuelle; ?>" width="100" height="100" class="img-thumbnail">
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Modifier le produit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

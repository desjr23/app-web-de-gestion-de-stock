<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Produit.php';
require_once 'classes/Vente.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}

$stats = Produit::getStatistiques();
$stats_stock = Produit::getStatistiquesStock();
$produits_stock_faible = Produit::getProduitsStockFaible();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
       
        .sidebar {
           background: linear-gradient(135deg, rgb(37, 46, 85) 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-radius: 8px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .stat-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .alert-stock {
            border-left: 4px solid #dc3545;
        }
        .warning-stock {
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- menu de la barre latérale -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-boxes"></i> Gestion de Stock
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="ajouter_produit.php">
                            <i class="fas fa-plus me-2"></i> Ajouter Produit
                        </a>
                        <a class="nav-link" href="ajouter_vente.php">
                            <i class="fas fa-shopping-cart me-2"></i> Nouvelle Vente
                        </a>
                        <a class="nav-link" href="ventes.php">
                            <i class="fas fa-list me-2"></i> Historique Ventes
                        </a>
                        <a class="nav-link" href="deconnexion.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- menu principale -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Dashboard</h2>
                        <span class="text-muted" style="font-weight: bold; font-size: 24px;">Bienvenue, <?php echo $_SESSION['nom_utilisateur']; ?></span>
                    </div>
                    
                    <!-- Statistiques des Ventes -->
                    <h5 class="mb-3"><i class="fas fa-chart-line"></i> Statistiques des Ventes</h5>
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-primary text-white me-3">
                                        <i class="fas fa-euro-sign"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Total Ventes</h6>
                                        <h4 class="mb-0"><?php echo number_format($stats['total_ventes'], 2); ?> FCFA</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-success text-white me-3">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Profit</h6>
                                        <h4 class="mb-0"><?php echo number_format($stats['profit'], 2); ?> FCFA</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-info text-white me-3">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Revenu</h6>
                                        <h4 class="mb-0"><?php echo number_format($stats['revenu'], 2); ?> FCFA</h4>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-warning text-white me-3">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Commandes</h6>
                                        <h4 class="mb-0"><?php echo $stats['nb_commandes']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Affichage des statistiques du Stock -->
                    <h5 class="mb-3"><i class="fas fa-boxes"></i> Statistiques du Stock</h5>
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-secondary text-white me-3">
                                        <i class="fas fa-cubes"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Total Stock</h6>
                                        <h4 class="mb-0"><?php echo $stats_stock['total_stock']; ?> unités</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                       
                        
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-danger text-white me-3">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Rupture Stock</h6>
                                        <h4 class="mb-0"><?php echo $stats_stock['produits_rupture']; ?> produits</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-warning text-white me-3">
                                        <i class="fas fa-exclamation"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Stock Faible</h6>
                                        <h4 class="mb-0"><?php echo $stats_stock['stock_faible']; ?> produits</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Valeur du Stock -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="card stat-card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stat-icon bg-dark text-white me-3">
                                        <i class="fas fa-coins"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Valeur Stock (Achat)</h6>
                                        <h4 class="mb-0"><?php echo number_format($stats_stock['valeur_stock'], 2); ?> FCFA</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                    
                    <!-- Alertes Stock -->
                    <?php if (count($produits_stock_faible) > 0): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card warning-stock">
                                <div class="card-header bg-warning">
                                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Alertes Stock</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">Produits nécessitant un réapprovisionnement :</p>
                                    <div class="row">
                                        <?php foreach ($produits_stock_faible as $produit): ?>
                                        <div class="col-md-4 mb-2">
                                            <div class="alert <?php echo $produit->quantite == 0 ? 'alert-danger' : 'alert-warning'; ?> mb-1 py-2">
                                                <strong><?php echo $produit->nom; ?></strong><br>
                                                <small>Stock: <?php echo $produit->quantite; ?> unités</small>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!--Table Produits-->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Liste des Produits</h5>
                            <a href="ajouter_produit.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Ajouter Produit
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nom</th>
                                            <th>Description</th>
                                            <th>Prix Achat</th>
                                            <th>Prix Vente</th>
                                            <th>Quantité</th>
                                            <th>Image</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php Produit::affiche(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
require_once 'classes/Utilisateur.php';
require_once 'classes/Vente.php';

if (!Utilisateur::estConnecte()) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Ventes - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg,rgb(37, 46, 85) 0%, #764ba2 100%);;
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- barre laterale -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-boxes"></i> Gestion de Stock
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="ajouter_produit.php">
                            <i class="fas fa-plus me-2"></i> Ajouter Produit
                        </a>
                        <a class="nav-link" href="ajouter_vente.php">
                            <i class="fas fa-shopping-cart me-2"></i> Nouvelle Vente
                        </a>
                        <a class="nav-link active" href="ventes.php">
                            <i class="fas fa-list me-2"></i> Historique Ventes
                        </a>
                        <a class="nav-link" href="deconnexion.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-list"></i> Historique des Ventes</h2>
                        <a href="ajouter_vente.php" class="btn btn-success">
                            <i class="fas fa-plus"></i> Nouvelle Vente
                        </a>
                    </div>
                    
                    <!-- Ventes Table -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Produit</th>
                                            <th>Client</th>
                                            <th>Quantité</th>
                                            <th>Prix Total</th>
                                            <th>Date de Vente</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php Vente::affiche(); ?>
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

<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'ViMind_db');
if ($conn->connect_error) {
    die('Erreur de connexion : ' . $conn->connect_error);
}

// Get statistics
$stats = [];

// Products count
$result = $conn->query("SELECT COUNT(*) as count FROM produits");
$stats['products'] = $result->fetch_assoc()['count'];

// Users count
$result = $conn->query("SELECT COUNT(*) as count FROM utilisateurs");
$stats['users'] = $result->fetch_assoc()['count'];

// Reclamations count
$result = $conn->query("SELECT COUNT(*) as count FROM reclamations");
$stats['reclamations'] = $result->fetch_assoc()['count'];

// Recent products
$result = $conn->query("SELECT * FROM produits ORDER BY date_ajout DESC LIMIT 5");
$recent_products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_products[] = $row;
    }
}

// Recent reclamations
$result = $conn->query("SELECT * FROM reclamations ORDER BY created_at DESC LIMIT 5");
$recent_reclamations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_reclamations[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - VISIONARY MINDS</title>
    <link rel="stylesheet" href="admin-styles.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="sidebar-header">
                <h2>🔧 Admin Panel</h2>
                <p>VISIONARY MINDS</p>
            </div>
            
            <ul class="sidebar-menu">
                <li class="active">
                    <a href="dashboard.php">
                        <span class="icon">📊</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="products.php">
                        <span class="icon">👕</span>
                        Produits
                    </a>
                </li>
                <li>
                    <a href="users.php">
                        <span class="icon">👥</span>
                        Utilisateurs
                    </a>
                </li>
                <li>
                    <a href="reclamations.php">
                        <span class="icon">📝</span>
                        Réclamations
                    </a>
                </li>
                <li>
                    <a href="../index.php" class="btn-secondary" style="color:#b46000;">
                        <span class="icon">🏪</span>
                        Retour à la boutique
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👕</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['products']; ?></h3>
                        <p>Produits</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['users']; ?></h3>
                        <p>Utilisateurs</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['reclamations']; ?></h3>
                        <p>Réclamations</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-grid">
                <!-- Recent Products -->
                <div class="dashboard-card">
                    <h3>📦 Produits Récents</h3>
                    <div class="recent-list">
                        <?php if (empty($recent_products)): ?>
                            <p class="no-data">Aucun produit trouvé</p>
                        <?php else: ?>
                            <?php foreach ($recent_products as $product): ?>
                                <div class="recent-item">
                                    <img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="Product" class="recent-image">
                                    <div class="recent-info">
                                        <h4><?php echo htmlspecialchars($product['nom']); ?></h4>
                                        <p><?php echo htmlspecialchars($product['prix']); ?> MAD</p>
                                        <small><?php echo date('d/m/Y', strtotime($product['date_ajout'])); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="products.php" class="btn-secondary">Voir tous</a>
                    </div>
                </div>

                <!-- Recent Reclamations -->
                <div class="dashboard-card">
                    <h3>📝 Réclamations Récentes</h3>
                    <div class="recent-list">
                        <?php if (empty($recent_reclamations)): ?>
                            <p class="no-data">Aucune réclamation trouvée</p>
                        <?php else: ?>
                            <?php foreach ($recent_reclamations as $reclamation): ?>
                                <div class="recent-item">
                                    <div class="recent-info">
                                        <h4><?php echo htmlspecialchars($reclamation['nom']); ?></h4>
                                        <p><?php echo htmlspecialchars(substr($reclamation['message'], 0, 50)) . '...'; ?></p>
                                        <small><?php echo date('d/m/Y H:i', strtotime($reclamation['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="reclamations.php" class="btn-secondary">Voir toutes</a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Actions Rapides</h3>
                <div class="action-buttons">
                    <a href="products.php?action=add" class="btn-primary">
                        <span class="icon">➕</span>
                        Ajouter un Produit
                    </a>
                    <a href="users.php" class="btn-secondary">
                        <span class="icon">👥</span>
                        Gérer les Utilisateurs
                    </a>
                    <a href="reclamations.php" class="btn-secondary">
                        <span class="icon">📝</span>
                        Voir les Réclamations
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

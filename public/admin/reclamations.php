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

$message = '';
$messageType = '';

// Handle delete reclamation
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM reclamations WHERE id=$id";
    if ($conn->query($sql)) {
        $message = 'Réclamation supprimée avec succès !';
        $messageType = 'success';
    } else {
        $message = 'Erreur lors de la suppression : ' . $conn->error;
        $messageType = 'error';
    }
}

// Get reclamations
$sql = "SELECT * FROM reclamations ORDER BY created_at DESC";
$result = $conn->query($sql);
$reclamations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reclamations[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réclamations - Admin</title>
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
                <li>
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
                <li class="active">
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
                <h1>Gestion des Réclamations</h1>
                <div class="admin-user">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="message message-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Reclamations Table -->
            <div class="data-table">
                <div class="table-header">
                    <h3>Liste des Réclamations (<?php echo count($reclamations); ?>)</h3>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reclamations)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                    Aucune réclamation trouvée
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reclamations as $reclamation): ?>
                                <tr>
                                    <td><?php echo $reclamation['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($reclamation['nom']); ?></strong>
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo htmlspecialchars($reclamation['email']); ?>">
                                            <?php echo htmlspecialchars($reclamation['email']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                            <?php echo htmlspecialchars($reclamation['message']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($reclamation['created_at'])); ?></td>
                                    <td>
                                        <a href="reclamations.php?delete=<?php echo $reclamation['id']; ?>" 
                                           class="btn-danger" style="padding: 5px 10px; font-size: 12px;"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réclamation ?')">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Reclamation Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-content">
                        <h3><?php echo count($reclamations); ?></h3>
                        <p>Total Réclamations</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-content">
                        <h3><?php 
                            $today = date('Y-m-d');
                            $todayReclamations = array_filter($reclamations, function($reclamation) use ($today) {
                                return date('Y-m-d', strtotime($reclamation['created_at'])) === $today;
                            });
                            echo count($todayReclamations);
                        ?></h3>
                        <p>Aujourd'hui</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3><?php 
                            $thisMonth = date('Y-m');
                            $monthReclamations = array_filter($reclamations, function($reclamation) use ($thisMonth) {
                                return date('Y-m', strtotime($reclamation['created_at'])) === $thisMonth;
                            });
                            echo count($monthReclamations);
                        ?></h3>
                        <p>Ce Mois</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

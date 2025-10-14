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

// Handle delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM utilisateurs WHERE id=$id";
    if ($conn->query($sql)) {
        $message = 'Utilisateur supprimé avec succès !';
        $messageType = 'success';
    } else {
        $message = 'Erreur lors de la suppression : ' . $conn->error;
        $messageType = 'error';
    }
}

// Get users
$sql = "SELECT * FROM utilisateurs ORDER BY created_at DESC";
$result = $conn->query($sql);
$users = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Admin</title>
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
                <li class="active">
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
                <h1>Gestion des Utilisateurs</h1>
                <div class="admin-user">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="message message-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Users Table -->
            <div class="data-table">
                <div class="table-header">
                    <h3>Liste des Utilisateurs (<?php echo count($users); ?>)</h3>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                    Aucun utilisateur trouvé
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span style="background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                            <?php echo htmlspecialchars($user['role'] ?? 'Utilisateur'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <a href="users.php?delete=<?php echo $user['id']; ?>" 
                                           class="btn-danger" style="padding: 5px 10px; font-size: 12px;"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- User Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <h3><?php echo count($users); ?></h3>
                        <p>Total Utilisateurs</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-content">
                        <h3><?php 
                            $today = date('Y-m-d');
                            $todayUsers = array_filter($users, function($user) use ($today) {
                                return date('Y-m-d', strtotime($user['created_at'])) === $today;
                            });
                            echo count($todayUsers);
                        ?></h3>
                        <p>Inscrits Aujourd'hui</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3><?php 
                            $thisMonth = date('Y-m');
                            $monthUsers = array_filter($users, function($user) use ($thisMonth) {
                                return date('Y-m', strtotime($user['created_at'])) === $thisMonth;
                            });
                            echo count($monthUsers);
                        ?></h3>
                        <p>Ce Mois</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

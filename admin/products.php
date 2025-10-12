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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $nom = $conn->real_escape_string($_POST['nom']);
        $description = $conn->real_escape_string($_POST['description']);
        $prix = floatval($_POST['prix']);
        $image = $conn->real_escape_string($_POST['image']);
        
        $sql = "INSERT INTO produits (nom, description, prix, image) VALUES ('$nom', '$description', $prix, '$image')";
        if ($conn->query($sql)) {
            $message = 'Produit ajouté avec succès !';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de l\'ajout : ' . $conn->error;
            $messageType = 'error';
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $nom = $conn->real_escape_string($_POST['nom']);
        $description = $conn->real_escape_string($_POST['description']);
        $prix = floatval($_POST['prix']);
        $image = $conn->real_escape_string($_POST['image']);
        
        $sql = "UPDATE produits SET nom='$nom', description='$description', prix=$prix, image='$image' WHERE id=$id";
        if ($conn->query($sql)) {
            $message = 'Produit modifié avec succès !';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la modification : ' . $conn->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM produits WHERE id=$id";
    if ($conn->query($sql)) {
        $message = 'Produit supprimé avec succès !';
        $messageType = 'success';
    } else {
        $message = 'Erreur lors de la suppression : ' . $conn->error;
        $messageType = 'error';
    }
}

// Get products
$sql = "SELECT * FROM produits ORDER BY date_ajout DESC";
$result = $conn->query($sql);
$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Get product for editing
$editProduct = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $sql = "SELECT * FROM produits WHERE id=$id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $editProduct = $result->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits - Admin</title>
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
                <li class="active">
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
                <h1>Gestion des Produits</h1>
                <div class="admin-user">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="message message-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="form-container">
                <h3><?php echo $editProduct ? 'Modifier le Produit' : 'Ajouter un Nouveau Produit'; ?></h3>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editProduct ? 'edit' : 'add'; ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nom">Nom du Produit :</label>
                        <input type="text" id="nom" name="nom" value="<?php echo $editProduct ? htmlspecialchars($editProduct['nom']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description :</label>
                        <textarea id="description" name="description" required><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="prix">Prix (MAD) :</label>
                        <input type="number" id="prix" name="prix" step="0.01" value="<?php echo $editProduct ? $editProduct['prix'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Chemin de l'Image :</label>
                        <input type="text" id="image" name="image" value="<?php echo $editProduct ? htmlspecialchars($editProduct['image']) : ''; ?>" required>
                        <small>Exemple: Men/productmen1.avif, women/productwomen1.avif, kids/productkid1.avif</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <?php echo $editProduct ? 'Modifier' : 'Ajouter'; ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="products.php" class="btn-secondary">Annuler</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Products Table -->
            <div class="data-table">
                <div class="table-header">
                    <h3>Liste des Produits (<?php echo count($products); ?>)</h3>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                    Aucun produit trouvé
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                                             alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($product['nom']); ?></strong>
                                        <br><small><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></small>
                                    </td>
                                    <td><?php echo $product['prix']; ?> MAD</td>
                                    <td><?php echo date('d/m/Y', strtotime($product['date_ajout'])); ?></td>
                                    <td>
                                        <a href="products.php?edit=<?php echo $product['id']; ?>" class="btn-secondary" style="padding: 5px 10px; font-size: 12px;">Modifier</a>
                                        <a href="products.php?delete=<?php echo $product['id']; ?>" 
                                           class="btn-danger" style="padding: 5px 10px; font-size: 12px;"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

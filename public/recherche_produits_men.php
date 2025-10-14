<?php
session_start();
include '../includes/profile_functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISIONARY MINDS - Recherche Hommes</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="women.php">Femmes</a></li>
                <li><a href="men.php">Hommes</a></li>
                <li><a href="kids.php">Enfants</a></li>
                <li><a href="reclamation.php">Réclamation</a></li>
                <?php echo getUserProfileHTML(); ?>
                
            </ul>
        </nav>
    </header>
<?php
// Connexion à la base
$conn = new mysqli('localhost', 'root', '', 'ViMind_db');
if ($conn->connect_error) {
    die('Erreur : ' . $conn->connect_error);
}

$recherche = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
if ($recherche) {
    // Search only in men's products
    $sql = "SELECT * FROM produits WHERE nom LIKE '%$recherche%' AND image LIKE 'Men/%'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<h2 style='text-align:center'>Résultats de la recherche pour \"$recherche\" (Hommes) :</h2><div class='product-grid'>";
        while ($row = $result->fetch_assoc()) {
            $imgFile = !empty($row['image']) ? htmlspecialchars($row['image']) : 'images/default.jpg';
            // Use the image path as stored in database - don't modify it
            $imgPath = $imgFile;
            if (empty($row['image'])) {
                $imgPath = 'images/default.jpg';
            }
            echo "<div class='product-card'>";
            echo "<img src='$imgPath' alt='".htmlspecialchars($row['nom'])."'>";
            echo "<div class='product-title'>".htmlspecialchars($row['nom'])."</div>";
            echo "<div class='product-price'>".htmlspecialchars($row['prix'])." MAD</div>";
            echo "<a class='product-btn' href='#'>Acheter maintenant</a>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<div style='text-align:center'>Aucun produit homme trouvé pour \"$recherche\"…</div>";
    }
} else {
    echo "<div style='text-align:center'>Veuillez entrer un terme de recherche.</div>";
}
$conn->close();
?>
<footer>
        <p>© 2025 VISIONARY MINDS - Tous droits réservés</p>
    </footer>
    <script src="../assets/js/profile.js"></script>
</body>
</html>

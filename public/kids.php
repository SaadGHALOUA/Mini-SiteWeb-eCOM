<?php
session_start();
include '../includes/profile_functions.php';

// kids.php
$conn = new mysqli('localhost', 'root', '', 'ViMind_db');
if ($conn->connect_error) {
    die('Erreur : ' . $conn->connect_error);
}
$sql = "SELECT * FROM produits WHERE image LIKE 'kids/%' ORDER BY id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/styles.css">
  <title>Produits Enfants</title>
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
    <form class="search-bar" action="recherche_produits_kids.php" method="get">
        <input type="text" name="q" placeholder="Rechercher un produit">
        <button type="submit">Rechercher</button>
    </form>
    <div class="container">
    <?php
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        // Display each kid product dynamically!
        echo '<div class="product">';
        echo '  <div class="image-section">';
        echo '    <img src="' . htmlspecialchars($row['image']) . '" class="main-image" alt="Produit">';
        echo '  </div>';
        echo '  <div class="details">';
        echo '    <h2>' . htmlspecialchars($row['nom']) . '</h2>';
        echo '    <p class="price">' . htmlspecialchars($row['prix']) . 'MAD</p>';
        echo '    <a href="#" class="buy-button">Acheter maintenant</a>';
        echo '  </div>';
        echo '</div>';
      }
    } else {
      echo '<div style="text-align:center">Aucun produit enfant trouvé…</div>';
    }
    $conn->close();
    ?>
  </div>
  
  <!-- Shopping Cart Modal -->
  <div id="cartModal" class="cart-modal">
      <div class="cart-content">
          <div class="cart-header">
              <h2>Panier d'achat</h2>
              <span class="close-cart">&times;</span>
          </div>
          <div class="cart-body">
              <div class="product-info">
                  <img id="cartProductImage" src="" alt="Produit">
                  <div class="product-details">
                      <h3 id="cartProductName"></h3>
                      <p id="cartProductPrice"></p>
                      <div class="quantity-selector">
                          <label for="quantity">Quantité:</label>
                          <input type="number" id="quantity" min="1" value="1">
                      </div>
                  </div>
              </div>
              <div class="cart-actions">
                  <button class="btn-secondary" onclick="closeCart()">Annuler</button>
                  <button class="btn-primary" onclick="proceedToCheckout()">Procéder au paiement</button>
              </div>
          </div>
      </div>
  </div>

  <footer>
      <p>© 2025 VISIONARY MINDS - Tous droits réservés</p>
  </footer>
  
  <script src="../assets/js/cart.js"></script>
  <script src="../assets/js/profile.js"></script>
</body>
</html>
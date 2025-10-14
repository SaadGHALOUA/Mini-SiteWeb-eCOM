<?php
session_start();

// Check if user is admin and redirect before any HTML output
if (isset($_SESSION['email'])) {
    $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
    if (!$conn->connect_error) {
        $email = $_SESSION['email'];
        $sql = "SELECT role FROM utilisateurs WHERE email='$email'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userRole = $user['role'] ?? 'user';
             
            if ($userRole === 'admin') {        
               // header('Location: dashboard.php');
               // exit;
            }
        }
        $conn->close();
    }
}

include '../includes/profile_functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISIONARY MINDS</title>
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

    <section class="banner">
        <img class="logo" src="../assets/images/design01.png" alt="logo">
        <h1>VISIONARY MINDS</h1>
        <p><h1>Découvrez les dernières tendances 
            des vêtements pour vous et toute la famille.</h1></p>
    </section>

    <section class="categories">
        <div class="category">
            <a href="women.php"><img src="../assets/images/women.jpg" alt="Femmes"></a>
            <h3>Femmes</h3>
        </div>
        <div class="category">
            <a href="men.php"><img src="../assets/images/man.jpg" alt="Hommes"></a>
            <h3>Hommes</h3>
        </div>
        <div class="category">
         <a href="kids.php"><img src="../assets/images/kid002.jpg" alt="Enfants"></a>
            <h3>Enfants</h3>
        </div>
    </section>

    <footer>
        <p>© 2025 VISIONARY MINDS - Tous droits réservés</p>
    </footer>
    
    <script src="../assets/js/profile.js"></script>
</body>
</html>



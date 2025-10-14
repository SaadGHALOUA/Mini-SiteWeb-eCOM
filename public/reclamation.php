<?php
session_start();
include '../includes/profile_functions.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Connexion à la base XAMPP par défaut
    $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
    if ($conn->connect_error) {
        $message = 'Erreur connexion : ' . htmlspecialchars($conn->connect_error);
        $messageType = 'error';
    } else {
        $nom = isset($_POST['nom']) ? $conn->real_escape_string($_POST['nom']) : '';
        $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
        $message_text = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

        if ($nom && $email && $message_text) {
            $sql = "INSERT INTO reclamations (nom, email, message) VALUES ('$nom', '$email', '$message_text')";
            if ($conn->query($sql)) {
                $message = 'Réclamation envoyée avec succès !';
                $messageType = 'success';
                // Clear form data after successful submission
                $nom = $email = $message_text = '';
            } else {
                $message = 'Erreur SQL : ' . htmlspecialchars($conn->error);
                $messageType = 'error';
            }
        } else {
            $message = 'Tous les champs sont obligatoires.';
            $messageType = 'error';
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISIONARY MINDS - Réclamation</title>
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
    
    <section class="contact">
        <h1>Réclamation</h1>
        
        <?php if ($message): ?>
            <div class="message-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form action="reclamation.php" method="post">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo isset($nom) ? htmlspecialchars($nom) : ''; ?>" required>
            
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            
            <label for="message">Message :</label>
            <textarea id="message" name="message" required><?php echo isset($message_text) ? htmlspecialchars($message_text) : ''; ?></textarea>
            
            <button type="submit">Envoyer</button>
        </form>
    </section>
    
    <footer>
        <p>© 2025 VISIONARY MINDS - Tous droits réservés</p>
    </footer>
    
    <script src="../assets/js/profile.js"></script>
</body>
</html>

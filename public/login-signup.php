<?php
session_start();
include '../includes/profile_functions.php';

// Handle registration
$registration_message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'])) {
    $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
    if ($conn->connect_error) {
        $registration_message = 'Erreur de connexion : ' . htmlspecialchars($conn->connect_error);
        $message_type = 'error';
    } else {
        $nom = isset($_POST['nom']) ? trim($conn->real_escape_string($_POST['nom'])) : '';
        $email = isset($_POST['email']) ? trim($conn->real_escape_string($_POST['email'])) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if ($nom && $email && $password) {
            $sql_check = "SELECT id FROM utilisateurs WHERE email='$email'";
            $res_check = $conn->query($sql_check);
            if ($res_check && $res_check->num_rows > 0) {
                $registration_message = 'Cet email est déjà utilisé.';
                $message_type = 'error';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES ('$nom', '$email', '$hashed')";
                if ($conn->query($sql)) {
                    $registration_message = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
                    $message_type = 'success';
                    // Clear form data after successful registration
                    $_POST = array();
                } else {
                    $registration_message = 'Erreur SQL : ' . htmlspecialchars($conn->error);
                    $message_type = 'error';
                }
            }
        } else {
            $registration_message = 'Tous les champs sont obligatoires.';
            $message_type = 'error';
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>Connexion et inscription</title>
    <style>
        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .password-container input {
            width: 100%;
            padding-right: 40px;
        }
        
        .eye-icon {
            position: absolute;
            right: 10px;
            cursor: pointer;
            font-size: 18px;
            user-select: none;
            z-index: 1;
        }
        
        .eye-icon:hover {
            opacity: 0.7;
        }
        
        .message-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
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
        <hr style="margin:40px 0;">
        <div class="containerlogin">
            <h2 id="form-title">Se connecter</h2>
            
            <!-- Message d'inscription -->
            <?php if ($registration_message): ?>
                <div class="message-<?php echo $message_type; ?>" style="margin: 20px 0; padding: 15px; border-radius: 5px; text-align: center;">
                    <?php echo htmlspecialchars($registration_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Formulaire de connexion -->
            <form id="login-form" action="login.php" method="post">
                <div class="input-group">
                    <label for="email">Email :</label>
                    <input type="email" name="email" id="email" placeholder="Votre email" required>
                </div>
                <div class="input-group">
                    <label for="password">Mot de passe :</label>
                    <div class="password-container">
                        <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
                        <span class="eye-icon" onclick="togglePassword('password')">👁️</span>
                    </div>
                </div>
                <button type="submit" class="login-btn">Se connecter</button>
            </form>

            <!-- Formulaire d'inscription (caché par défaut) -->
            <form id="register-form" action="login-signup.php" method="post" style="display: none;">
                <div class="input-group">
                    <label for="reg_nom">Nom :</label>
                    <input type="text" name="nom" id="reg_nom" placeholder="Votre nom" required>
                </div>
                <div class="input-group">
                    <label for="reg_email">Email :</label>
                    <input type="email" name="email" id="reg_email" placeholder="Votre email" required>
                </div>
                <div class="input-group">
                    <label for="reg_password">Mot de passe :</label>
                    <div class="password-container">
                        <input type="password" name="password" id="reg_password" placeholder="Créer un mot de passe" required>
                        <span class="eye-icon" onclick="togglePassword('reg_password')">👁️</span>
                    </div>
                </div>
                <button type="submit" class="login-btn">S'inscrire</button>
            </form>

            <p id="switch-text">Vous n'avez pas de compte? <a href="#" id="switch-link">Créez-en un maintenant</a></p>
        </div>

        <!-- added by LABJAOUI Mohamed so we can handle login and register Formulaire -->
        <script>
            // Fonction pour basculer entre login et inscription
            document.getElementById('switch-link').addEventListener('click', function(e) {
                e.preventDefault();
                
                const loginForm = document.getElementById('login-form');
                const registerForm = document.getElementById('register-form');
                const formTitle = document.getElementById('form-title');
                const switchText = document.getElementById('switch-text');
                
                if (loginForm.style.display !== 'none') {
                    // Passer à l'inscription
                    loginForm.style.display = 'none';
                    registerForm.style.display = 'block';
                    formTitle.textContent = 'Créer un compte';
                    switchText.innerHTML = 'Vous avez déjà un compte? <a href="#" id="switch-link">Connectez-vous</a>';
                } else {
                    // Passer à la connexion
                    registerForm.style.display = 'none';
                    loginForm.style.display = 'block';
                    formTitle.textContent = 'Se connecter';
                    switchText.innerHTML = 'Vous n\'avez pas de compte? <a href="#" id="switch-link">Créez-en un maintenant</a>';
                }
                
                // Réattacher l'événement au nouveau lien
                document.getElementById('switch-link').addEventListener('click', arguments.callee);
            });

            // Fonction pour basculer la visibilité du mot de passe
            function togglePassword(inputId) {
                const passwordInput = document.getElementById(inputId);
                const eyeIcon = passwordInput.nextElementSibling;
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeIcon.textContent = '🙈';
                } else {
                    passwordInput.type = 'password';
                    eyeIcon.textContent = '👁️';
                }
            }
        </script>
    <footer>
        <p>© 2025 VISIONARY MINDS - Tous droits réservés</p>
    </footer>
    
    <script src="../assets/js/profile.js"></script>
</body>
</html>

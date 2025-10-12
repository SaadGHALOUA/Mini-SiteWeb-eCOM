<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
    if ($conn->connect_error) {
        die('<div class="message-error">Erreur connexion : ' . htmlspecialchars($conn->connect_error) . '</div>');
    }
    
    $nom = isset($_POST['nom']) ? trim($conn->real_escape_string($_POST['nom'])) : '';
    $email = isset($_POST['email']) ? trim($conn->real_escape_string($_POST['email'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($nom && $email && $password) {
        $sql_check = "SELECT id FROM utilisateurs WHERE email='$email'";
        $res_check = $conn->query($sql_check);
        if ($res_check && $res_check->num_rows > 0) {
            echo '<div class="message-error">Cet email est déjà utilisé.<br><a href="login-signup.html" class="btn-retour">Retour</a></div>';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Default role for new users
            $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES ('$nom', '$email', '$hashed', '$role')";
            if ($conn->query($sql)) {
                echo '<div class="message-success">Compte créé avec succès !<br><a href="login-signup.html" class="btn-retour">Retour à la connexion</a></div>';
            } else {
                echo '<div class="message-error">Erreur SQL : ' . htmlspecialchars($conn->error) . '<br><pre>';
                print_r($_POST);
                echo '</pre></div>';
            }
        }
    } else {
        echo '<div class="message-error">Tous les champs sont obligatoires.</div>';
    }
    $conn->close();
} else {
    echo '<div class="message-error">Accès non autorisé.</div>';
}
?>

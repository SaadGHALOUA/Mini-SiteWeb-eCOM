<?php
  
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
    if ($conn->connect_error) {
        die('<div class="message-error">Erreur de connexion : ' . htmlspecialchars($conn->connect_error) . '</div>');
    }

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Sélectionne uniquement l'utilisateur (le hash)
    $sql = "SELECT * FROM utilisateurs WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['email'] = $email;
            
            // Check if user is admin and redirect to admin panel
            $userRole = $user['role'] ?? 'user';
            if ($userRole === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['nom'];
                $_SESSION['admin_email'] = $user['email'];
                header('Location: admin/dashboard.php');
            } else {
                header('Location: public/index.php');
            }
            exit;
        } else {
            echo "<div class='message-error'>Mot de passe incorrect.</div>";
        }
    } else {
        echo "<div class='message-error'>Email inexistant.</div>";
    }
    $conn->close();
}
?>
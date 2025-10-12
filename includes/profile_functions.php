<?php
// Profile functions for user management

function getUserProfileHTML() {
    if (isset($_SESSION['email'])) {
        // Get user info from database
        $conn = new mysqli('localhost', 'root', '', 'ViMind_db');
        if ($conn->connect_error) {
            return getLoginLink();
        }
        
        $email = $_SESSION['email'];
        $sql = "SELECT nom, email, role FROM utilisateurs WHERE email='$email'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userName = htmlspecialchars($user['nom']);
            $userEmail = htmlspecialchars($user['email']);
            $userRole = $user['role'] ?? 'user';
            $initials = getUserInitials($userName);
            
            $conn->close();
            
            return '
            <li class="user-profile" onclick="toggleDropdown()">
                <div class="profile-avatar">
                    ' . $initials . '
                    <div class="online-indicator"></div>
                </div>
                <span class="user-name">' . $userName . '</span>
                <div class="profile-dropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-avatar">' . $initials . '</div>
                        <div class="dropdown-user-info">
                            <h4>' . $userName . '</h4>
                            <p>' . $userEmail . '</p>
                        </div>
                    </div>
                    <ul class="dropdown-menu">
                        <li><a href="#" onclick="handleLogout()" class="logout"><span class="icon">🚪</span> Déconnexion</a></li>
                    </ul>
                </div>
            </li>';
        }
        
        $conn->close();
    }
    
    return getLoginLink();
}

function getLoginLink() {
    return '<li><a href="login-signup.php">Connexion</a></li>';
}

function getUserInitials($name) {
    if (!$name) return 'U';
    
    $words = explode(' ', trim($name));
    if (count($words) >= 2) {
        return strtoupper($words[0][0] . $words[1][0]);
    } else {
        return strtoupper($words[0][0]);
    }
}
?>

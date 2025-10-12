<?php
session_start();

// Destroy admin session
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

// Redirect to home page
header('Location: ../index.php');
exit;
?>

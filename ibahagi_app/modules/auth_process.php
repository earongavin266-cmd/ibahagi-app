<?php
session_start();
require_once '../config/db.php'; 

if (isset($_POST['login_submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        
        // Log the user in
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role']; 
        
        // Redirect to the feed automatically
        header("Location: ../pages/feed.php");
        exit();
    } else {
        header("Location: ../index.php?error=Invalid credentials");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
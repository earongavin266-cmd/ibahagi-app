<?php
session_start();
require_once '../config/db.php';

// Security: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    // 1. Find the post and make sure THIS user actually owns it
    $stmt = $pdo->prepare("SELECT media_url FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
    $post = $stmt->fetch();

    if ($post) {
        // 2. Delete the physical file from your assets/uploads/ folder
        $file_path = '../' . $post['media_url'];
        if (file_exists($file_path)) {
            unlink($file_path); // unlink() is PHP's code for deleting a file
        }

        // 3. Delete the row from the database
        $del_stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $del_stmt->execute([$post_id]);
    }
}

// Send them back to their profile
header("Location: ../pages/profile.php");
exit();
?>
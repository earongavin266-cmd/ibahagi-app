<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['post_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];

// Check if the user already liked this post
$stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
$stmt->execute([$user_id, $post_id]);
$like = $stmt->fetch();

if ($like) {
    // If they already liked it, REMOVE the like (Unlike)
    $pdo->prepare("DELETE FROM likes WHERE id = ?")->execute([$like['id']]);
    $action = 'unliked';
} else {
    // If they haven't liked it, ADD the like
    $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)")->execute([$user_id, $post_id]);
    $action = 'liked';
}

// Get the new total like count for this post
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
$count_stmt->execute([$post_id]);
$new_count = $count_stmt->fetchColumn();

// Return the result to the Javascript
echo json_encode(['status' => 'success', 'action' => $action, 'new_count' => $new_count]);
?>
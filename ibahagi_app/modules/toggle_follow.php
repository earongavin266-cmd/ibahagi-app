<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['profile_id'])) {
    header("Location: ../index.php");
    exit();
}

$follower_id = $_SESSION['user_id'];
$following_id = $_POST['profile_id'];

// Prevent following yourself
if ($follower_id == $following_id) {
    header("Location: ../pages/profile.php");
    exit();
}

// Check if already connected/following
// CHANGED: Replaced "SELECT id" with "SELECT *"
$stmt = $pdo->prepare("SELECT * FROM connections WHERE follower_id = ? AND following_id = ?");
$stmt->execute([$follower_id, $following_id]);
$follow = $stmt->fetch();

if ($follow) {
    // Already following -> Unfollow
    // CHANGED: We delete using the two IDs instead of a primary 'id' column
    $pdo->prepare("DELETE FROM connections WHERE follower_id = ? AND following_id = ?")->execute([$follower_id, $following_id]);
} else {
    // Not following -> Follow
    $pdo->prepare("INSERT INTO connections (follower_id, following_id) VALUES (?, ?)")->execute([$follower_id, $following_id]);
}

// Send them back to the profile they were just looking at
header("Location: ../pages/profile.php?id=" . $following_id);
exit();
?>
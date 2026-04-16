<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$current_user = $_SESSION['user_id'];

// Find all unique users that the current user has sent messages to OR received messages from
$stmt = $pdo->prepare("
    SELECT DISTINCT u.id, u.username, u.full_name, u.profile_pic 
    FROM users u
    JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = ? OR m.receiver_id = ?) 
    AND u.id != ?
");
$stmt->execute([$current_user, $current_user, $current_user]);
$conversations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Messages</title>
    <link rel="stylesheet" href="../assests/css/style.css?v=12">
</head>
<body class="dark-mode-body">

<div class="app-container search-container" style="min-height: 100vh;">
    
    <div class="search-header-section" style="margin-bottom: 20px;">
        <h2 class="search-title">Messages</h2>
    </div>

    <div class="results-container">
        <?php if (empty($conversations)): ?>
            <div style="text-align: center; color: #94a3b8; margin-top: 50px;">
                <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 15px; opacity: 0.5;"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                <p>No messages yet.</p>
                <p style="font-size: 13px;">Search for users to start chatting!</p>
            </div>
        <?php endif; ?>

        <?php foreach ($conversations as $convo): ?>
            <a href="chat_view.php?user_id=<?php echo $convo['id']; ?>" class="user-result-card">
                <img src="../assets/uploads/<?php echo htmlspecialchars($convo['profile_pic'] ?? 'default_avatar.png'); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($convo['username']); ?>&background=2563eb&color=fff&bold=true'" class="user-result-avatar">
                <div>
                    <h3 class="user-result-username"><?php echo htmlspecialchars($convo['username']); ?></h3>
                    <p class="user-result-fullname">Tap to view conversation</p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="floating-nav">
        <a href="feed.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
        <a href="search.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></a>
        <a href="chat.php" class="nav-icon active"><svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></a>
        <a href="profile.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>
    </div>

</div>
</body>
</html>
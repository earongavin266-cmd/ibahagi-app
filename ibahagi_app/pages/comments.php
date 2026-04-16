<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['post_id'])) {
    header("Location: feed.php");
    exit();
}

$post_id = $_GET['post_id'];
$user_id = $_SESSION['user_id'];

// Handle submitting a new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['comment_text']))) {
    $comment_text = trim($_POST['comment_text']);
    $stmt = $pdo->prepare("INSERT INTO comments (user_id, post_id, comment_text) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $post_id, $comment_text]);
    
    // Refresh the page to show the new comment
    header("Location: comments.php?post_id=" . $post_id);
    exit();
}

// Fetch all comments for this post
$stmt = $pdo->prepare("
    SELECT comments.*, users.username, users.profile_pic 
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE comments.post_id = ? 
    ORDER BY comments.created_at ASC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Comments</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dark-mode-body">

<div class="app-container" style="max-width: 414px; margin: 0 auto; height: 100vh; display: flex; flex-direction: column; background-color: #0f172a;">
    
    <div class="edit-header" style="padding: 20px; padding-top: calc(env(safe-area-inset-top) + 20px); border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 0;">
        <a href="feed.php" class="back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        </a>
        <h2 style="font-size: 18px; font-weight: 700;">Comments</h2>
    </div>

    <div style="flex: 1; overflow-y: auto; padding: 20px; padding-bottom: 80px;">
        <?php if (empty($comments)): ?>
            <p style="text-align: center; color: #94a3b8; margin-top: 40px;">No comments yet. Be the first to comment!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div style="display: flex; margin-bottom: 20px;">
                    <img src="../assets/uploads/<?php echo htmlspecialchars($comment['profile_pic'] ?? 'default_avatar.png'); ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 12px;">
                    <div>
                        <div style="font-size: 13px; font-weight: 800; color: #94a3b8; margin-bottom: 4px;">@<?php echo htmlspecialchars($comment['username']); ?></div>
                        <div style="font-size: 15px; color: #ffffff; line-height: 1.4;"><?php echo htmlspecialchars($comment['comment_text']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="padding: 15px 20px; background-color: #1e293b; border-top: 1px solid rgba(255,255,255,0.1); padding-bottom: calc(env(safe-area-inset-bottom) + 15px);">
        <form action="comments.php?post_id=<?php echo $post_id; ?>" method="POST" style="display: flex; align-items: center; margin: 0;">
            <input type="text" name="comment_text" placeholder="Add a comment..." required class="dark-input" style="flex: 1; margin: 0; border: none; background-color: rgba(255,255,255,0.05); padding: 12px 15px; border-radius: 20px;">
            <button type="submit" style="background: none; border: none; color: #2563eb; font-weight: 800; font-size: 15px; margin-left: 15px; cursor: pointer;">Post</button>
        </form>
    </div>

</div>

</body>
</html>
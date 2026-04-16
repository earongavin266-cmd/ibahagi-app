<?php
session_start();
require_once '../config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: feed.php");
    exit();
}

$post_id = $_GET['id'];

// Fetch the post details AND the user who made it
$stmt = $pdo->prepare("SELECT p.*, u.username, u.profile_pic FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: feed.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>View Post</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=15">
</head>
<body class="dark-mode-body">

<div class="app-container" style="max-width: 414px; margin: 0 auto; background-color: #ffffff; min-height: 100vh; display: flex; flex-direction: column; padding: 0;">
    
    <div style="display: flex; align-items: center; padding: 15px 20px; padding-top: calc(env(safe-area-inset-top) + 20px); border-bottom: 1px solid #e5e7eb; background-color: #ffffff; position: sticky; top: 0; z-index: 50;">
        <a href="profile.php?id=<?php echo $post['user_id']; ?>" style="color: #000000; margin-right: 15px;">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        </a>
        <div style="font-weight: 800; font-size: 16px; color: #000000;">Post by @<?php echo htmlspecialchars($post['username']); ?></div>
    </div>

    <div style="width: 100%; background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; max-height: 65vh; overflow: hidden;">
        <?php if ($post['media_type'] === 'video'): ?>
            <video src="../<?php echo htmlspecialchars($post['media_url']); ?>" controls autoplay style="width: 100%; max-height: 65vh; object-fit: contain; outline: none;"></video>
        <?php else: ?>
            <img src="../<?php echo htmlspecialchars($post['media_url']); ?>" alt="Post Image" style="width: 100%; max-height: 65vh; object-fit: contain;">
        <?php endif; ?>
    </div>

    <div style="padding: 20px;">
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
            <img src="../assets/uploads/<?php echo htmlspecialchars($post['profile_pic'] ?? 'default_avatar.png'); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($post['username']); ?>&background=2563eb&color=fff&bold=true'" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 12px; border: 1px solid #e5e7eb;">
            <div style="font-weight: 800; font-size: 16px; color: #000000;">@<?php echo htmlspecialchars($post['username']); ?></div>
        </div>
        
        <?php if (!empty($post['description'])): ?>
            <p style="font-size: 15px; color: #4a4a52; line-height: 1.5; margin-bottom: 12px;">
                <?php echo nl2br(htmlspecialchars($post['description'])); ?>
            </p>
        <?php endif; ?>
        
        <div style="font-size: 12px; color: #94a3b8; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">
            <?php echo date('M d, Y \a\t g:i A', strtotime($post['created_at'])); ?>
        </div>
    </div>

</div>
</body>
</html>
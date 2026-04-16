<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all posts, PLUS the username, profile picture, and ID of the person who posted it
$stmt = $pdo->query("
    SELECT p.*, u.username, u.profile_pic, u.id AS author_id 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>IBAHAGI - Feed</title>
    <link rel="stylesheet" href="../assests/css/style.css?v=15">
</head>
<body class="dark-mode-body">

<div class="video-feed">
    <?php foreach ($posts as $post): ?>
        <div class="post-container">
            
            <?php if ($post['media_type'] === 'video'): ?>
                <video class="video-player" src="../<?php echo htmlspecialchars($post['media_url']); ?>" loop muted playsinline></video>
            <?php else: ?>
                <img class="video-player" src="../<?php echo htmlspecialchars($post['media_url']); ?>" alt="Post">
            <?php endif; ?>
            
            <div class="video-info">
                
                <a href="profile.php?id=<?php echo $post['author_id']; ?>" style="text-decoration: none; color: inherit; display: inline-block; margin-bottom: 8px;">
                    <div style="display: flex; align-items: center;">
                        <img src="../assets/uploads/<?php echo htmlspecialchars($post['profile_pic'] ?? 'default_avatar.png'); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($post['username']); ?>&background=2563eb&color=fff&bold=true'" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; margin-right: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                        <h3 style="margin: 0;">@<?php echo htmlspecialchars($post['username']); ?></h3>
                    </div>
                </a>

                <?php if (!empty($post['description'])): ?>
                    <p><?php echo htmlspecialchars($post['description']); ?></p>
                <?php endif; ?>
            </div>

            <div class="action-sidebar">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                    <span>Like</span>
                </div>
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span>Comment</span>
                </div>
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                    <span>Share</span>
                </div>
            </div>

        </div>
    <?php endforeach; ?>
</div>

<div class="floating-nav">
    <a href="feed.php" class="nav-icon active"><svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
    <a href="search.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></a>
    <a href="chat.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></a>
    <a href="profile.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>
</div>

<script>
    const videos = document.querySelectorAll('video');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.play();
            } else {
                entry.target.pause();
            }
        });
    }, { threshold: 0.6 });
    
    videos.forEach(video => observer.observe(video));
</script>

</body>
</html>
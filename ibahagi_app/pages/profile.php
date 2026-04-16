<?php
session_start();
require_once '../config/db.php';

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// 1. Determine WHOSE profile we are looking at
$is_own_profile = true;
$profile_user_id = $_SESSION['user_id']; 

if (isset($_GET['id']) && $_GET['id'] != $_SESSION['user_id']) {
    $profile_user_id = $_GET['id'];
    $is_own_profile = false;
}

// 2. Fetch User Data
$stmt = $pdo->prepare("SELECT email, username, full_name, profile_pic, role, location, college, messenger_link, youtube_link FROM users WHERE id = ?");
$stmt->execute([$profile_user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: feed.php");
    exit();
}

// 3. Fetch Follower and Following Counts
// Count how many people follow THIS profile
$stmt_followers = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE following_id = ?");
$stmt_followers->execute([$profile_user_id]);
$follower_count = $stmt_followers->fetchColumn() ?: 0;

// Count how many people THIS profile is following
$stmt_following = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE follower_id = ?");
$stmt_following->execute([$profile_user_id]);
$following_count = $stmt_following->fetchColumn() ?: 0;

// 4. Check if the logged-in user is following this profile
$is_following = false;
if (!$is_own_profile) {
    $follow_check = $pdo->prepare("SELECT * FROM connections WHERE follower_id = ? AND following_id = ?");
    $follow_check->execute([$_SESSION['user_id'], $profile_user_id]);
    if ($follow_check->fetch()) {
        $is_following = true;
    }
}

// 5. Fetch Posts for the grid
$stmt_posts = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt_posts->execute([$profile_user_id]);
$posts = $stmt_posts->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>IBAHAGI - Profile</title>
    <link rel="stylesheet" href="../asseSts/css/style.css?v=13">
</head>
<body class="dark-mode-body">

<div class="app-container profile-page">
    
    <?php if ($is_own_profile): ?>
        <a href="settings.php" class="settings-icon-link">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
        </a>
    <?php endif; ?>

    <div class="profile-header-top" style="align-items: flex-start;">
        <img src="../assets/uploads/<?php echo htmlspecialchars($user['profile_pic'] ?? 'default_avatar.png'); ?>" alt="Profile" class="profile-pic" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=2563eb&color=fff&bold=true'">
        
        <div class="profile-info-right">
            <div class="profile-username" style="margin-bottom: 4px;">
                <?php echo htmlspecialchars($user['username']); ?>
            </div>
            
            <div class="profile-role">
                <?php echo htmlspecialchars($user['role'] ?? 'Member'); ?>
            </div>

            <div class="profile-stats">
    <div class="stat-box">
        <span class="stat-number" style="color: #ffffff; font-weight: 800;"><?php echo $follower_count; ?></span>
        <span class="stat-label" style="color: #64748b;">Followers</span>
    </div>
    <div class="stat-box" style="margin-left: 20px;">
        <span class="stat-number" style="color: #ffffff; font-weight: 800;"><?php echo $following_count; ?></span>
        <span class="stat-label" style="color: #64748b;">Following</span>
    </div>
</div>
            
            <div class="profile-actions">
                <?php if ($is_own_profile): ?>
                    <a href="edit_profile.php" class="action-btn btn-grey">edit</a>
                    <a href="upload.php" class="action-btn btn-blue">upload</a>
                <?php else: ?>
                    <form action="../modules/toggle_follow.php" method="POST" style="margin: 0;">
                        <input type="hidden" name="profile_id" value="<?php echo $profile_user_id; ?>">
                        <button type="submit" class="action-btn <?php echo $is_following ? 'btn-grey' : 'btn-blue'; ?>">
                            <?php echo $is_following ? 'unfollow' : 'follow'; ?>
                        </button>
                    </form>
                    <a href="chat_view.php?user_id=<?php echo $profile_user_id; ?>" class="action-btn btn-grey">message</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="personal-details-section">
        <div class="section-heading">PERSONAL DETAILS</div>
        <div class="info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <span class="info-uppercase">
                <?php echo !empty($user['location']) ? htmlspecialchars($user['location']) : '<span class="not-provided">Not provided</span>'; ?>
            </span>
        </div>
        <div class="info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            <span class="info-capitalize">
                <?php echo !empty($user['college']) ? htmlspecialchars($user['college']) : '<span class="not-provided">Not provided</span>'; ?>
            </span>
        </div>
    </div>

    <div class="contact-section">
        <div class="info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            <?php echo htmlspecialchars($user['email']); ?>
        </div>
        <div class="info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
            <?php echo !empty($user['messenger_link']) ? htmlspecialchars($user['messenger_link']) : '<span class="not-provided">Not provided</span>'; ?>
        </div>
        <div class="info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2.5"></rect><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
            <?php echo !empty($user['youtube_link']) ? htmlspecialchars($user['youtube_link']) : '<span class="not-provided">Not provided</span>'; ?>
        </div>
    </div>

    <div class="post-grid">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <p>No skills shared yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="grid-item">
                    
                    <?php if ($is_own_profile): ?>
                       <form id="deleteForm_<?php echo $post['id']; ?>" action="../modules/delete_post.php" method="POST" class="delete-post-form">
                             <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                 <button type="button" class="delete-btn" onclick="openUniqueModal(<?php echo $post['id']; ?>)">
                              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                           </button>
                        </form>
                    <?php endif; ?>

                    <a href="view_post.php?id=<?php echo $post['id']; ?>" style="display: block; width: 100%; height: 100%;">
                        <?php if ($post['media_type'] === 'video'): ?>
                            <div class="grid-video-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg></div>
                            <video src="../<?php echo htmlspecialchars($post['media_url']); ?>#t=0.1" muted preload="metadata" style="width: 100%; height: 100%; object-fit: cover; pointer-events: none;"></video>
                        <?php else: ?>
                            <img src="../<?php echo htmlspecialchars($post['media_url']); ?>" alt="Post" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php endif; ?>
                    </a>
                    
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="floating-nav">
        <a href="feed.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
        <a href="search.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></a>
        <a href="chat.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></a>
        <a href="profile.php" class="nav-icon <?php echo $is_own_profile ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24" fill="<?php echo $is_own_profile ? 'currentColor' : 'none'; ?>" stroke="<?php echo $is_own_profile ? 'none' : 'currentColor'; ?>" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </a>
    </div>

   <div id="deleteModalOverlay" class="custom-modal-overlay">
        <div class="custom-modal" id="deleteModal">
            <span class="modal-icon">🗑️</span>
            <div class="modal-title">Delete Post?</div>
            <div class="modal-text">This action cannot be undone. Your skill post will be removed forever.</div>
            <div class="modal-buttons">
                <button class="modal-btn btn-cancel" onclick="closeUniqueModal()">Cancel</button>
                <button class="modal-btn btn-confirm" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        let currentDeleteFormId = null;

        function openUniqueModal(postId) {
            currentDeleteFormId = 'deleteForm_' + postId;
            const overlay = document.getElementById('deleteModalOverlay');
            const modal = document.getElementById('deleteModal');
            
            overlay.style.display = 'flex';
            setTimeout(() => modal.classList.add('show'), 10);
        }

        function closeUniqueModal() {
            const overlay = document.getElementById('deleteModalOverlay');
            const modal = document.getElementById('deleteModal');
            
            modal.classList.remove('show');
            setTimeout(() => overlay.style.display = 'none', 300);
        }

        // Wait for the button to exist before assigning the click
        window.onload = function() {
            document.getElementById('confirmDeleteBtn').onclick = function() {
                if(currentDeleteFormId) {
                    document.getElementById(currentDeleteFormId).submit();
                }
            };
        };
    </script>
</body>
</html>
</body>
</html>
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch current user data to pre-fill the form
$stmt = $pdo->prepare("SELECT full_name, username, bio, profile_pic FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body class="dark-mode-body">

<div class="app-container" style="max-width: 414px; background-color: #0f172a; min-height: 100vh; margin: 0 auto;">
    
    <div class="edit-container">
        <div class="edit-header">
            <a href="profile.php" class="back-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            </a>
            <h2 style="font-size: 20px; font-weight: 700;">Edit Profile</h2>
        </div>

        <form action="../modules/edit_process.php" method="POST" enctype="multipart/form-data">
            
            <div class="dark-input-group" style="display: flex; flex-direction: column; align-items: center; margin-bottom: 30px;">
                <img id="previewImage" src="../assets/uploads/<?php echo htmlspecialchars($user['profile_pic'] ?? 'default_avatar.png'); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name'] ?? $user['username']); ?>&background=2563eb&color=fff'" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid #2563eb;">
                <label style="cursor: pointer; background-color: rgba(255,255,255,0.1); padding: 8px 16px; border-radius: 20px; color: #fff; font-size: 13px;">
                    Change Photo
                    <input type="file" name="profile_pic" id="profilePicInput" accept="image/*" style="display: none;">
                </label>
            </div>

            <h3 style="color: #60a5fa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Basic Info</h3>
            
            <div class="dark-input-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="dark-input" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
            </div>
            <div class="dark-input-group">
                <label>Username</label>
                <input type="text" name="username" class="dark-input" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="dark-input-group" style="margin-bottom: 30px;">
                <label>Bio</label>
                <textarea name="bio" class="dark-input" placeholder="Tell the community about your skills..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>

            <h3 style="color: #60a5fa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Personal Details</h3>
            
            <div class="dark-input-group">
                <label>City & Province</label>
                <input type="text" name="location" class="dark-input" placeholder="e.g. Kabankalan City, Negros Occidental" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">
            </div>
            <div class="dark-input-group" style="margin-bottom: 30px;">
                <label>School / College</label>
                <input type="text" name="college" class="dark-input" placeholder="e.g. Southland College" value="<?php echo htmlspecialchars($user['college'] ?? ''); ?>">
            </div>

            <h3 style="color: #60a5fa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Contact Links</h3>
            
            <div class="dark-input-group">
                <label>Messenger / Website</label>
                <input type="text" name="messenger_link" class="dark-input" placeholder="e.g. m.me/username" value="<?php echo htmlspecialchars($user['messenger_link'] ?? ''); ?>">
            </div>
            <div class="dark-input-group">
                <label>YouTube Channel</label>
                <input type="text" name="youtube_link" class="dark-input" placeholder="e.g. youtube.com/@username" value="<?php echo htmlspecialchars($user['youtube_link'] ?? ''); ?>">
            </div>

            <button type="submit" class="primary-btn" style="border-radius: 12px; margin-top: 20px;">Save All Changes</button>
        </form>
    </div>

</div>

<script>
    document.getElementById('profilePicInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // Creates a temporary link to the image on their phone/computer to show them
            document.getElementById('previewImage').src = URL.createObjectURL(file);
        }
    });
</script>

</body>
</html>
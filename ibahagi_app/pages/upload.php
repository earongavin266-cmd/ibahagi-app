<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Upload Skill</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body class="dark-mode-body">

<div class="app-container" style="max-width: 414px; margin: 0 auto; padding: 20px; padding-top: 60px;">
    
    <div class="edit-header">
        <a href="profile.php" class="back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        </a>
        <h2 style="font-size: 20px; font-weight: 700;">Share a Skill</h2>
    </div>

    <form action="../modules/upload_process.php" method="POST" enctype="multipart/form-data">
        
        <div class="dark-input-group">
            <label>Select Video (MP4)</label>
            <input type="file" name="media_file" class="dark-input" accept="video/*" required>
        </div>

        <div class="dark-input-group">
            <label>Caption</label>
            <textarea name="caption" class="dark-input" placeholder="Describe what you are doing in this video..." required></textarea>
        </div>

        <button type="submit" class="primary-btn" style="border-radius: 12px; margin-top: 20px;">Post Video</button>
    </form>

</div>

</body>
</html>
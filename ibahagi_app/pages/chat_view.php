<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['user_id'])) {
    header("Location: feed.php");
    exit();
}

$current_user = $_SESSION['user_id'];
$chat_user = $_GET['user_id'];

// Get the details of the person we are chatting with
$stmt = $pdo->prepare("SELECT username, profile_pic FROM users WHERE id = ?");
$stmt->execute([$chat_user]);
$receiver = $stmt->fetch();

if (!$receiver) {
    header("Location: feed.php");
    exit();
}

// Handle sending a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['message']))) {
    $msg = trim($_POST['message']);
    $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)")
        ->execute([$current_user, $chat_user, $msg]);
    header("Location: chat_view.php?user_id=" . $chat_user);
    exit();
}
// NEW: Mark all unread messages from this specific user as "read" now that we opened the chat
$pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?")->execute([$chat_user, $current_user]);

// Fetch conversation history (This is your existing code)
$stmt = $pdo->prepare("
    SELECT * FROM messages 
    WHERE (sender_id = ? AND receiver_id = ?) 
       OR (sender_id = ? AND receiver_id = ?) 
    ORDER BY created_at ASC
");
$stmt->execute([$current_user, $chat_user, $chat_user, $current_user]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Chat with <?php echo htmlspecialchars($receiver['username']); ?></title>
    <link rel="stylesheet" href="../assests/css/style.css">
    <style>
        .chat-area { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px; padding-bottom: 80px; }
        .msg-bubble { max-width: 75%; padding: 12px 16px; border-radius: 20px; font-size: 15px; line-height: 1.4; word-wrap: break-word; }
        .msg-sent { background-color: #2563eb; color: #fff; align-self: flex-end; border-bottom-right-radius: 4px; }
        .msg-received { background-color: #1e293b; color: #fff; align-self: flex-start; border-bottom-left-radius: 4px; border: 1px solid #334155; }
    </style>
</head>
<body class="dark-mode-body">

<div class="app-container" style="max-width: 414px; margin: 0 auto; height: 100vh; display: flex; flex-direction: column; background-color: #0f172a;">
    
    <div style="display: flex; align-items: center; padding: 15px 20px; padding-top: calc(env(safe-area-inset-top) + 20px); border-bottom: 1px solid rgba(255,255,255,0.1); background-color: #0f172a;">
        <a href="profile.php?id=<?php echo $chat_user; ?>" style="color: #fff; margin-right: 15px;">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        </a>
        <img src="../assets/uploads/<?php echo htmlspecialchars($receiver['profile_pic'] ?? 'default_avatar.png'); ?>" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; margin-right: 12px;">
        <div style="font-weight: 800; font-size: 16px; color: #fff;">@<?php echo htmlspecialchars($receiver['username']); ?></div>
    </div>

    <div class="chat-area" id="chatBox">
        <?php if (empty($messages)): ?>
            <p style="text-align: center; color: #94a3b8; font-size: 13px; margin-top: 20px;">Say hi to @<?php echo htmlspecialchars($receiver['username']); ?>!</p>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <?php if ($msg['sender_id'] == $current_user): ?>
                    <div class="msg-bubble msg-sent"><?php echo htmlspecialchars($msg['message_text']); ?></div>
                <?php else: ?>
                    <div class="msg-bubble msg-received"><?php echo htmlspecialchars($msg['message_text']); ?></div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="padding: 15px 20px; background-color: #1e293b; border-top: 1px solid rgba(255,255,255,0.1); padding-bottom: calc(env(safe-area-inset-bottom) + 15px);">
        <form action="chat_view.php?user_id=<?php echo $chat_user; ?>" method="POST" style="display: flex; align-items: center; margin: 0;">
            <input type="text" name="message" placeholder="Message..." required autocomplete="off" style="flex: 1; border: none; background-color: rgba(255,255,255,0.05); padding: 12px 20px; border-radius: 25px; color: #fff; outline: none; font-size: 15px;">
            <button type="submit" style="background: none; border: none; color: #2563eb; font-weight: 800; font-size: 15px; margin-left: 15px; cursor: pointer;">Send</button>
        </form>
    </div>

</div>

<script>
    const chatBox = document.getElementById('chatBox');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>
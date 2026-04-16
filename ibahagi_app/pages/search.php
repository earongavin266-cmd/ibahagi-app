<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$search_results = [];

// If the user typed something in the search bar
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_query = "%" . trim($_GET['q']) . "%";
    
    // Search for usernames or full names that match
    $stmt = $pdo->prepare("SELECT id, username, full_name, profile_pic FROM users WHERE username LIKE ? OR full_name LIKE ? LIMIT 20");
    $stmt->execute([$search_query, $search_query]);
    $search_results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Search Users</title>
    <link rel="stylesheet" href="../assests/css/style.css?v=12">
</head>
<body class="dark-mode-body">

<div class="app-container search-container">
    
    <div class="search-header-section">
        
        <h2 class="search-title">Discover</h2>

        <form action="search.php" method="GET" class="search-form">
            <div class="search-input-wrapper">
                <input type="text" name="q" placeholder="Search usernames..." class="search-input-field" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                <svg class="search-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <button type="submit" style="display: none;">Search</button>
        </form>
        
    </div>

    <div class="results-container">
        <?php if (isset($_GET['q']) && empty($search_results)): ?>
            <p class="no-results-text">No users found matching "<?php echo htmlspecialchars($_GET['q']); ?>"</p>
        <?php endif; ?>

        <?php foreach ($search_results as $result): ?>
            <a href="profile.php?id=<?php echo $result['id']; ?>" class="user-result-card">
                <img src="../assets/uploads/<?php echo htmlspecialchars($result['profile_pic'] ?? 'default_avatar.png'); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($result['username']); ?>&background=2563eb&color=fff&bold=true'" class="user-result-avatar">
                <div>
                    <h3 class="user-result-username"><?php echo htmlspecialchars($result['username']); ?></h3>
                    <p class="user-result-fullname"><?php echo htmlspecialchars($result['full_name']); ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="floating-nav">
        <a href="feed.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
        <a href="search.php" class="nav-icon active"><svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65" stroke="currentColor" stroke-width="2"></line></svg></a>
        <a href="chat.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></a>
        <a href="profile.php" class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>
    </div>

</div>
</body>
</html>
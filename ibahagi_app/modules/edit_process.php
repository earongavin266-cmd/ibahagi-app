<?php
session_start();
require_once '../config/db.php';

// Turn on errors so we can see if the database is complaining!
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Security Check
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Safely grab all the text fields from the edit_profile.php form
$full_name      = trim($_POST['full_name'] ?? '');
$username       = trim($_POST['username'] ?? '');
$bio            = trim($_POST['bio'] ?? '');
$location       = trim($_POST['location'] ?? '');
$college        = trim($_POST['college'] ?? '');
$messenger_link = trim($_POST['messenger_link'] ?? '');
$youtube_link   = trim($_POST['youtube_link'] ?? '');

try {
    // 2. Update all the text details in the database
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, bio = ?, location = ?, college = ?, messenger_link = ?, youtube_link = ? WHERE id = ?");
    $stmt->execute([$full_name, $username, $bio, $location, $college, $messenger_link, $youtube_link, $user_id]);

    // 3. Handle the Profile Picture Upload (Only if they selected a new one)
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        $file_name = $_FILES['profile_pic']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed)) {
            $new_file_name = "profile_" . $user_id . "_" . time() . "." . $file_ext;
            $upload_dir = '../assets/uploads/'; // Notice it is assets, not assests!
            
            // Create folder if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            // Move the file and update the database
            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                $pic_stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $pic_stmt->execute([$new_file_name, $user_id]);
            }
        }
    }

    // 4. Success! Send them back to their newly updated profile
    header("Location: ../pages/profile.php");
    exit();

} catch (PDOException $e) {
    // If the username is already taken
    if ($e->getCode() == 23000) {
        die("<div style='background:#0f172a; color:#fff; padding:30px; font-family:sans-serif; text-align:center; height:100vh;'>
                <h2 style='color:#ef4444;'>Username Taken!</h2>
                <p>The username <b>'$username'</b> is already being used by someone else.</p>
                <a href='../pages/edit_profile.php' style='color:#60a5fa; text-decoration:none;'>Click here to go back and try a different one</a>
             </div>");
    } else {
        // IF THE DATABASE CRASHES, IT WILL PRINT THE ERROR HERE:
        die("<div style='background:#0f172a; color:#fff; padding:30px; font-family:sans-serif; text-align:center; height:100vh;'>
                <h2 style='color:#ef4444;'>Database Error!</h2>
                <p>" . $e->getMessage() . "</p>
                <p style='color:#94a3b8;'>Did you remember to run the SQL command in phpMyAdmin to add the new columns?</p>
             </div>");
    }
}
?>
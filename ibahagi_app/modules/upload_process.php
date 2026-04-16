<?php
session_start();
require_once '../config/db.php';

// Turn on errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$caption = trim($_POST['caption']);

if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['media_file']['tmp_name'];
    $file_name = $_FILES['media_file']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Allow common video formats (and images just in case)
    $allowed = ['mp4', 'mov', 'webm', 'jpg', 'jpeg', 'png'];

    if (in_array($file_ext, $allowed)) {
        // Create a unique file name
        $new_file_name = "post_" . $user_id . "_" . time() . "." . $file_ext;
        $upload_dir = '../assets/uploads/';

        // Create folder if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $upload_path = $upload_dir . $new_file_name;

        // Move the file from temporary storage to the uploads folder
        if (move_uploaded_file($file_tmp, $upload_path)) {
            
            // Check if it's a video or image based on extension
            $media_type = in_array($file_ext, ['mp4', 'mov', 'webm']) ? 'video' : 'image';
            
            // The path we save to the database (relative to index.php)
            $db_media_url = 'assets/uploads/' . $new_file_name;

            // Insert into the database
            $stmt = $pdo->prepare("INSERT INTO posts (user_id, media_url, media_type, caption) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $db_media_url, $media_type, $caption]);

            // Success! Send them to the feed to see their new video!
            header("Location: ../pages/feed.php");
            exit();
        } else {
            die("<h3 style='color:red;'>Upload failed. PHP could not move the file.</h3>");
        }
    } else {
        die("<h3 style='color:red;'>Invalid file format. Please upload an MP4.</h3>");
    }
} else {
    // Error code 1 or 2 usually means the video file is larger than XAMPP's default 2MB limit.
    die("<h3 style='color:red;'>Upload Error Code: " . $_FILES['media_file']['error'] . " (If code is 1, the video is too large for XAMPP. Try a shorter video!)</h3>");
}
?>
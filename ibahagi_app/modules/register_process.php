<?php
// We are returning JSON to the Javascript, so we set the header
header('Content-Type: application/json');
require_once '../config/db.php';

// Read the raw JSON data sent by the Javascript fetch()
$raw_data = file_get_contents("php://input");
$data = json_decode($raw_data, true);

if ($data) {
    $email = $data['email'];
    $fullname = $data['fullname'];
    $username = $data['username'];
    $password = $data['password'];
    $role = $data['role'];

    // Secure the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare the SQL statement. (Note: We are assuming you will add a 'full_name' column to your DB)
        $stmt = $pdo->prepare("INSERT INTO users (email, full_name, username, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$email, $fullname, $username, $password_hash, $role])) {
            // Send success response back to Javascript
            http_response_code(200);
            echo json_encode(["message" => "Account created successfully!"]);
        }
    } catch (PDOException $e) {
        // Handle duplicate emails or usernames
        http_response_code(400);
        if ($e->getCode() == 23000) {
            echo json_encode(["error" => "Email or Username already exists."]);
        } else {
            echo json_encode(["error" => "Database error occurred."]);
        }
    }
} else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid data received."]);
}
?>
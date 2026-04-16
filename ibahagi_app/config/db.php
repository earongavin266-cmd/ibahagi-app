<?php
// Database configuration settings
$host = 'localhost';       // Standard for XAMPP
$dbname = 'ibahagi_db';    // The name of the database we created
$username = 'root';        // Default XAMPP username
$password = '';            // Default XAMPP password is blank

try {
    // Create a new PDO instance (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set PDO error mode to exception so we can catch errors easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Fetch data as associative arrays by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // If the connection fails, stop everything and show the error
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
<?php
// config.php
// Database configuration
$db_host = 'localhost';
$db_user = 'root'; // Default XAMPP user
$db_pass = '';     // Default XAMPP password is empty
$db_name = 'portfolio_db';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // In production, log this instead of outputting
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed'
    ]));
}
?>

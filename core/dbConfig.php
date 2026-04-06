<?php 

// Database credentials
$host = "localhost";
$user = "root";
$password = "";
$dbname = "casapao";
$dsn = "mysql:host={$host};dbname={$dbname}";

try {
// Create a new PDO instance
$pdo = new PDO($dsn, $user, $password);
$pdo->exec("SET time_zone = '+08:00';");
} catch (PDOException $e) {
    // If connection fails, show the error
    die("Connection failed: " . $e->getMessage());
}

?>
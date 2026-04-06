<?php
// Database connection settings
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "concert_db";

$dsn = "mysql:host={$host};dbname={$dbname}";

try {
    // Create the PDO connection
    $pdo = new PDO($dsn, $user, $password);

    // Show errors if something goes wrong
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
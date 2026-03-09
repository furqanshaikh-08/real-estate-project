<?php
$host = 'localhost';
$dbname = 'real_estate_db'; // Ensure this matches your phpMyAdmin database name
$username = 'root';         // Default XAMPP username
$password = '';             // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set error mode to exception to see database errors clearly
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("CRITICAL ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
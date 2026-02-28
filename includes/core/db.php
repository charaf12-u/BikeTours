<?php
// Database connection configuration
$host = 'localhost';
$dbname = 'biketours';
$username = 'root';
$password = 'root'; // Default MAMP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In production, don't show the error message
    // die("Connection failed: " . $e->getMessage());
    $pdo = null;
}
?>
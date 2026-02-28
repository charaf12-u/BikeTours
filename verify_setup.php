<?php
// Robust setup script that handles missing database creation
$host = '127.0.0.1';
$user = 'root';
$pass = 'root'; // MAMP default
$dbname = 'biketours';

echo "<h1>BikeTours System Setup</h1>";

try {
    // 1. Connect to MySQL Server
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✅ Connected to MySQL Server.</p>";

    // 2. Create Database if missing
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color:green'>✅ Database `$dbname` ensured.</p>";

    // 3. Switch to the database
    $pdo->exec("USE `$dbname`;");
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 4. Create contact_submissions table
    $sql1 = "CREATE TABLE IF NOT EXISTS contact_submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql1);
    echo "<p style='color:green'>✅ Table 'contact_submissions' ensured.</p>";

    // 5. Create reservations table
    $sql2 = "CREATE TABLE IF NOT EXISTS reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        bike_id INT,
        user_email VARCHAR(255) NOT NULL,
        user_phone VARCHAR(255) NOT NULL,
        status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql2);
    echo "<p style='color:green'>✅ Table 'reservations' ensured.</p>";

    echo "<hr><p style='font-size: 1.2rem; color: #00dc82;'><b>Everything is ready!</b></p>";
    echo "<p>You can now close this tab and try your forms.</p>";
    echo "<a href='index.php' style='padding: 10px 20px; background: #FF4500; color: white; text-decoration: none; border-radius: 5px;'>Return to Website</a>";

} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Setup Error: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure your MAMP server is running and the MySQL credentials are correct.</p>";
}
?>
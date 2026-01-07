<?php
require_once 'config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
    // Create applications table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            real_name VARCHAR(100) NOT NULL,
            age INT NOT NULL,
            rp_name VARCHAR(100) NOT NULL,
            rp_age INT NOT NULL,
            hrp_experience TEXT NOT NULL,
            rp_experience TEXT NOT NULL,
            discord_username VARCHAR(100) NOT NULL,
            mta_serial VARCHAR(128) NOT NULL,
            motivation TEXT NOT NULL,
            status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
            admin_message TEXT,
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_serial (mta_serial),
            INDEX idx_status (status),
            INDEX idx_discord (discord_username),
            INDEX idx_submitted (submitted_at)
        )
    ");
    
    // Create admin account
    $admin_password = 'admin123'; // Change this immediately!
    $hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);
    
    // Update config with hashed password
    $config_content = file_get_contents('config.php');
    $config_content = str_replace(
        "define('ADMIN_PASSWORD_HASH', '\$2y\$10\$YourHashedPasswordHere');",
        "define('ADMIN_PASSWORD_HASH', '" . $hashed_password . "');",
        $config_content
    );
    file_put_contents('config.php', $config_content);
    
    echo "<h1>Installation Complete!</h1>";
    echo "<p>Database created successfully.</p>";
    echo "<p>Admin login: <strong>admin</strong></p>";
    echo "<p>Admin password: <strong>{$admin_password}</strong> (Change this immediately!)</p>";
    echo "<p>Delete this file (install.php) for security.</p>";
    
} catch (PDOException $e) {
    die("Installation failed: " . $e->getMessage());
}
?>
<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'casablanca_whitelist');
define('DB_USER', 'root');
define('DB_PASS', '');

// Website Configuration
define('SITE_NAME', 'CasaBlanca RolePlay');
define('SITE_URL', 'http://localhost/casablanca-whitelist');
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', '$2y$10$YourHashedPasswordHere'); // Will be updated after installation

// Server Information
define('SERVER_IP', 'mtasa://127.0.0.1:22003');
define('DISCORD_INVITE', 'https://discord.gg/casablancarp');

// Timezone
date_default_timezone_set('UTC');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
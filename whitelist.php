<?php
require_once 'config.php';
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validate and sanitize inputs
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Get and sanitize all inputs
$real_name = sanitizeInput($_POST['real_name']);
$age = intval($_POST['age']);
$rp_name = sanitizeInput($_POST['rp_name']);
$rp_age = intval($_POST['rp_age']);
$hrp_experience = sanitizeInput($_POST['hrp_experience']);
$rp_experience = sanitizeInput($_POST['rp_experience']);
$discord_username = sanitizeInput($_POST['discord_username']);
$mta_serial = sanitizeInput($_POST['mta_serial']);
$motivation = sanitizeInput($_POST['motivation']);

// Validate age
if ($age < 16 || $age > 100) {
    die('Invalid age. You must be at least 16 years old.');
}

if ($rp_age < 18 || $rp_age > 80) {
    die('Invalid RP age. Must be between 18 and 80.');
}

// Validate MTA Serial format (basic validation)
if (strlen($mta_serial) < 10) {
    die('Invalid MTA Serial format.');
}

// Check if serial already exists
$stmt = $pdo->prepare("SELECT id FROM applications WHERE mta_serial = ?");
$stmt->execute([$mta_serial]);
if ($stmt->rowCount() > 0) {
    die('An application with this MTA Serial already exists.');
}

// Insert application
$stmt = $pdo->prepare("
    INSERT INTO applications 
    (real_name, age, rp_name, rp_age, hrp_experience, rp_experience, discord_username, mta_serial, motivation, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
");

try {
    $stmt->execute([
        $real_name, $age, $rp_name, $rp_age, 
        $hrp_experience, $rp_experience, $discord_username, 
        $mta_serial, $motivation
    ]);
    
    $application_id = $pdo->lastInsertId();
    
    // Success page
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Submitted - ' . SITE_NAME . '</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <div class="container">
            <header class="header">
                <div class="logo">
                    <h1><i class="fas fa-city"></i> CasaBlanca RolePlay</h1>
                </div>
                <a href="index.php" class="nav-link">Back to Home</a>
            </header>
            
            <div class="section" style="text-align: center; max-width: 600px; margin: 50px auto;">
                <div style="font-size: 5rem; color: var(--success); margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Application Submitted Successfully!</h2>
                <p style="font-size: 1.2rem; margin: 20px 0;">
                    Thank you for applying to ' . SITE_NAME . '! Your application has been received and is now pending review.
                </p>
                
                <div style="background: rgba(255, 255, 255, 0.05); padding: 20px; border-radius: 10px; margin: 30px 0;">
                    <h3><i class="fas fa-info-circle"></i> Application Details</h3>
                    <p><strong>Application ID:</strong> #' . $application_id . '</p>
                    <p><strong>Discord Username:</strong> ' . htmlspecialchars($discord_username) . '</p>
                    <p><strong>MTA Serial:</strong> ' . substr($mta_serial, 0, 10) . '...</p>
                    <p><strong>Status:</strong> <span style="color: var(--warning);">Pending Review</span></p>
                </div>
                
                <div style="background: rgba(46, 204, 113, 0.1); padding: 20px; border-radius: 10px; margin: 30px 0;">
                    <h3><i class="fas fa-clock"></i> What\'s Next?</h3>
                    <p>Our admin team will review your application within 24-48 hours. You can check your application status using:</p>
                    <ul style="text-align: left; display: inline-block; margin: 15px 0;">
                        <li>Your Discord username: <strong>' . htmlspecialchars($discord_username) . '</strong></li>
                        <li>Your MTA Serial</li>
                    </ul>
                </div>
                
                <div style="margin-top: 30px;">
                    <a href="index.php#check-status" class="check-btn" style="text-decoration: none; display: inline-block;">
                        <i class="fas fa-search"></i> Check Status Later
                    </a>
                    <a href="' . DISCORD_INVITE . '" target="_blank" class="discord-btn" style="text-decoration: none; display: inline-block; margin-left: 10px;">
                        <i class="fab fa-discord"></i> Join Our Discord
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>';
    
} catch (PDOException $e) {
    die('Error submitting application: ' . $e->getMessage());
}
?><?php
require_once 'config.php';
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validate and sanitize inputs
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Get and sanitize all inputs
$real_name = sanitizeInput($_POST['real_name']);
$age = intval($_POST['age']);
$rp_name = sanitizeInput($_POST['rp_name']);
$rp_age = intval($_POST['rp_age']);
$hrp_experience = sanitizeInput($_POST['hrp_experience']);
$rp_experience = sanitizeInput($_POST['rp_experience']);
$discord_username = sanitizeInput($_POST['discord_username']);
$mta_serial = sanitizeInput($_POST['mta_serial']);
$motivation = sanitizeInput($_POST['motivation']);

// Validate age
if ($age < 16 || $age > 100) {
    die('Invalid age. You must be at least 16 years old.');
}

if ($rp_age < 18 || $rp_age > 80) {
    die('Invalid RP age. Must be between 18 and 80.');
}

// Validate MTA Serial format (basic validation)
if (strlen($mta_serial) < 10) {
    die('Invalid MTA Serial format.');
}

// Check if serial already exists
$stmt = $pdo->prepare("SELECT id FROM applications WHERE mta_serial = ?");
$stmt->execute([$mta_serial]);
if ($stmt->rowCount() > 0) {
    die('An application with this MTA Serial already exists.');
}

// Insert application
$stmt = $pdo->prepare("
    INSERT INTO applications 
    (real_name, age, rp_name, rp_age, hrp_experience, rp_experience, discord_username, mta_serial, motivation, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
");

try {
    $stmt->execute([
        $real_name, $age, $rp_name, $rp_age, 
        $hrp_experience, $rp_experience, $discord_username, 
        $mta_serial, $motivation
    ]);
    
    $application_id = $pdo->lastInsertId();
    
    // Success page
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Submitted - ' . SITE_NAME . '</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <div class="container">
            <header class="header">
                <div class="logo">
                    <h1><i class="fas fa-city"></i> CasaBlanca RolePlay</h1>
                </div>
                <a href="index.php" class="nav-link">Back to Home</a>
            </header>
            
            <div class="section" style="text-align: center; max-width: 600px; margin: 50px auto;">
                <div style="font-size: 5rem; color: var(--success); margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Application Submitted Successfully!</h2>
                <p style="font-size: 1.2rem; margin: 20px 0;">
                    Thank you for applying to ' . SITE_NAME . '! Your application has been received and is now pending review.
                </p>
                
                <div style="background: rgba(255, 255, 255, 0.05); padding: 20px; border-radius: 10px; margin: 30px 0;">
                    <h3><i class="fas fa-info-circle"></i> Application Details</h3>
                    <p><strong>Application ID:</strong> #' . $application_id . '</p>
                    <p><strong>Discord Username:</strong> ' . htmlspecialchars($discord_username) . '</p>
                    <p><strong>MTA Serial:</strong> ' . substr($mta_serial, 0, 10) . '...</p>
                    <p><strong>Status:</strong> <span style="color: var(--warning);">Pending Review</span></p>
                </div>
                
                <div style="background: rgba(46, 204, 113, 0.1); padding: 20px; border-radius: 10px; margin: 30px 0;">
                    <h3><i class="fas fa-clock"></i> What\'s Next?</h3>
                    <p>Our admin team will review your application within 24-48 hours. You can check your application status using:</p>
                    <ul style="text-align: left; display: inline-block; margin: 15px 0;">
                        <li>Your Discord username: <strong>' . htmlspecialchars($discord_username) . '</strong></li>
                        <li>Your MTA Serial</li>
                    </ul>
                </div>
                
                <div style="margin-top: 30px;">
                    <a href="index.php#check-status" class="check-btn" style="text-decoration: none; display: inline-block;">
                        <i class="fas fa-search"></i> Check Status Later
                    </a>
                    <a href="' . DISCORD_INVITE . '" target="_blank" class="discord-btn" style="text-decoration: none; display: inline-block; margin-left: 10px;">
                        <i class="fab fa-discord"></i> Join Our Discord
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>';
    
} catch (PDOException $e) {
    die('Error submitting application: ' . $e->getMessage());
}
?>
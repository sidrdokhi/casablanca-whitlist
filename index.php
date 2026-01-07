<?php
require_once 'config.php';
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Whitelist Application</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <h1><i class="fas fa-city"></i> CasaBlanca RolePlay</h1>
                <p>San Andreas Most Immersive RolePlay Experience</p>
            </div>
            <nav class="nav">
                <a href="#apply" class="nav-link active">Apply</a>
                <a href="#check-status" class="nav-link">Check Status</a>
                <a href="#info" class="nav-link">Server Info</a>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <a href="dashboard.php" class="nav-link admin-btn">Admin Panel</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link admin-btn">Admin Login</a>
                <?php endif; ?>
            </nav>
        </header>

        <!-- Server Stats Banner -->
        <div class="stats-banner">
            <div class="stat">
                <i class="fas fa-users"></i>
                <span>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM applications");
                    $total = $stmt->fetch()['total'];
                    echo number_format($total);
                    ?> Applications
                </span>
            </div>
            <div class="stat">
                <i class="fas fa-check-circle"></i>
                <span>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) as accepted FROM applications WHERE status = 'accepted'");
                    $accepted = $stmt->fetch()['accepted'];
                    echo number_format($accepted);
                    ?> Accepted
                </span>
            </div>
            <div class="stat">
                <i class="fas fa-gamepad"></i>
                <span>24/7 Server</span>
            </div>
        </div>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Server Info Section -->
            <section id="info" class="section server-info">
                <h2><i class="fas fa-server"></i> Server Information</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <i class="fas fa-network-wired"></i>
                        <h3>Server IP</h3>
                        <p class="server-ip"><?php echo SERVER_IP; ?></p>
                        <button onclick="copyToClipboard('<?php echo SERVER_IP; ?>')" class="copy-btn">
                            <i class="fas fa-copy"></i> Copy IP
                        </button>
                    </div>
                    <div class="info-card">
                        <i class="fab fa-discord"></i>
                        <h3>Join Our Discord</h3>
                        <p>Get support, meet community, and receive updates</p>
                        <a href="<?php echo DISCORD_INVITE; ?>" target="_blank" class="discord-btn">
                            <i class="fab fa-discord"></i> Join Discord
                        </a>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-book"></i>
                        <h3>RolePlay Rules</h3>
                        <p>Read our rules before applying</p>
                        <button class="rules-btn" onclick="alert('Rules will be displayed here or link to rules page.')">
                            <i class="fas fa-scroll"></i> View Rules
                        </button>
                    </div>
                </div>
            </section>

            <!-- Whitelist Application Form -->
            <section id="apply" class="section application-form">
                <h2><i class="fas fa-edit"></i> Whitelist Application</h2>
                <p class="section-subtitle">Fill out all fields carefully. All applications are reviewed manually.</p>
                
                <form id="whitelistForm" action="whitelist.php" method="POST">
                    <div class="form-grid">
                        <!-- Personal Information -->
                        <div class="form-group">
                            <label for="real_name"><i class="fas fa-user"></i> Real Name *</label>
                            <input type="text" id="real_name" name="real_name" required 
                                   placeholder="Your real first and last name">
                        </div>
                        
                        <div class="form-group">
                            <label for="age"><i class="fas fa-birthday-cake"></i> Age (IRL) *</label>
                            <input type="number" id="age" name="age" required min="16" max="100" 
                                   placeholder="Your real age">
                        </div>
                        
                        <!-- RolePlay Information -->
                        <div class="form-group">
                            <label for="rp_name"><i class="fas fa-mask"></i> RP Name *</label>
                            <input type="text" id="rp_name" name="rp_name" required 
                                   placeholder="Your character's first and last name">
                        </div>
                        
                        <div class="form-group">
                            <label for="rp_age"><i class="fas fa-user-clock"></i> RP Age *</label>
                            <input type="number" id="rp_age" name="rp_age" required min="18" max="80" 
                                   placeholder="Your character's age">
                        </div>
                        
                        <!-- Experience -->
                        <div class="form-group full-width">
                            <label for="hrp_experience"><i class="fas fa-headset"></i> HRP Experience *</label>
                            <textarea id="hrp_experience" name="hrp_experience" required rows="4"
                                      placeholder="Describe your Heavy RolePlay experience..."></textarea>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="rp_experience"><i class="fas fa-theater-masks"></i> RP Experience *</label>
                            <textarea id="rp_experience" name="rp_experience" required rows="4"
                                      placeholder="Describe your general RolePlay experience..."></textarea>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="form-group">
                            <label for="discord_username"><i class="fab fa-discord"></i> Discord Username *</label>
                            <input type="text" id="discord_username" name="discord_username" required 
                                   placeholder="username#1234">
                        </div>
                        
                        <div class="form-group">
                            <label for="mta_serial"><i class="fas fa-fingerprint"></i> MTA Serial *</label>
                            <input type="text" id="mta_serial" name="mta_serial" required 
                                   placeholder="Find with /serial command in MTA">
                            <small class="help-text">Type /serial in MTA to get your serial</small>
                        </div>
                        
                        <!-- Motivation -->
                        <div class="form-group full-width">
                            <label for="motivation"><i class="fas fa-star"></i> Motivation to join CasaBlanca RolePlay *</label>
                            <textarea id="motivation" name="motivation" required rows="4"
                                      placeholder="Why do you want to join our server? What can you contribute?"></textarea>
                        </div>
                    </div>
                    
                    <!-- Terms Agreement -->
                    <div class="terms-agreement">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">
                            I agree to follow all server rules and maintain proper RolePlay standards
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                        <button type="reset" class="reset-btn">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                    </div>
                </form>
            </section>

            <!-- Status Check Section -->
            <section id="check-status" class="section status-check">
                <h2><i class="fas fa-search"></i> Check Application Status</h2>
                <p class="section-subtitle">Enter your Discord username or MTA Serial to check your application status</p>
                
                <form id="statusForm" action="check_status.php" method="GET" class="status-form">
                    <div class="status-input-group">
                        <div class="input-with-icon">
                            <i class="fab fa-discord"></i>
                            <input type="text" name="discord" placeholder="Discord Username">
                        </div>
                        <span class="or-text">OR</span>
                        <div class="input-with-icon">
                            <i class="fas fa-fingerprint"></i>
                            <input type="text" name="serial" placeholder="MTA Serial">
                        </div>
                        <button type="submit" class="check-btn">
                            <i class="fas fa-search"></i> Check Status
                        </button>
                    </div>
                </form>
            </section>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; <?php echo date('Y'); ?> CasaBlanca RolePlay. All rights reserved.</p>
            <p>This server is a fictional MTA:SA RolePlay server. MTA:SA is a registered trademark of Multi Theft Auto.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>
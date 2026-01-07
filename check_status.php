<?php
require_once 'config.php';
require_once 'database.php';

$discord = $_GET['discord'] ?? '';
$serial = $_GET['serial'] ?? '';
$application = null;

if (!empty($discord) || !empty($serial)) {
    $query = "SELECT * FROM applications WHERE ";
    $params = [];
    
    if (!empty($discord) && !empty($serial)) {
        $query .= "(discord_username = ? OR mta_serial = ?)";
        $params[] = $discord;
        $params[] = $serial;
    } elseif (!empty($discord)) {
        $query .= "discord_username = ?";
        $params[] = $discord;
    } else {
        $query .= "mta_serial = ?";
        $params[] = $serial;
    }
    
    $query .= " ORDER BY submitted_at DESC LIMIT 1";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $application = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Application Status - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <h1><i class="fas fa-city"></i> CasaBlanca RolePlay</h1>
                <p>Check Your Whitelist Application Status</p>
            </div>
            <a href="index.php" class="nav-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </header>
        
        <section class="section" style="max-width: 800px; margin: 0 auto;">
            <h2><i class="fas fa-search"></i> Application Status Check</h2>
            
            <!-- Search Form -->
            <form method="GET" class="status-form" style="margin-bottom: 30px;">
                <div class="status-input-group">
                    <div class="input-with-icon">
                        <i class="fab fa-discord"></i>
                        <input type="text" name="discord" value="<?php echo htmlspecialchars($discord); ?>" 
                               placeholder="Discord Username">
                    </div>
                    <span class="or-text">OR</span>
                    <div class="input-with-icon">
                        <i class="fas fa-fingerprint"></i>
                        <input type="text" name="serial" value="<?php echo htmlspecialchars($serial); ?>" 
                               placeholder="MTA Serial">
                    </div>
                    <button type="submit" class="check-btn">
                        <i class="fas fa-search"></i> Check Status
                    </button>
                </div>
            </form>
            
            <!-- Results -->
            <?php if (!empty($discord) || !empty($serial)): ?>
                <?php if ($application): ?>
                    <div class="status-result">
                        <div class="status-header <?php echo $application['status']; ?>">
                            <div class="status-icon">
                                <?php if ($application['status'] === 'accepted'): ?>
                                    <i class="fas fa-check-circle"></i>
                                <?php elseif ($application['status'] === 'rejected'): ?>
                                    <i class="fas fa-times-circle"></i>
                                <?php else: ?>
                                    <i class="fas fa-clock"></i>
                                <?php endif; ?>
                            </div>
                            <div class="status-title">
                                <h3>Application #<?php echo $application['id']; ?> - <?php echo ucfirst($application['status']); ?></h3>
                                <p>Submitted on <?php echo date('F j, Y', strtotime($application['submitted_at'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="status-details">
                            <div class="detail-row">
                                <span class="detail-label">RP Name:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($application['rp_name']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Discord:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($application['discord_username']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">MTA Serial:</span>
                                <span class="detail-value"><code><?php echo substr($application['mta_serial'], 0, 20) . '...'; ?></code></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Current Status:</span>
                                <span class="detail-value status-badge status-<?php echo $application['status']; ?>">
                                    <?php echo ucfirst($application['status']); ?>
                                </span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Last Updated:</span>
                                <span class="detail-value"><?php echo date('F j, Y g:i A', strtotime($application['updated_at'])); ?></span>
                            </div>
                            
                            <?php if (!empty($application['admin_message'])): ?>
                                <div class="admin-message">
                                    <h4><i class="fas fa-comment"></i> Message from Admin:</h4>
                                    <div class="message-content">
                                        <?php echo nl2br(htmlspecialchars($application['admin_message'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($application['status'] === 'accepted'): ?>
                                <div class="next-steps accepted">
                                    <h4><i class="fas fa-check-circle"></i> Next Steps:</h4>
                                    <ol>
                                        <li>Join our Discord server: <a href="<?php echo DISCORD_INVITE; ?>" target="_blank" class="discord-link"><?php echo DISCORD_INVITE; ?></a></li>
                                        <li>Connect to the server using IP: <code><?php echo SERVER_IP; ?></code></li>
                                        <li>Read the server rules in the Discord server</li>
                                        <li>Enjoy your RolePlay experience in CasaBlanca!</li>
                                    </ol>
                                </div>
                            <?php elseif ($application['status'] === 'rejected'): ?>
                                <div class="next-steps rejected">
                                    <h4><i class="fas fa-times-circle"></i> Important:</h4>
                                    <p>Your application has been rejected. Please review the admin message above for details.</p>
                                    <p>You may submit a new application after addressing the issues mentioned.</p>
                                </div>
                            <?php else: ?>
                                <div class="next-steps pending">
                                    <h4><i class="fas fa-clock"></i> Application Status: Under Review</h4>
                                    <p>Your application is currently being reviewed by our admin team. This usually takes 24-48 hours.</p>
                                    <p>Please be patient and check back later for updates.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="no-result">
                        <div class="no-result-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>No Application Found</h3>
                        <p>We couldn't find an application matching your search criteria.</p>
                        <ul>
                            <li>Make sure you entered your Discord username or MTA Serial correctly</li>
                            <li>Check for typos in your Discord username (case sensitive)</li>
                            <li>If you haven't applied yet, <a href="index.php#apply">submit an application</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="search-instructions">
                    <h3><i class="fas fa-info-circle"></i> How to Check Your Status</h3>
                    <p>Enter either your Discord username or MTA Serial to check the status of your application.</p>
                    
                    <div class="instruction-grid">
                        <div class="instruction">
                            <div class="instruction-icon">
                                <i class="fab fa-discord"></i>
                            </div>
                            <h4>Using Discord</h4>
                            <p>Enter your exact Discord username (including the #numbers)</p>
                        </div>
                        
                        <div class="instruction">
                            <div class="instruction-icon">
                                <i class="fas fa-gamepad"></i>
                            </div>
                            <h4>Using MTA Serial</h4>
                            <p>Type <code>/serial</code> in MTA to get your serial number</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        
        <div class="section" style="text-align: center; margin-top: 30px;">
            <h3>Need Help?</h3>
            <p>If you're having issues or have questions about your application, join our Discord server.</p>
            <a href="<?php echo DISCORD_INVITE; ?>" target="_blank" class="discord-btn">
                <i class="fab fa-discord"></i> Join Our Discord for Support
            </a>
        </div>
    </div>
    
    <style>
        .status-result {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .status-header {
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .status-header.accepted {
            background: rgba(46, 204, 113, 0.2);
            border-left: 5px solid var(--success);
        }
        
        .status-header.rejected {
            background: rgba(231, 76, 60, 0.2);
            border-left: 5px solid var(--accent);
        }
        
        .status-header.pending {
            background: rgba(243, 156, 18, 0.2);
            border-left: 5px solid var(--warning);
        }
        
        .status-icon {
            font-size: 3rem;
        }
        
        .status-header.accepted .status-icon {
            color: var(--success);
        }
        
        .status-header.rejected .status-icon {
            color: var(--accent);
        }
        
        .status-header.pending .status-icon {
            color: var(--warning);
        }
        
        .status-title h3 {
            margin: 0 0 5px 0;
            color: var(--light);
        }
        
        .status-title p {
            margin: 0;
            color: var(--gray);
        }
        
        .status-details {
            padding: 25px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .detail-label {
            flex: 0 0 150px;
            font-weight: 600;
            color: var(--gray);
        }
        
        .detail-value {
            flex: 1;
            color: var(--light);
        }
        
        .admin-message {
            margin-top: 30px;
            padding: 20px;
            background: rgba(52, 152, 219, 0.1);
            border-radius: 5px;
            border-left: 4px solid var(--secondary);
        }
        
        .admin-message h4 {
            color: var(--secondary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .message-content {
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 5px;
            line-height: 1.6;
        }
        
        .next-steps {
            margin-top: 30px;
            padding: 25px;
            border-radius: 5px;
        }
        
        .next-steps.accepted {
            background: rgba(46, 204, 113, 0.1);
            border-left: 4px solid var(--success);
        }
        
        .next-steps.rejected {
            background: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--accent);
        }
        
        .next-steps.pending {
            background: rgba(243, 156, 18, 0.1);
            border-left: 4px solid var(--warning);
        }
        
        .next-steps h4 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .next-steps.accepted h4 {
            color: var(--success);
        }
        
        .next-steps.rejected h4 {
            color: var(--accent);
        }
        
        .next-steps.pending h4 {
            color: var(--warning);
        }
        
        .next-steps ol, .next-steps ul {
            margin-left: 20px;
            line-height: 1.8;
        }
        
        .next-steps li {
            margin-bottom: 10px;
        }
        
        .discord-link {
            color: var(--secondary);
            text-decoration: none;
        }
        
        .discord-link:hover {
            text-decoration: underline;
        }
        
        .no-result {
            text-align: center;
            padding: 50px 20px;
        }
        
        .no-result-icon {
            font-size: 4rem;
            color: var(--gray);
            margin-bottom: 20px;
        }
        
        .no-result h3 {
            color: var(--light);
            margin-bottom: 15px;
        }
        
        .no-result ul {
            text-align: left;
            display: inline-block;
            margin: 20px 0;
        }
        
        .no-result li {
            margin-bottom: 10px;
            color: var(--gray);
        }
        
        .search-instructions {
            margin-top: 30px;
        }
        
        .instruction-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .instruction {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
        
        .instruction-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }
        
        .instruction h4 {
            color: var(--light);
            margin-bottom: 10px;
        }
        
        .instruction p {
            color: var(--gray);
            line-height: 1.6;
        }
    </style>
    
    <script src="script.js"></script>
</body>
</html>
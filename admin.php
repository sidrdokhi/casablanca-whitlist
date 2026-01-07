<?php
require_once 'config.php';
require_once 'database.php';

// Security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('HTTP/1.1 403 Forbidden');
    exit('Access denied');
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'view':
        viewApplication();
        break;
    case 'update_status':
        updateStatus();
        break;
    case 'update_message':
        updateMessage();
        break;
    default:
        echo 'Invalid action';
}

function viewApplication() {
    global $pdo;
    
    $appId = intval($_GET['id']);
    
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$appId]);
    $application = $stmt->fetch();
    
    if (!$application) {
        echo '<div class="alert alert-error">Application not found</div>';
        return;
    }
    
    $statusColors = [
        'pending' => 'warning',
        'accepted' => 'success',
        'rejected' => 'error'
    ];
    
    $statusColor = $statusColors[$application['status']];
    
    echo '
    <div class="application-details">
        <div class="detail-group">
            <label>Application ID</label>
            <p>#' . $application['id'] . '</p>
        </div>
        
        <div class="detail-group">
            <label>Status</label>
            <p><span class="status-badge status-' . $application['status'] . '">' . ucfirst($application['status']) . '</span></p>
        </div>
        
        <div class="detail-group">
            <label>Submitted</label>
            <p>' . date('F j, Y g:i A', strtotime($application['submitted_at'])) . '</p>
        </div>
        
        <div class="detail-group">
            <label>Last Updated</label>
            <p>' . date('F j, Y g:i A', strtotime($application['updated_at'])) . '</p>
        </div>
    </div>
    
    <div class="application-details">
        <div class="detail-group">
            <label>Real Name</label>
            <p>' . htmlspecialchars($application['real_name']) . '</p>
        </div>
        
        <div class="detail-group">
            <label>Age (IRL)</label>
            <p>' . $application['age'] . ' years</p>
        </div>
        
        <div class="detail-group">
            <label>RP Name</label>
            <p><strong>' . htmlspecialchars($application['rp_name']) . '</strong></p>
        </div>
        
        <div class="detail-group">
            <label>RP Age</label>
            <p>' . $application['rp_age'] . ' years</p>
        </div>
    </div>
    
    <div class="detail-group full-width">
        <label>Discord Username</label>
        <p><i class="fab fa-discord"></i> ' . htmlspecialchars($application['discord_username']) . '</p>
    </div>
    
    <div class="detail-group full-width">
        <label>MTA Serial</label>
        <p><code>' . htmlspecialchars($application['mta_serial']) . '</code></p>
    </div>
    
    <div class="detail-group full-width">
        <label>HRP Experience</label>
        <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 5px; margin-top: 10px;">
            ' . nl2br(htmlspecialchars($application['hrp_experience'])) . '
        </div>
    </div>
    
    <div class="detail-group full-width">
        <label>RP Experience</label>
        <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 5px; margin-top: 10px;">
            ' . nl2br(htmlspecialchars($application['rp_experience'])) . '
        </div>
    </div>
    
    <div class="detail-group full-width">
        <label>Motivation to Join CasaBlanca RolePlay</label>
        <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 5px; margin-top: 10px;">
            ' . nl2br(htmlspecialchars($application['motivation'])) . '
        </div>
    </div>';
    
    if (!empty($application['admin_message'])) {
        echo '
        <div class="detail-group full-width">
            <label>Admin Message</label>
            <div style="background: rgba(52, 152, 219, 0.1); padding: 15px; border-radius: 5px; margin-top: 10px; border-left: 4px solid var(--secondary);">
                <strong><i class="fas fa-comment"></i> Message to Applicant:</strong><br>
                ' . nl2br(htmlspecialchars($application['admin_message'])) . '
            </div>
        </div>';
    }
}

function updateStatus() {
    global $pdo;
    
    header('Content-Type: application/json');
    
    $appId = intval($_POST['id']);
    $status = $_POST['status'];
    
    if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid status']);
        return;
    }
    
    $stmt = $pdo->prepare("UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?");
    
    try {
        $stmt->execute([$status, $appId]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

function updateMessage() {
    global $pdo;
    
    header('Content-Type: application/json');
    
    $appId = intval($_POST['id']);
    $status = $_POST['status'];
    $admin_message = $_POST['admin_message'];
    
    if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid status']);
        return;
    }
    
    $stmt = $pdo->prepare("UPDATE applications SET status = ?, admin_message = ?, updated_at = NOW() WHERE id = ?");
    
    try {
        $stmt->execute([$status, $admin_message, $appId]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>
<?php
require_once 'config.php';
require_once 'database.php';

// Security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check session timeout (8 hours)
$session_timeout = 8 * 60 * 60; // 8 hours in seconds
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $session_timeout) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$search_query = $_GET['search'] ?? '';

// Build query for applications
$query = "SELECT * FROM applications";
$params = [];
$conditions = [];

if ($status_filter !== 'all') {
    $conditions[] = "status = ?";
    $params[] = $status_filter;
}

if (!empty($search_query)) {
    $conditions[] = "(rp_name LIKE ? OR discord_username LIKE ? OR mta_serial LIKE ?)";
    $search_param = "%{$search_query}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY submitted_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$applications = $stmt->fetchAll();

// Get statistics
$stats = [];

// Total counts
$stmt = $pdo->query("SELECT COUNT(*) as total FROM applications");
$stats['total'] = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as pending FROM applications WHERE status = 'pending'");
$stats['pending'] = $stmt->fetch()['pending'];

$stmt = $pdo->query("SELECT COUNT(*) as accepted FROM applications WHERE status = 'accepted'");
$stats['accepted'] = $stmt->fetch()['accepted'];

$stmt = $pdo->query("SELECT COUNT(*) as rejected FROM applications WHERE status = 'rejected'");
$stats['rejected'] = $stmt->fetch()['rejected'];

// Time-based stats
$stmt = $pdo->query("SELECT COUNT(*) as today FROM applications WHERE DATE(submitted_at) = CURDATE()");
$stats['today'] = $stmt->fetch()['today'];

$stmt = $pdo->query("SELECT COUNT(*) as week FROM applications WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stats['week'] = $stmt->fetch()['week'];

$stmt = $pdo->query("SELECT COUNT(*) as month FROM applications WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stats['month'] = $stmt->fetch()['month'];

// Player stats
$stmt = $pdo->query("SELECT 
    COUNT(DISTINCT discord_username) as unique_discord,
    COUNT(DISTINCT mta_serial) as unique_serial,
    AVG(age) as avg_age,
    COUNT(*) as total_apps,
    SUM(CASE WHEN rp_age BETWEEN 18 AND 25 THEN 1 ELSE 0 END) as age_18_25,
    SUM(CASE WHEN rp_age BETWEEN 26 AND 35 THEN 1 ELSE 0 END) as age_26_35,
    SUM(CASE WHEN rp_age BETWEEN 36 AND 50 THEN 1 ELSE 0 END) as age_36_50,
    SUM(CASE WHEN rp_age > 50 THEN 1 ELSE 0 END) as age_50_plus
    FROM applications");

$player_stats = $stmt->fetch();

// Daily applications for last 7 days
$daily_stats = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM applications WHERE DATE(submitted_at) = ?");
    $stmt->execute([$date]);
    $result = $stmt->fetch();
    $daily_stats[$date] = $result['count'];
}

// Get most common RP age range
$ranges = [
    '18-25' => $player_stats['age_18_25'],
    '26-35' => $player_stats['age_26_35'],
    '36-50' => $player_stats['age_36_50'],
    '50+' => $player_stats['age_50_plus']
];

arsort($ranges);
$most_common_age_range = key($ranges);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Admin Header -->
        <header class="admin-header">
            <div class="logo">
                <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
                <p><?php echo SITE_NAME; ?> - Whitelist Management</p>
            </div>
            <div class="admin-actions">
                <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="index.php" class="btn btn-view"><i class="fas fa-home"></i> Site</a>
                <a href="logout.php" class="btn btn-reject"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>

        <!-- Statistics Overview -->
        <section class="section">
            <h2><i class="fas fa-chart-bar"></i> Statistics Overview</h2>
            
            <!-- Global Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Applications</h3>
                    <div class="stat-number"><?php echo number_format($stats['total']); ?></div>
                    <span class="stat-trend trend-neutral">All Time</span>
                </div>
                
                <div class="stat-card">
                    <h3>Pending Review</h3>
                    <div class="stat-number"><?php echo number_format($stats['pending']); ?></div>
                    <span class="stat-trend trend-up">Needs Action</span>
                </div>
                
                <div class="stat-card">
                    <h3>Accepted</h3>
                    <div class="stat-number"><?php echo number_format($stats['accepted']); ?></div>
                    <span class="stat-trend trend-up"><?php echo $stats['total'] > 0 ? round(($stats['accepted'] / $stats['total']) * 100, 1) : 0; ?>%</span>
                </div>
                
                <div class="stat-card">
                    <h3>Rejected</h3>
                    <div class="stat-number"><?php echo number_format($stats['rejected']); ?></div>
                    <span class="stat-trend trend-down"><?php echo $stats['total'] > 0 ? round(($stats['rejected'] / $stats['total']) * 100, 1) : 0; ?>%</span>
                </div>
            </div>

            <!-- Time-Based Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Today's Applications</h3>
                    <div class="stat-number"><?php echo number_format($stats['today']); ?></div>
                    <span class="stat-trend trend-up">+<?php echo $stats['today']; ?> new</span>
                </div>
                
                <div class="stat-card">
                    <h3>This Week</h3>
                    <div class="stat-number"><?php echo number_format($stats['week']); ?></div>
                    <span class="stat-trend trend-up">Last 7 days</span>
                </div>
                
                <div class="stat-card">
                    <h3>This Month</h3>
                    <div class="stat-number"><?php echo number_format($stats['month']); ?></div>
                    <span class="stat-trend trend-up">Last 30 days</span>
                </div>
                
                <div class="stat-card">
                    <h3>Avg. IRL Age</h3>
                    <div class="stat-number"><?php echo round($player_stats['avg_age'], 1); ?></div>
                    <span class="stat-trend trend-neutral">Years</span>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-container">
                <!-- Pie Chart: Status Distribution -->
                <div class="chart-box">
                    <h3><i class="fas fa-chart-pie"></i> Application Status Distribution</h3>
                    <div class="chart pie-chart" id="statusPieChart">
                        <!-- Pie chart will be generated by JavaScript -->
                    </div>
                </div>

                <!-- Bar Chart: Daily Applications -->
                <div class="chart-box">
                    <h3><i class="fas fa-chart-line"></i> Applications Last 7 Days</h3>
                    <div class="chart bar-chart" id="dailyBarChart">
                        <!-- Bar chart will be generated by JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Player Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Unique Discord Users</h3>
                    <div class="stat-number"><?php echo number_format($player_stats['unique_discord']); ?></div>
                    <span class="stat-trend trend-up">Unique</span>
                </div>
                
                <div class="stat-card">
                    <h3>Unique MTA Serials</h3>
                    <div class="stat-number"><?php echo number_format($player_stats['unique_serial']); ?></div>
                    <span class="stat-trend trend-up">Unique</span>
                </div>
                
                <div class="stat-card">
                    <h3>Common RP Age Range</h3>
                    <div class="stat-number"><?php echo $most_common_age_range; ?></div>
                    <span class="stat-trend trend-neutral">Most Common</span>
                </div>
                
                <div class="stat-card">
                    <h3>Avg. Response Time</h3>
                    <div class="stat-number">24-48h</div>
                    <span class="stat-trend trend-up">Estimated</span>
                </div>
            </div>
        </section>

        <!-- Applications Management -->
        <section class="section">
            <h2><i class="fas fa-tasks"></i> Applications Management</h2>
            
            <!-- Filters and Search -->
            <div class="filter-bar">
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="status"><i class="fas fa-filter"></i> Status Filter:</label>
                        <select id="status" name="status" onchange="this.form.submit()">
                            <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Applications</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="accepted" <?php echo $status_filter === 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="search"><i class="fas fa-search"></i> Search:</label>
                        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search_query); ?>" 
                               placeholder="Search by RP Name, Discord, or Serial">
                        <button type="submit" class="btn btn-view">Search</button>
                        <a href="dashboard.php" class="btn btn-reject">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Applications Table -->
            <div class="table-container">
                <table class="applications-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>RP Name</th>
                            <th>Discord</th>
                            <th>MTA Serial</th>
                            <th>IRL Age / RP Age</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($applications)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 20px; display: block;"></i>
                                    <h3>No applications found</h3>
                                    <p>No applications match your current filters.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($app['rp_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($app['discord_username']); ?></td>
                                    <td><code><?php echo substr($app['mta_serial'], 0, 10) . '...'; ?></code></td>
                                    <td><?php echo $app['age']; ?> / <?php echo $app['rp_age']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($app['submitted_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-view" onclick="viewApplication(<?php echo $app['id']; ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <?php if ($app['status'] === 'pending'): ?>
                                                <button class="btn btn-accept" onclick="updateStatus(<?php echo $app['id']; ?>, 'accepted')">
                                                    <i class="fas fa-check"></i> Accept
                                                </button>
                                                <button class="btn btn-reject" onclick="updateStatus(<?php echo $app['id']; ?>, 'rejected')">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-edit" onclick="editMessage(<?php echo $app['id']; ?>)">
                                                <i class="fas fa-comment"></i> Message
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination (if needed) -->
            <?php if (count($applications) > 0): ?>
                <div class="pagination">
                    <span>Showing <?php echo count($applications); ?> applications</span>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- View Application Modal -->
    <div class="modal" id="viewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Application Details</h3>
                <button class="modal-close" onclick="closeModal('viewModal')">&times;</button>
            </div>
            <div class="modal-body" id="applicationDetails">
                <!-- Application details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-view" onclick="closeModal('viewModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- Edit Message Modal -->
    <div class="modal" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Send Message to Applicant</h3>
                <button class="modal-close" onclick="closeModal('messageModal')">&times;</button>
            </div>
            <form id="messageForm" onsubmit="return sendMessage();">
                <div class="modal-body">
                    <input type="hidden" id="messageAppId">
                    <div class="form-group">
                        <label for="messageStatus">Status:</label>
                        <select id="messageStatus" name="status" required>
                            <option value="accepted">Accept Application</option>
                            <option value="rejected">Reject Application</option>
                            <option value="pending">Keep Pending</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="adminMessage">Message to Applicant:</label>
                        <textarea id="adminMessage" name="admin_message" rows="6" 
                                  placeholder="Write a message to the applicant..."></textarea>
                        <small class="help-text">This message will be shown to the applicant when they check their status.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-reject" onclick="closeModal('messageModal')">Cancel</button>
                    <button type="submit" class="btn btn-accept">Save & Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Status Update Confirmation Modal -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirm Action</h3>
                <button class="modal-close" onclick="closeModal('confirmModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p id="confirmMessage"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-reject" onclick="closeModal('confirmModal')">Cancel</button>
                <button class="btn btn-accept" id="confirmAction">Confirm</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Chart Data
        const statusData = {
            accepted: <?php echo $stats['accepted']; ?>,
            rejected: <?php echo $stats['rejected']; ?>,
            pending: <?php echo $stats['pending']; ?>
        };

        const dailyData = <?php echo json_encode(array_values($daily_stats)); ?>;
        const dailyLabels = <?php echo json_encode(array_keys($daily_stats)); ?>;

        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createPieChart();
            createBarChart();
        });

        // Function to view application details
        function viewApplication(appId) {
            fetch('admin.php?action=view&id=' + appId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('applicationDetails').innerHTML = html;
                    document.getElementById('viewModal').classList.add('active');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load application details');
                });
        }

        // Function to update application status
        function updateStatus(appId, status) {
            const statusText = status === 'accepted' ? 'accept' : 'reject';
            document.getElementById('confirmMessage').innerHTML = 
                `Are you sure you want to ${statusText} application #${appId}?`;
            
            const confirmBtn = document.getElementById('confirmAction');
            confirmBtn.onclick = function() {
                fetch('admin.php?action=update_status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${appId}&status=${status}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status updated successfully!');
                        window.location.reload();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to update status');
                });
                
                closeModal('confirmModal');
            };
            
            document.getElementById('confirmModal').classList.add('active');
        }

        // Function to edit message
        function editMessage(appId) {
            document.getElementById('messageAppId').value = appId;
            document.getElementById('messageModal').classList.add('active');
        }

        // Function to send message
        function sendMessage() {
            const appId = document.getElementById('messageAppId').value;
            const status = document.getElementById('messageStatus').value;
            const message = document.getElementById('adminMessage').value;
            
            fetch('admin.php?action=update_message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${appId}&status=${status}&admin_message=${encodeURIComponent(message)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Message saved and status updated!');
                    window.location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save message');
            });
            
            closeModal('messageModal');
            return false;
        }

        // Function to close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        };
    </script>
</body>
</html>
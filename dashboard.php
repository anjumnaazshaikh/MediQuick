<?php
require_once 'includes/functions.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get dashboard statistics
// $stats = getDashboardStats($db);

// Get recent medicines
$query = "SELECT m.*, u.name as added_by_name 
          FROM medicines m 
          LEFT JOIN users u ON m.added_by = u.user_id 
          ORDER BY m.created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_meds = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent notifications
$query = "SELECT n.*, m.med_name 
          FROM notifications n 
          JOIN medicines m ON n.med_id = m.med_id 
          ORDER BY n.sent_date DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MediQuick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-heartbeat me-2"></i>
                <strong>MediQuick</strong>
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user me-1"></i>
                    <?php echo $_SESSION['name']; ?>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Quick Actions</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="add-medicine.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-plus-circle me-2 text-success"></i>Add Medicine
                            </a>
                            <a href="expiry-tracker.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-clock me-2 text-warning"></i>Expiry Tracker
                            </a>
                            <a href="storage-guide.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-temperature-low me-2 text-info"></i>Storage Guide
                            </a>
                            <a href="xml-export.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-export me-2 text-primary"></i>Export XML
                            </a>
                            <a href="donation-exchange.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-hand-holding-heart me-2 text-danger"></i>Donation Exchange
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistics</h6>
                    </div>
                    <div class="card-body">
                        <div class="stat-item">
                            <span>Total Medicines:</span>
                            <span class="badge bg-primary"><?php echo $stats['total']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span>Safe:</span>
                            <span class="badge bg-success"><?php echo $stats['Safe']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span>Expiring Soon:</span>
                            <span class="badge bg-warning"><?php echo $stats['Expiring Soon']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span>Expired:</span>
                            <span class="badge bg-danger"><?php echo $stats['Expired']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Welcome Message -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Welcome back, <?php echo $_SESSION['name']; ?>! 👋</h4>
                        <p class="card-text">Manage your pharmacy stock efficiently with MediQuick.</p>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Medicine Status</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-bell me-2"></i>Recent Alerts</h6>
                            </div>
                            <div class="card-body">
                                <?php if ($notifications): ?>
                                    <?php foreach($notifications as $notif): ?>
                                        <div class="alert-item mb-3">
                                            <small class="text-muted"><?php echo date('M j, Y g:i A', strtotime($notif['sent_date'])); ?></small>
                                            <p class="mb-0"><?php echo htmlspecialchars($notif['message']); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted text-center">No recent alerts</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Medicines -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="fas fa-pills me-2"></i>Recent Medicines</h6>
                        <a href="expiry-tracker.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_meds): ?>
                            <div class="row">
                                <?php foreach($recent_meds as $med): ?>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="med-item <?php echo $status_info['class']; ?>">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong><?php echo htmlspecialchars($med['med_name']); ?></strong>
                                                    <small class="d-block text-muted">Batch: <?php echo htmlspecialchars($med['batch_no']); ?></small>
                                                    <small class="d-block">Expires: <?php echo date('M j, Y', strtotime($med['exp_date'])); ?></small>
                                                </div>
                                                
                                                    <?php echo $status_info['status']; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center">No medicines added yet. <a href="add-medicine.php">Add your first medicine</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Status Chart
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Safe', 'Expiring Soon', 'Expired'],
                datasets: [{
                    data: [
                        <?php echo $stats['Safe']; ?>,
                        <?php echo $stats['Expiring Soon']; ?>, 
                        <?php echo $stats['Expired']; ?>
                    ],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>
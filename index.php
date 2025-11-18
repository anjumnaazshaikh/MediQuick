<?php
require_once 'includes/functions.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get dashboard statistics
$total_medicines = getTotalMedicines($user_id);
$expiring_soon = getExpiringMedicinesCount($user_id);
$low_stock = getLowStockMedicinesCount($user_id);
$recent_medicines = getRecentMedicines($user_id, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <header class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
            <p>Manage your medicines effectively</p>
        </header>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">💊</div>
                <div class="stat-info">
                    <h3><?php echo $total_medicines; ?></h3>
                    <p>Total Medicines</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-info">
                    <h3><?php echo $expiring_soon; ?></h3>
                    <p>Expiring Soon</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3><?php echo $low_stock; ?></h3>
                    <p>Low Stock</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3>Reports</h3>
                    <p>Generate Reports</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="add-medicine.php" class="btn btn-primary">➕ Add Medicine</a>
                <a href="expiry-tracker.php" class="btn btn-warning">📅 Expiry Tracker</a>
                <a href="donation-exchange.php" class="btn btn-success">🔄 Donation/Exchange</a>
                <a href="storage-guide.php" class="btn btn-info">📚 Storage Guide</a>
            </div>
        </div>

        <!-- Recent Medicines -->
        <div class="recent-medicines">
            <h2>Recent Medicines</h2>
            <?php if (!empty($recent_medicines)): ?>
                <div class="medicines-grid">
                    <?php foreach ($recent_medicines as $medicine): ?>
                        <div class="medicine-card">
                            <h4><?php echo htmlspecialchars($medicine['name']); ?></h4>
                            <p><strong>Quantity:</strong> <?php echo $medicine['quantity']; ?></p>
                            <p><strong>Expiry:</strong> <?php echo formatDate($medicine['expiry_date']); ?></p>
                            <p class="status <?php echo getExpiryStatus($medicine['expiry_date']); ?>">
                                <?php echo getExpiryStatusText($medicine['expiry_date']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-data">No medicines added yet. <a href="add-medicine.php">Add your first medicine</a></p>
            <?php endif; ?>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
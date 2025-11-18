<?php
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$medicines = getMedicines($user_id);

// Filter medicines by expiry status
$expired = [];
$expiring_soon = [];
$safe = [];

foreach ($medicines as $medicine) {
    $status = getExpiryStatus($medicine['expiry_date']);
    
    if ($status === 'danger') {
        $expired[] = $medicine;
    } elseif ($status === 'warning') {
        $expiring_soon[] = $medicine;
    } else {
        $safe[] = $medicine;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Expiry Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h2>📅 Medicine Expiry Tracker</h2>
        
        <!-- Expired Medicines -->
        <?php if (!empty($expired)): ?>
            <div class="expiry-section">
                <h3 style="color: #e74c3c;">⚠️ Expired Medicines</h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Medicine Name</th>
                                <th>Quantity</th>
                                <th>Expiry Date</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expired as $medicine): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                    <td><?php echo $medicine['quantity']; ?></td>
                                    <td><?php echo formatDate($medicine['expiry_date']); ?></td>
                                    <td><?php echo htmlspecialchars($medicine['category']); ?></td>
                                    <td><span class="status danger">Expired</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Expiring Soon -->
        <?php if (!empty($expiring_soon)): ?>
            <div class="expiry-section">
                <h3 style="color: #f39c12;">📅 Expiring Soon (Within 30 days)</h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Medicine Name</th>
                                <th>Quantity</th>
                                <th>Expiry Date</th>
                                <th>Days Left</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expiring_soon as $medicine): 
                                $today = new DateTime();
                                $expiry = new DateTime($medicine['expiry_date']);
                                $interval = $today->diff($expiry);
                                $days_left = $interval->days;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                    <td><?php echo $medicine['quantity']; ?></td>
                                    <td><?php echo formatDate($medicine['expiry_date']); ?></td>
                                    <td><?php echo $days_left; ?> days</td>
                                    <td><?php echo htmlspecialchars($medicine['category']); ?></td>
                                    <td><span class="status warning">Expiring Soon</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Safe Medicines -->
        <?php if (!empty($safe)): ?>
            <div class="expiry-section">
                <h3 style="color: #27ae60;">✅ Safe Medicines</h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Medicine Name</th>
                                <th>Quantity</th>
                                <th>Expiry Date</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($safe as $medicine): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                    <td><?php echo $medicine['quantity']; ?></td>
                                    <td><?php echo formatDate($medicine['expiry_date']); ?></td>
                                    <td><?php echo htmlspecialchars($medicine['category']); ?></td>
                                    <td><span class="status safe">Safe</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (empty($medicines)): ?>
            <div class="no-data">
                <p>No medicines found. <a href="add-medicine.php">Add your first medicine</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
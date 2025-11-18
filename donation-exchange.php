<?php
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicine_name = sanitizeInput($_POST['medicine_name']);
    $quantity = intval($_POST['quantity']);
    $type = sanitizeInput($_POST['type']);
    $description = sanitizeInput($_POST['description']);
    $contact_info = sanitizeInput($_POST['contact_info']);
    
    if (addDonation($user_id, $medicine_name, $quantity, $type, $description, $contact_info)) {
        $success = 'Your ' . $type . ' listing has been created successfully!';
    } else {
        $error = 'Failed to create listing. Please try again.';
    }
}

// Get available donations/exchanges
$available_listings = getDonations($user_id);

// Get user's own listings
$user_listings = getUserDonations($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Donation/Exchange</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h2>🔄 Medicine Donation & Exchange</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Create New Listing -->
        <div class="form-container" style="margin-bottom: 40px;">
            <h3>Create New Listing</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="medicine_name">Medicine Name *</label>
                    <input type="text" id="medicine_name" name="medicine_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="type">Listing Type *</label>
                    <select id="type" name="type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="donation">Donation</option>
                        <option value="exchange">Exchange</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3" 
                              placeholder="Describe the medicine, condition, reason for donation/exchange..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="contact_info">Contact Information *</label>
                    <input type="text" id="contact_info" name="contact_info" class="form-control" 
                           placeholder="Email or phone number" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Create Listing</button>
            </form>
        </div>
        
        <!-- User's Listings -->
        <?php if (!empty($user_listings)): ?>
            <div class="listings-section">
                <h3>Your Listings</h3>
                <div class="medicines-grid">
                    <?php foreach ($user_listings as $listing): ?>
                        <div class="medicine-card">
                            <div class="listing-header">
                                <h4><?php echo htmlspecialchars($listing['medicine_name']); ?></h4>
                                <span class="listing-type <?php echo $listing['type']; ?>">
                                    <?php echo ucfirst($listing['type']); ?>
                                </span>
                            </div>
                            <p><strong>Quantity:</strong> <?php echo $listing['quantity']; ?></p>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($listing['description']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($listing['contact_info']); ?></p>
                            <p><strong>Status:</strong> 
                                <span class="status <?php echo $listing['status'] === 'available' ? 'safe' : 'warning'; ?>">
                                    <?php echo ucfirst($listing['status']); ?>
                                </span>
                            </p>
                            <p class="listing-date">Listed: <?php echo formatDate($listing['created_at']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Available Listings -->
        <div class="listings-section">
            <h3>Available Donations & Exchanges</h3>
            <?php if (!empty($available_listings)): ?>
                <div class="medicines-grid">
                    <?php foreach ($available_listings as $listing): 
                        $user = getUserById($listing['user_id']);
                    ?>
                        <div class="medicine-card">
                            <div class="listing-header">
                                <h4><?php echo htmlspecialchars($listing['medicine_name']); ?></h4>
                                <span class="listing-type <?php echo $listing['type']; ?>">
                                    <?php echo ucfirst($listing['type']); ?>
                                </span>
                            </div>
                            <p><strong>From:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                            <p><strong>Quantity:</strong> <?php echo $listing['quantity']; ?></p>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($listing['description']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($listing['contact_info']); ?></p>
                            <p class="listing-date">Listed: <?php echo formatDate($listing['created_at']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <p>No available donations or exchanges at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
    .listing-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }
    
    .listing-type {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .listing-type.donation {
        background: #d4edda;
        color: #155724;
    }
    
    .listing-type.exchange {
        background: #cce7ff;
        color: #004085;
    }
    
    .listing-date {
        font-size: 0.85rem;
        color: #7f8c8d;
        margin-top: 10px;
    }
    
    .listings-section {
        margin-bottom: 40px;
    }
    
    .listings-section h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }
    </style>
</body>
</html>
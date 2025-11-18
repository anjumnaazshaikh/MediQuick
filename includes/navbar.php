<?php
// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="index.php">💊 MediQuick</a>
        </div>
        
        <?php if ($is_logged_in): ?>
        <div class="nav-menu">
            <a href="index.php" class="nav-link">🏠 Dashboard</a>
            <a href="add-medicine.php" class="nav-link">➕ Add Medicine</a>
            <a href="expiry-tracker.php" class="nav-link">📅 Expiry Tracker</a>
            <a href="donation-exchange.php" class="nav-link">🔄 Donation/Exchange</a>
            <a href="storage-guide.php" class="nav-link">📚 Storage Guide</a>
            <a href="xml-export.php" class="nav-link">📤 Export Data</a>
        </div>
        
        <div class="nav-user">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="nav-link logout">🚪 Logout</a>
        </div>
        <?php else: ?>
        <div class="nav-menu">
            <a href="login.php" class="nav-link">🔐 Login</a>
            <a href="signup.php" class="nav-link">📝 Sign Up</a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<style>
.navbar {
    background: #2c3e50;
    padding: 0 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 70px;
}

.nav-brand a {
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    font-weight: bold;
}

.nav-menu {
    display: flex;
    gap: 20px;
}

.nav-link {
    color: #ecf0f1;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.nav-link:hover {
    background: #34495e;
}

.nav-user {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #ecf0f1;
}

.logout {
    background: #e74c3c;
}

.logout:hover {
    background: #c0392b;
}

@media (max-width: 768px) {
    .nav-container {
        flex-direction: column;
        height: auto;
        padding: 15px 0;
    }
    
    .nav-menu {
        flex-wrap: wrap;
        justify-content: center;
        margin: 15px 0;
    }
    
    .nav-user {
        flex-direction: column;
        gap: 10px;
    }
}
</style>
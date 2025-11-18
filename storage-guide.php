<?php
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Storage Guide</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h2>📚 Medicine Storage Guide</h2>
        
        <div class="storage-guide">
            <div class="guide-section">
                <h3>🌡️ General Storage Guidelines</h3>
                <div class="guide-cards">
                    <div class="guide-card">
                        <h4>Room Temperature</h4>
                        <p>Store between 15°C to 25°C (59°F to 77°F)</p>
                        <ul>
                            <li>Keep away from direct sunlight</li>
                            <li>Avoid heat sources like stoves</li>
                            <li>Store in dry places</li>
                        </ul>
                    </div>
                    
                    <div class="guide-card">
                        <h4>Refrigeration</h4>
                        <p>Store between 2°C to 8°C (36°F to 46°F)</p>
                        <ul>
                            <li>Keep in original packaging</li>
                            <li>Don't freeze unless instructed</li>
                            <li>Use refrigerator, not freezer door</li>
                        </ul>
                    </div>
                    
                    <div class="guide-card">
                        <h4>Freezing</h4>
                        <p>Store below -18°C (0°F)</p>
                        <ul>
                            <li>Only for specific medications</li>
                            <li>Follow manufacturer instructions</li>
                            <li>Thaw properly before use</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="guide-section">
                <h3>⚠️ Common Storage Mistakes</h3>
                <div class="mistakes-list">
                    <div class="mistake-item">
                        <h4>❌ Bathroom Storage</h4>
                        <p>Heat and humidity from showers can degrade medications.</p>
                    </div>
                    
                    <div class="mistake-item">
                        <h4>❌ Car Storage</h4>
                        <p>Temperature extremes in vehicles can damage medicines.</p>
                    </div>
                    
                    <div class="mistake-item">
                        <h4>❌ Direct Sunlight</h4>
                        <p>UV rays can break down active ingredients.</p>
                    </div>
                    
                    <div class="mistake-item">
                        <h4>❌ Improper Containers</h4>
                        <p>Keep medicines in original containers with labels.</p>
                    </div>
                </div>
            </div>
            
            <div class="guide-section">
                <h3>💊 Medicine-Specific Guidelines</h3>
                <div class="medicine-specific">
                    <div class="medicine-type">
                        <h4>Tablets & Capsules</h4>
                        <ul>
                            <li>Store in cool, dry place</li>
                            <li>Keep in original packaging</li>
                            <li>Use desiccant packets if provided</li>
                        </ul>
                    </div>
                    
                    <div class="medicine-type">
                        <h4>Liquids & Syrups</h4>
                        <ul>
                            <li>Shake well before use</li>
                            <li>Check for sedimentation</li>
                            <li>Discard if cloudy or discolored</li>
                        </ul>
                    </div>
                    
                    <div class="medicine-type">
                        <h4>Injections</h4>
                        <ul>
                            <li>Follow refrigeration instructions</li>
                            <li>Check for particulates</li>
                            <li>Use before expiration date</li>
                        </ul>
                    </div>
                    
                    <div class="medicine-type">
                        <h4>Ointments & Creams</h4>
                        <ul>
                            <li>Keep tubes tightly closed</li>
                            <li>Avoid contamination</li>
                            <li>Don't use if separated</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .storage-guide {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .guide-section {
        margin-bottom: 40px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .guide-section h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }
    
    .guide-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .guide-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #3498db;
    }
    
    .guide-card h4 {
        color: #2c3e50;
        margin-bottom: 10px;
    }
    
    .guide-card ul {
        margin-top: 10px;
        padding-left: 20px;
    }
    
    .guide-card li {
        margin-bottom: 5px;
        color: #555;
    }
    
    .mistakes-list {
        display: grid;
        gap: 15px;
    }
    
    .mistake-item {
        background: #fff3cd;
        padding: 15px 20px;
        border-radius: 8px;
        border-left: 4px solid #f39c12;
    }
    
    .mistake-item h4 {
        color: #856404;
        margin-bottom: 5px;
    }
    
    .medicine-specific {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .medicine-type {
        background: #e8f4fd;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #3498db;
    }
    
    .medicine-type h4 {
        color: #2c3e50;
        margin-bottom: 10px;
    }
    
    .medicine-type ul {
        padding-left: 20px;
    }
    
    .medicine-type li {
        margin-bottom: 5px;
        color: #555;
    }
    </style>
</body>
</html>
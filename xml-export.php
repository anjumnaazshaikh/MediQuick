<?php
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['export'])) {
    // Get user's medicines
    $medicines = getMedicines($user_id);
    
    // Create XML
    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;
    
    $root = $xml->createElement('MediQuickExport');
    $xml->appendChild($root);
    
    $userInfo = $xml->createElement('UserInfo');
    $userInfo->appendChild($xml->createElement('Username', $_SESSION['username']));
    $userInfo->appendChild($xml->createElement('ExportDate', date('Y-m-d H:i:s')));
    $root->appendChild($userInfo);
    
    $medicinesNode = $xml->createElement('Medicines');
    foreach ($medicines as $medicine) {
        $medicineNode = $xml->createElement('Medicine');
        
        $medicineNode->appendChild($xml->createElement('Name', $medicine['name']));
        $medicineNode->appendChild($xml->createElement('Description', $medicine['description']));
        $medicineNode->appendChild($xml->createElement('Quantity', $medicine['quantity']));
        $medicineNode->appendChild($xml->createElement('ExpiryDate', $medicine['expiry_date']));
        $medicineNode->appendChild($xml->createElement('Category', $medicine['category']));
        $medicineNode->appendChild($xml->createElement('StorageInstructions', $medicine['storage_instructions']));
        $medicineNode->appendChild($xml->createElement('AddedDate', $medicine['created_at']));
        
        $medicinesNode->appendChild($medicineNode);
    }
    $root->appendChild($medicinesNode);
    
    // Set headers for download
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="mediquick_export_' . date('Y-m-d') . '.xml"');
    
    echo $xml->saveXML();
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQuick - Export Data</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h2>📤 Export Your Medicine Data</h2>
            
            <div class="export-info">
                <p>Export your medicine inventory to XML format for backup or analysis.</p>
                <div class="export-features">
                    <h4>What's included in the export:</h4>
                    <ul>
                        <li>✅ All medicine names and descriptions</li>
                        <li>✅ Current quantities</li>
                        <li>✅ Expiry dates</li>
                        <li>✅ Categories and storage instructions</li>
                        <li>✅ Addition dates</li>
                    </ul>
                </div>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <p><strong>Export Format:</strong> XML (Structured data format)</p>
                </div>
                
                <button type="submit" name="export" class="btn btn-primary">
                    📥 Download XML Export
                </button>
                <a href="index.php" class="btn" style="background: #95a5a6; color: white; margin-left: 10px;">
                    ← Back to Dashboard
                </a>
            </form>
            
            <div class="export-tips">
                <h4>💡 Tips:</h4>
                <ul>
                    <li>Keep regular backups of your medicine data</li>
                    <li>You can import this XML file into spreadsheet applications</li>
                    <li>The export includes all your current medicine information</li>
                </ul>
            </div>
        </div>
    </div>

    <style>
    .export-info {
        background: #e8f4fd;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .export-features {
        margin-top: 15px;
    }
    
    .export-features ul {
        margin-top: 10px;
        padding-left: 20px;
    }
    
    .export-features li {
        margin-bottom: 5px;
        color: #555;
    }
    
    .export-tips {
        margin-top: 30px;
        padding: 20px;
        background: #fff3cd;
        border-radius: 8px;
    }
    
    .export-tips h4 {
        color: #856404;
        margin-bottom: 10px;
    }
    
    .export-tips ul {
        padding-left: 20px;
    }
    
    .export-tips li {
        margin-bottom: 5px;
        color: #856404;
    }
    </style>
</body>
</html>
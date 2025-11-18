<?php
session_start();

// File paths for data storage
define('USERS_FILE', 'data/users.json');
define('MEDICINES_FILE', 'data/medicines.json');
define('DONATIONS_FILE', 'data/donations.json');

// Initialize data directories and files
function initializeDataFiles() {
    if (!file_exists('data')) {
        mkdir('data', 0777, true);
    }
    
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([]));
    }
    
    if (!file_exists(MEDICINES_FILE)) {
        file_put_contents(MEDICINES_FILE, json_encode([]));
    }
    
    if (!file_exists(DONATIONS_FILE)) {
        file_put_contents(DONATIONS_FILE, json_encode([]));
    }
}

// Read data from JSON file
function readData($file) {
    if (!file_exists($file)) {
        return [];
    }
    $data = file_get_contents($file);
    return json_decode($data, true) ?: [];
}

// Write data to JSON file
function writeData($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// User authentication functions
function registerUser($username, $email, $password) {
    $users = readData(USERS_FILE);
    
    // Check if user already exists
    foreach ($users as $user) {
        if ($user['username'] === $username || $user['email'] === $email) {
            return false;
        }
    }
    
    // Add new user
    $users[] = [
        'id' => uniqid(),
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return writeData(USERS_FILE, $users);
}

function loginUser($username, $password) {
    $users = readData(USERS_FILE);
    
    foreach ($users as $user) {
        if (($user['username'] === $username || $user['email'] === $username) && 
            password_verify($password, $user['password'])) {
            return $user;
        }
    }
    
    return false;
}

function getUserById($user_id) {
    $users = readData(USERS_FILE);
    
    foreach ($users as $user) {
        if ($user['id'] === $user_id) {
            return $user;
        }
    }
    
    return null;
}

// Medicine management functions
function addMedicine($user_id, $name, $description, $quantity, $expiry_date, $category, $storage_instructions) {
    $medicines = readData(MEDICINES_FILE);
    
    $medicines[] = [
        'id' => uniqid(),
        'user_id' => $user_id,
        'name' => $name,
        'description' => $description,
        'quantity' => $quantity,
        'expiry_date' => $expiry_date,
        'category' => $category,
        'storage_instructions' => $storage_instructions,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return writeData(MEDICINES_FILE, $medicines);
}

function getMedicines($user_id) {
    $medicines = readData(MEDICINES_FILE);
    
    return array_filter($medicines, function($medicine) use ($user_id) {
        return $medicine['user_id'] === $user_id;
    });
}

function getTotalMedicines($user_id) {
    return count(getMedicines($user_id));
}

function getExpiringMedicinesCount($user_id) {
    $medicines = getMedicines($user_id);
    $count = 0;
    
    foreach ($medicines as $medicine) {
        if (getExpiryStatus($medicine['expiry_date']) === 'danger') {
            $count++;
        }
    }
    
    return $count;
}

function getLowStockMedicinesCount($user_id) {
    $medicines = getMedicines($user_id);
    $count = 0;
    
    foreach ($medicines as $medicine) {
        if ($medicine['quantity'] <= 5) {
            $count++;
        }
    }
    
    return $count;
}

function getRecentMedicines($user_id, $limit = 5) {
    $medicines = getMedicines($user_id);
    
    // Sort by creation date descending
    usort($medicines, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    return array_slice($medicines, 0, $limit);
}

// Expiry tracking functions
function getExpiryStatus($expiry_date) {
    $today = new DateTime();
    $expiry = new DateTime($expiry_date);
    $interval = $today->diff($expiry);
    $days = $interval->days;
    
    if ($interval->invert) {
        return 'danger'; // Expired
    } elseif ($days <= 7) {
        return 'danger'; // Expiring in 7 days
    } elseif ($days <= 30) {
        return 'warning'; // Expiring in 30 days
    } else {
        return 'safe'; // Safe
    }
}

function getExpiryStatusText($expiry_date) {
    $today = new DateTime();
    $expiry = new DateTime($expiry_date);
    $interval = $today->diff($expiry);
    $days = $interval->days;
    
    if ($interval->invert) {
        return 'Expired';
    } elseif ($days <= 7) {
        return 'Expiring Soon';
    } elseif ($days <= 30) {
        return 'Expiring in ' . $days . ' days';
    } else {
        return 'Safe';
    }
}

// Donation/Exchange functions
function addDonation($user_id, $medicine_name, $quantity, $type, $description, $contact_info) {
    $donations = readData(DONATIONS_FILE);
    
    $donations[] = [
        'id' => uniqid(),
        'user_id' => $user_id,
        'medicine_name' => $medicine_name,
        'quantity' => $quantity,
        'type' => $type,
        'description' => $description,
        'contact_info' => $contact_info,
        'status' => 'available',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return writeData(DONATIONS_FILE, $donations);
}

function getDonations($exclude_user_id = null) {
    $donations = readData(DONATIONS_FILE);
    
    if ($exclude_user_id) {
        return array_filter($donations, function($donation) use ($exclude_user_id) {
            return $donation['user_id'] !== $exclude_user_id && $donation['status'] === 'available';
        });
    }
    
    return $donations;
}

function getUserDonations($user_id) {
    $donations = readData(DONATIONS_FILE);
    
    return array_filter($donations, function($donation) use ($user_id) {
        return $donation['user_id'] === $user_id;
    });
}

// Utility functions
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Initialize data files
initializeDataFiles();
?>
<?php
// Database Configuration
// CCM - Construction Contracts Management
// Copyright: Anacleto Melo

// SQLite Database (file-based, no MySQL server required)
$dbFile = __DIR__ . '/../database/contractmanagement.db';

// Create database directory if it doesn't exist
$dbDir = dirname($dbFile);
if (!file_exists($dbDir)) {
    mkdir($dbDir, 0755, true);
}

try {
    $pdo = new PDO("sqlite:" . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Enable foreign keys
    $pdo->exec("PRAGMA foreign_keys = ON;");
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include language system
require_once __DIR__ . '/lang.php';

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check user permissions
function hasPermission($permission) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userType = $_SESSION['user_type'];
    
    // Define permissions based on user type
    $permissions = [
        'Admin' => ['all'],
        'ProjectManager' => ['sites', 'contracts', 'contractors', 'projects'],
        'Supervisor' => ['fames', 'interinpayments', 'rfi', 'additionalworks', 'timeextensions'],
        'Employer' => ['read'],
        'SiteEngineer' => ['fames', 'interinpayments', 'rfi', 'additionalworks', 'timeextensions', 'approvals', 'nonconformities', 'orders', 'requestinformations']
    ];
    
    if (isset($permissions[$userType])) {
        return in_array('all', $permissions[$userType]) || in_array($permission, $permissions[$userType]);
    }
    
    return false;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Upload file helper
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }
    
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Check file extension
    if (!in_array($fileExt, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    // Check file size (max 10MB)
    if ($fileSize > 10485760) {
        return ['success' => false, 'message' => 'File size exceeds limit'];
    }
    
    // Generate unique filename
    $newFileName = uniqid() . '.' . $fileExt;
    $targetPath = $targetDir . $newFileName;
    
    if (move_uploaded_file($fileTmp, $targetPath)) {
        return ['success' => true, 'fileName' => $newFileName];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}
?>

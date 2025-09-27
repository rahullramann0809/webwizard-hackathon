<?php
/**
 * Test Script for Student Portal
 * Run this to verify your installation
 */

require_once 'config/config.php';

echo "<h1>Student Portal - Installation Test</h1>";

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    if ($conn) {
        echo "<p style='color: green;'>✓ Database connection successful</p>";
    } else {
        echo "<p style='color: red;'>✗ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test 2: Required Tables
echo "<h2>2. Database Tables Test</h2>";
try {
    $tables = ['users', 'profiles'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Table '$table' missing</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Table check error: " . $e->getMessage() . "</p>";
}

// Test 3: File Permissions
echo "<h2>3. File Permissions Test</h2>";
$upload_dir = 'uploads/profiles/';
if (is_writable($upload_dir)) {
    echo "<p style='color: green;'>✓ Upload directory is writable</p>";
} else {
    echo "<p style='color: red;'>✗ Upload directory is not writable</p>";
}

// Test 4: PHP Extensions
echo "<h2>4. PHP Extensions Test</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'gd', 'fileinfo'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✓ Extension '$ext' loaded</p>";
    } else {
        echo "<p style='color: red;'>✗ Extension '$ext' missing</p>";
    }
}

// Test 5: Default Admin User
echo "<h2>5. Default Admin User Test</h2>";
try {
    $userModel = new User();
    $admin = $userModel->findByEmail('admin@studentportal.com');
    if ($admin) {
        echo "<p style='color: green;'>✓ Default admin user exists</p>";
        echo "<p>Email: admin@studentportal.com</p>";
        echo "<p>Password: admin123</p>";
    } else {
        echo "<p style='color: red;'>✗ Default admin user missing</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Admin user check error: " . $e->getMessage() . "</p>";
}

echo "<h2>Test Complete!</h2>";
echo "<p><a href='index.php'>Go to Application</a></p>";
?>

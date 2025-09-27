<?php
/**
 * Fix Admin Password Script
 * This script will update the admin password to ensure it works correctly
 */

require_once 'config/config.php';
require_once 'models/User.php';

echo "<h2>Admin Password Fix Script</h2>";

try {
    $userModel = new User();
    
    // Check if admin user exists
    $admin = $userModel->findByEmail('admin@studentportal.com');
    
    if ($admin) {
        echo "<p>✅ Admin user found: " . htmlspecialchars($admin['name']) . "</p>";
        
        // Update password to 'admin123'
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update the password in database
        $database = new Database();
        $conn = $database->getConnection();
        
        $query = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $conn->prepare($query);
        $result = $stmt->execute([$hashed_password, 'admin@studentportal.com']);
        
        if ($result) {
            echo "<p>✅ Admin password updated successfully!</p>";
            echo "<p><strong>Login Credentials:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> admin@studentportal.com</li>";
            echo "<li><strong>Password:</strong> admin123</li>";
            echo "</ul>";
            
            // Test the password
            if (password_verify($new_password, $hashed_password)) {
                echo "<p>✅ Password verification test passed!</p>";
            } else {
                echo "<p>❌ Password verification test failed!</p>";
            }
        } else {
            echo "<p>❌ Failed to update admin password.</p>";
        }
    } else {
        echo "<p>❌ Admin user not found. Creating new admin user...</p>";
        
        // Create new admin user
        $result = $userModel->create('Admin User', 'admin@studentportal.com', 'admin123', 'admin');
        
        if ($result) {
            echo "<p>✅ Admin user created successfully!</p>";
            echo "<p><strong>Login Credentials:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> admin@studentportal.com</li>";
            echo "<li><strong>Password:</strong> admin123</li>";
            echo "</ul>";
        } else {
            echo "<p>❌ Failed to create admin user.</p>";
        }
    }
    
    echo "<hr>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Go to: <a href='login.php'>Login Page</a></li>";
    echo "<li>Use the credentials above to login</li>";
    echo "<li>Delete this file (fix_admin_password.php) after successful login</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>

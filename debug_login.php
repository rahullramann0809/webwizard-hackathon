<?php
/**
 * Debug Login Issues
 * This script helps diagnose login problems
 */

require_once 'config/config.php';
require_once 'models/User.php';

echo "<h2>Login Debug Information</h2>";

try {
    // Test database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p>✅ Database connection successful</p>";
        
        // Check if users table exists and has data
        $query = "SELECT COUNT(*) as count FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        echo "<p>📊 Total users in database: " . $result['count'] . "</p>";
        
        // Show all users
        $query = "SELECT id, name, email, role, created_at FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll();
        
        if ($users) {
            echo "<h3>Users in Database:</h3>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>";
            
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Test admin login specifically
        echo "<h3>Admin Login Test:</h3>";
        $userModel = new User();
        $admin = $userModel->findByEmail('admin@studentportal.com');
        
        if ($admin) {
            echo "<p>✅ Admin user found</p>";
            echo "<p>📧 Email: " . htmlspecialchars($admin['email']) . "</p>";
            echo "<p>👤 Name: " . htmlspecialchars($admin['name']) . "</p>";
            echo "<p>🔑 Role: " . htmlspecialchars($admin['role']) . "</p>";
            
            // Test password verification
            $test_password = 'admin123';
            $password_verified = $userModel->verifyPassword($test_password, $admin['password']);
            
            if ($password_verified) {
                echo "<p>✅ Password 'admin123' is correct!</p>";
            } else {
                echo "<p>❌ Password 'admin123' is incorrect!</p>";
                echo "<p>🔍 Stored password hash: " . htmlspecialchars($admin['password']) . "</p>";
                
                // Test other common passwords
                $common_passwords = ['admin', 'password', '123456', 'admin123'];
                foreach ($common_passwords as $pwd) {
                    if ($userModel->verifyPassword($pwd, $admin['password'])) {
                        echo "<p>✅ Correct password found: <strong>" . $pwd . "</strong></p>";
                        break;
                    }
                }
            }
        } else {
            echo "<p>❌ Admin user not found!</p>";
            echo "<p>💡 Run the fix_admin_password.php script to create the admin user.</p>";
        }
        
    } else {
        echo "<p>❌ Database connection failed</p>";
        echo "<p>Please check your database configuration in config/database.php</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<h3>Quick Fix:</h3>";
echo "<p>1. Run <a href='fix_admin_password.php'>fix_admin_password.php</a> to fix the admin password</p>";
echo "<p>2. Or try these common passwords:</p>";
echo "<ul>";
echo "<li>admin123</li>";
echo "<li>admin</li>";
echo "<li>password</li>";
echo "<li>123456</li>";
echo "</ul>";
echo "<p>3. If nothing works, register a new student account and promote it to admin</p>";
?>

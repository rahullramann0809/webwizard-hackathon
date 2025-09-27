<?php
/**
 * Installation Script for Student Portal
 * Run this script once to set up the database and initial configuration
 */

// Check if already installed
if (file_exists('config/installed.flag')) {
    die('Application is already installed. Delete config/installed.flag to reinstall.');
}

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Database configuration form
if ($step == 1 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = $_POST['host'] ?? 'localhost';
    $dbname = $_POST['dbname'] ?? 'student_portal';
    $username = $_POST['username'] ?? 'root';
    $password = $_POST['password'] ?? '';
    
    try {
        // Test database connection
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
        $pdo->exec("USE `$dbname`");
        
        // Read and execute schema
        $schema = file_get_contents('database/schema.sql');
        $statements = explode(';', $schema);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        // Update database configuration
        $config_content = file_get_contents('config/database.php');
        $config_content = str_replace("private \$host = 'localhost';", "private \$host = '$host';", $config_content);
        $config_content = str_replace("private \$db_name = 'student_portal';", "private \$db_name = '$dbname';", $config_content);
        $config_content = str_replace("private \$username = 'root';", "private \$username = '$username';", $config_content);
        $config_content = str_replace("private \$password = '';", "private \$password = '$password';", $config_content);
        
        file_put_contents('config/database.php', $config_content);
        
        // Create installed flag
        file_put_contents('config/installed.flag', date('Y-m-d H:i:s'));
        
        $success = 'Database setup completed successfully!';
        $step = 2;
        
    } catch (PDOException $e) {
        $error = 'Database connection failed: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h3><i class="fas fa-cog me-2"></i>Student Portal Installation</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($step == 1): ?>
                            <h4>Step 1: Database Configuration</h4>
                            <p class="text-muted">Please provide your MySQL database credentials.</p>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="host" class="form-label">Database Host</label>
                                    <input type="text" class="form-control" id="host" name="host" value="localhost" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="dbname" class="form-label">Database Name</label>
                                    <input type="text" class="form-control" id="dbname" name="dbname" value="student_portal" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="root" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-database me-2"></i>Setup Database
                                    </button>
                                </div>
                            </form>
                            
                        <?php elseif ($step == 2): ?>
                            <h4>Installation Complete!</h4>
                            <p class="text-muted">Your Student Portal has been successfully installed.</p>
                            
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i>Default Login Credentials</h5>
                                <p class="mb-0">
                                    <strong>Admin:</strong> admin@studentportal.com / admin123<br>
                                    <strong>Students:</strong> Register new accounts through the registration page
                                </p>
                            </div>
                            
                            <div class="d-grid">
                                <a href="index.php" class="btn btn-success">
                                    <i class="fas fa-rocket me-2"></i>Launch Application
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <small class="text-muted">
                        Student Portal v1.0.0 | Built with PHP, MySQL, Bootstrap
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

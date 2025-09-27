<?php
/**
 * Main entry point for the Student Portal
 */

require_once 'config/config.php';
require_once 'controllers/AuthController.php';

$auth = new AuthController();

// Check if user is already logged in
if ($auth->checkAuth()) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: student/dashboard.php');
    }
    exit();
}

// Redirect to login page
header('Location: login.php');
exit();
?>

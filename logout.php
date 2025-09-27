<?php
/**
 * Logout Page
 */

require_once 'config/config.php';
require_once 'controllers/AuthController.php';

$auth = new AuthController();
$auth->logout();
?>

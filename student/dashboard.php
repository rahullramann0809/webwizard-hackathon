<?php
/**
 * Student Dashboard
 */

require_once '../config/config.php';
require_once '../controllers/StudentController.php';

$studentController = new StudentController();
$studentController->dashboard();
?>

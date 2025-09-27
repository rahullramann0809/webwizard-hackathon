<?php
/**
 * Admin Edit Student
 */

require_once '../config/config.php';
require_once '../controllers/AdminController.php';

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_student') {
        $adminController->updateStudent();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete_student') {
        $adminController->deleteStudent();
    }
}

$adminController->editStudent();
?>

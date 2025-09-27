<?php
/**
 * Student Profile Edit
 */

require_once '../config/config.php';
require_once '../controllers/StudentController.php';

$studentController = new StudentController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        $studentController->updateProfile();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'upload_picture') {
        $studentController->uploadProfilePicture();
    }
}

$studentController->editProfile();
?>

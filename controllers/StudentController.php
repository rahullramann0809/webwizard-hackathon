<?php
/**
 * Student Controller
 * Handles student dashboard and profile management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Profile.php';
require_once __DIR__ . '/../config/config.php';

class StudentController {
    private $userModel;
    private $profileModel;

    public function __construct() {
        $this->userModel = new User();
        $this->profileModel = new Profile();
    }

    /**
     * Show student dashboard
     */
    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ../login.php');
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $user = $this->profileModel->getUserWithProfile($user_id);

        include __DIR__ . '/../views/student/dashboard.php';
    }

    /**
     * Show profile edit form
     */
    public function editProfile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ../login.php');
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $user = $this->profileModel->getUserWithProfile($user_id);

        include __DIR__ . '/../views/student/edit_profile.php';
    }

    /**
     * Update profile
     */
    public function updateProfile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ../login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $date_of_birth = $_POST['date_of_birth'] ?? '';
            $gender = $_POST['gender'] ?? '';

            $errors = $this->validateProfileUpdate($name, $email, $user_id);

            if (empty($errors)) {
                // Update user basic info
                if ($this->userModel->update($user_id, $name, $email)) {
                    // Update profile info
                    if ($this->profileModel->update($user_id, $phone, $address, null, $date_of_birth, $gender)) {
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['success'] = 'Profile updated successfully!';
                    } else {
                        $errors[] = 'Failed to update profile information.';
                    }
                } else {
                    $errors[] = 'Failed to update user information.';
                }
            }

            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }

            header('Location: edit_profile.php');
            exit();
        }

        header('Location: edit_profile.php');
        exit();
    }

    /**
     * Handle profile picture upload
     */
    public function uploadProfilePicture() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ../login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_picture'])) {
            $user_id = $_SESSION['user_id'];
            $file = $_FILES['profile_picture'];

            $errors = $this->validateProfilePicture($file);

            if (empty($errors)) {
                $upload_dir = __DIR__ . '/../' . UPLOAD_PATH;
                
                // Create upload directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $new_filename = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Update database
                    if ($this->profileModel->updateProfilePicture($user_id, UPLOAD_PATH . $new_filename)) {
                        $_SESSION['success'] = 'Profile picture updated successfully!';
                    } else {
                        $errors[] = 'Failed to update profile picture in database.';
                        unlink($upload_path); // Remove uploaded file
                    }
                } else {
                    $errors[] = 'Failed to upload file.';
                }
            }

            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }

            header('Location: edit_profile.php');
            exit();
        }

        header('Location: edit_profile.php');
        exit();
    }

    /**
     * Validate profile update data
     */
    private function validateProfileUpdate($name, $email, $user_id) {
        $errors = [];

        if (empty($name)) {
            $errors[] = 'Name is required.';
        } elseif (strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters long.';
        }

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } else {
            // Check if email exists for another user
            $existing_user = $this->userModel->findByEmail($email);
            if ($existing_user && $existing_user['id'] != $user_id) {
                $errors[] = 'Email already exists.';
            }
        }

        return $errors;
    }

    /**
     * Validate profile picture upload
     */
    private function validateProfilePicture($file) {
        $errors = [];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload error.';
            return $errors;
        }

        if ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = 'File size must be less than ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB.';
        }

        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, ALLOWED_EXTENSIONS)) {
            $errors[] = 'Only ' . implode(', ', ALLOWED_EXTENSIONS) . ' files are allowed.';
        }

        // Check if file is actually an image
        $image_info = getimagesize($file['tmp_name']);
        if ($image_info === false) {
            $errors[] = 'File is not a valid image.';
        }

        return $errors;
    }
}
?>

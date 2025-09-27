<?php
/**
 * Admin Controller
 * Handles admin dashboard and student management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Profile.php';
require_once __DIR__ . '/../config/config.php';

class AdminController {
    private $userModel;
    private $profileModel;

    public function __construct() {
        $this->userModel = new User();
        $this->profileModel = new Profile();
    }

    /**
     * Show admin dashboard
     */
    public function dashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ../login.php');
            exit();
        }

        $search_term = $_GET['search'] ?? '';
        $students = $search_term ? 
            $this->profileModel->getAllUsersWithProfiles() : 
            $this->profileModel->getAllUsersWithProfiles();

        // Filter students if search term provided
        if ($search_term) {
            $students = array_filter($students, function($student) use ($search_term) {
                return stripos($student['name'], $search_term) !== false || 
                       stripos($student['email'], $search_term) !== false ||
                       stripos($student['id'], $search_term) !== false;
            });
        }

        include __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * Show student edit form
     */
    public function editStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ../login.php');
            exit();
        }

        $student_id = $_GET['id'] ?? 0;
        $student = $this->profileModel->getUserWithProfile($student_id);

        if (!$student) {
            $_SESSION['error'] = 'Student not found.';
            header('Location: dashboard.php');
            exit();
        }

        include __DIR__ . '/../views/admin/edit_student.php';
    }

    /**
     * Update student with enhanced validation and security
     */
    public function updateStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ../login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input
            $student_id = (int)($_POST['student_id'] ?? 0);
            $name = $this->sanitizeInput($_POST['name'] ?? '');
            $email = $this->sanitizeInput($_POST['email'] ?? '');
            $phone = $this->sanitizeInput($_POST['phone'] ?? '');
            $address = $this->sanitizeInput($_POST['address'] ?? '');
            $date_of_birth = $this->sanitizeInput($_POST['date_of_birth'] ?? '');
            $gender = $this->sanitizeInput($_POST['gender'] ?? '');

            // Validate basic student data
            $errors = $this->validateStudentUpdate($name, $email, $student_id);
            
            // Validate profile data
            $profileErrors = $this->validateProfileData($phone, $address, $date_of_birth, $gender);
            $errors = array_merge($errors, $profileErrors);

            if (empty($errors)) {
                try {
                    // Start transaction
                    $this->userModel->getConnection()->beginTransaction();
                    
                    // Update user basic info
                    if ($this->userModel->update($student_id, $name, $email)) {
                        // Update profile info
                        if ($this->profileModel->update($student_id, $phone, $address, null, $date_of_birth, $gender)) {
                            // Commit transaction
                            $this->userModel->getConnection()->commit();
                            $_SESSION['success'] = 'Student updated successfully!';
                        } else {
                            // Rollback transaction
                            $this->userModel->getConnection()->rollBack();
                            $errors[] = 'Failed to update student profile information.';
                        }
                    } else {
                        // Rollback transaction
                        $this->userModel->getConnection()->rollBack();
                        $errors[] = 'Failed to update student information.';
                    }
                } catch (Exception $e) {
                    // Rollback transaction on error
                    $this->userModel->getConnection()->rollBack();
                    $errors[] = 'An error occurred while updating the student. Please try again.';
                    error_log('Admin update student error: ' . $e->getMessage());
                }
            }

            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }

            header('Location: edit_student.php?id=' . $student_id);
            exit();
        }

        header('Location: dashboard.php');
        exit();
    }

    /**
     * Delete student
     */
    public function deleteStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ../login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = $_POST['student_id'] ?? 0;

            if ($student_id && $this->userModel->delete($student_id)) {
                $_SESSION['success'] = 'Student deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete student.';
            }
        }

        header('Location: dashboard.php');
        exit();
    }

    /**
     * Validate student update data with enhanced security
     */
    private function validateStudentUpdate($name, $email, $student_id) {
        $errors = [];

        // Validate name
        if (empty($name)) {
            $errors[] = 'Name is required.';
        } elseif (strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters long.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Name must not exceed 100 characters.';
        } elseif (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $name)) {
            $errors[] = 'Name contains invalid characters. Only letters, spaces, hyphens, apostrophes, and periods are allowed.';
        }

        // Validate email
        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (strlen($email) > 100) {
            $errors[] = 'Email must not exceed 100 characters.';
        } else {
            // Check if email exists for another user
            $existing_user = $this->userModel->findByEmail($email);
            if ($existing_user && $existing_user['id'] != $student_id) {
                $errors[] = 'Email already exists.';
            }
        }

        // Validate student ID
        if (!is_numeric($student_id) || $student_id <= 0) {
            $errors[] = 'Invalid student ID.';
        }

        return $errors;
    }

    /**
     * Validate additional profile data
     */
    private function validateProfileData($phone, $address, $date_of_birth, $gender) {
        $errors = [];

        // Validate phone
        if (!empty($phone)) {
            if (strlen($phone) > 20) {
                $errors[] = 'Phone number must not exceed 20 characters.';
            } elseif (!preg_match('/^[\+]?[0-9\s\-\(\)]+$/', $phone)) {
                $errors[] = 'Phone number contains invalid characters.';
            }
        }

        // Validate address
        if (!empty($address)) {
            if (strlen($address) > 500) {
                $errors[] = 'Address must not exceed 500 characters.';
            }
        }

        // Validate date of birth
        if (!empty($date_of_birth)) {
            $dob = DateTime::createFromFormat('Y-m-d', $date_of_birth);
            if (!$dob || $dob->format('Y-m-d') !== $date_of_birth) {
                $errors[] = 'Invalid date of birth format.';
            } else {
                $age = $dob->diff(new DateTime())->y;
                if ($age < 5 || $age > 120) {
                    $errors[] = 'Age must be between 5 and 120 years.';
                }
            }
        }

        // Validate gender
        if (!empty($gender) && !in_array($gender, ['male', 'female', 'other'])) {
            $errors[] = 'Invalid gender selection.';
        }

        return $errors;
    }

    /**
     * Sanitize input data
     */
    private function sanitizeInput($data) {
        if (is_string($data)) {
            return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
        }
        return $data;
    }
}
?>

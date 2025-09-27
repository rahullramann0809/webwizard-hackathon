<?php
/**
 * Authentication Controller
 * Handles login, registration, and session management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/config.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Handle user registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $errors = $this->validateRegistration($name, $email, $password, $confirm_password);

            if (empty($errors)) {
                if ($this->userModel->create($name, $email, $password)) {
                    $_SESSION['success'] = 'Registration successful! Please login.';
                    header('Location: login.php');
                    exit();
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = ['name' => $name, 'email' => $email];
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Handle user login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember_me = isset($_POST['remember_me']);

            $errors = $this->validateLogin($email, $password);

            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);
                
                if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['login_time'] = time();

                    // Handle remember me
                    if ($remember_me) {
                        $token = bin2hex(random_bytes(32));
                        $this->userModel->updateRememberToken($user['id'], $token);
                        setcookie('remember_token', $token, time() + REMEMBER_ME_DURATION, '/');
                    }

                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        header('Location: admin/dashboard.php');
                    } else {
                        header('Location: student/dashboard.php');
                    }
                    exit();
                } else {
                    $errors[] = 'Invalid email or password.';
                }
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = ['email' => $email];
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Handle logout
     */
    public function logout() {
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        // Destroy session
        session_destroy();
        header('Location: login.php');
        exit();
    }

    /**
     * Check if user is logged in
     */
    public function checkAuth() {
        // Check session
        if (isset($_SESSION['user_id'])) {
            // Check session timeout
            if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
                $this->logout();
            }
            return true;
        }

        // Check remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            $user = $this->userModel->findByRememberToken($_COOKIE['remember_token']);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['login_time'] = time();
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has admin role
     */
    public function checkAdmin() {
        return $this->checkAuth() && $_SESSION['user_role'] === 'admin';
    }

    /**
     * Validate registration data
     */
    private function validateRegistration($name, $email, $password, $confirm_password) {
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
        } elseif ($this->userModel->findByEmail($email)) {
            $errors[] = 'Email already exists.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
        }

        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }

        return $errors;
    }

    /**
     * Validate login data
     */
    private function validateLogin($email, $password) {
        $errors = [];

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        }

        return $errors;
    }
}
?>

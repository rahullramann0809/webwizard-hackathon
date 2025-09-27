<?php
/**
 * User Model
 * Handles all user-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create a new user
     */
    public function create($name, $email, $password, $role = 'student') {
        try {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO " . $this->table_name . " (name, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$name, $email, $hashed_password, $role]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email]);
            
            return $stmt->fetch();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Find user by ID
     */
    public function findById($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            
            return $stmt->fetch();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Verify user password
     */
    public function verifyPassword($password, $hashed_password) {
        return password_verify($password, $hashed_password);
    }

    /**
     * Update user information
     */
    public function update($id, $name, $email) {
        try {
            $query = "UPDATE " . $this->table_name . " SET name = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$name, $email, $id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Update user password
     */
    public function updatePassword($id, $new_password) {
        try {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE " . $this->table_name . " SET password = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$hashed_password, $id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Delete user
     */
    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Get all users (for admin)
     */
    public function getAll() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Search users by name or email
     */
    public function search($search_term) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $search_pattern = "%{$search_term}%";
            $stmt->execute([$search_pattern, $search_pattern]);
            
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Update remember token
     */
    public function updateRememberToken($id, $token) {
        try {
            $query = "UPDATE " . $this->table_name . " SET remember_token = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$token, $id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Find user by remember token
     */
    public function findByRememberToken($token) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE remember_token = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$token]);
            
            return $stmt->fetch();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>

<?php
/**
 * Profile Model
 * Handles profile-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Profile {
    private $conn;
    private $table_name = "profiles";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create a new profile
     */
    public function create($user_id, $phone = null, $address = null, $profile_picture = null, $date_of_birth = null, $gender = null) {
        try {
            $query = "INSERT INTO " . $this->table_name . " (user_id, phone, address, profile_picture, date_of_birth, gender) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$user_id, $phone, $address, $profile_picture, $date_of_birth, $gender]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Get profile by user ID
     */
    public function getByUserId($user_id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            
            return $stmt->fetch();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Update profile
     */
    public function update($user_id, $phone = null, $address = null, $profile_picture = null, $date_of_birth = null, $gender = null) {
        try {
            // Check if profile exists
            $existing_profile = $this->getByUserId($user_id);
            
            if ($existing_profile) {
                // Update existing profile
                $query = "UPDATE " . $this->table_name . " SET phone = ?, address = ?, profile_picture = ?, date_of_birth = ?, gender = ? WHERE user_id = ?";
                $stmt = $this->conn->prepare($query);
                
                return $stmt->execute([$phone, $address, $profile_picture, $date_of_birth, $gender, $user_id]);
            } else {
                // Create new profile
                return $this->create($user_id, $phone, $address, $profile_picture, $date_of_birth, $gender);
            }
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Update profile picture only
     */
    public function updateProfilePicture($user_id, $profile_picture) {
        try {
            $existing_profile = $this->getByUserId($user_id);
            
            if ($existing_profile) {
                $query = "UPDATE " . $this->table_name . " SET profile_picture = ? WHERE user_id = ?";
                $stmt = $this->conn->prepare($query);
                
                return $stmt->execute([$profile_picture, $user_id]);
            } else {
                return $this->create($user_id, null, null, $profile_picture);
            }
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Delete profile
     */
    public function delete($user_id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute([$user_id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Get user with profile data
     */
    public function getUserWithProfile($user_id) {
        try {
            $query = "SELECT u.*, p.phone, p.address, p.profile_picture, p.date_of_birth, p.gender 
                      FROM users u 
                      LEFT JOIN " . $this->table_name . " p ON u.id = p.user_id 
                      WHERE u.id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            
            return $stmt->fetch();
        } catch(PDOException $e) {
            return false;
        }
    }

    /**
     * Get all users with their profiles (for admin)
     */
    public function getAllUsersWithProfiles() {
        try {
            $query = "SELECT u.*, p.phone, p.address, p.profile_picture, p.date_of_birth, p.gender 
                      FROM users u 
                      LEFT JOIN " . $this->table_name . " p ON u.id = p.user_id 
                      ORDER BY u.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>

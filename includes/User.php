<?php
/**
 * User Class
 * Handles user authentication and management
 */

require_once __DIR__ . '/../config/config.php';

class User {
    private $db;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Register a new user
     */
    public function register($username, $email, $password, $first_name, $last_name) {
        try {
            // Validate input
            if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name)) {
                return ['success' => false, 'message' => 'All fields are required'];
            }

            // Validate email format
            if (!validateEmail($email)) {
                return ['success' => false, 'message' => 'Invalid email format'];
            }

            // Validate password length
            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long'];
            }

            // Check if username already exists
            if ($this->usernameExists($username)) {
                return ['success' => false, 'message' => 'Username already exists'];
            }

            // Check if email already exists
            if ($this->emailExists($email)) {
                return ['success' => false, 'message' => 'Email already exists'];
            }

            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $query = "INSERT INTO " . $this->table_name . " 
                     (username, email, password_hash, first_name, last_name) 
                     VALUES (:username, :email, :password_hash, :first_name, :last_name)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password_hash', $password_hash);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'User registered successfully'];
            } else {
                return ['success' => false, 'message' => 'Registration failed'];
            }

        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    /**
     * Login user
     */
    public function login($username, $password) {
        try {
            // Validate input
            if (empty($username) || empty($password)) {
                return ['success' => false, 'message' => 'Username and password are required'];
            }

            // Get user by username or email
            $query = "SELECT id, username, email, password_hash, first_name, last_name, is_active 
                     FROM " . $this->table_name . " 
                     WHERE (username = :username OR email = :email) AND is_active = 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $username);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                // Verify password
                if (password_verify($password, $user['password_hash'])) {
                    // Update last login
                    $this->updateLastLogin($user['id']);
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['login_time'] = time();

                    return ['success' => true, 'message' => 'Login successful'];
                } else {
                    return ['success' => false, 'message' => 'Invalid credentials'];
                }
            } else {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }

        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed'];
        }
    }

    /**
     * Check if username exists
     */
    private function usernameExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Check if email exists
     */
    private function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Update last login timestamp
     */
    private function updateLastLogin($user_id) {
        $query = "UPDATE " . $this->table_name . " SET last_login = NOW() WHERE id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
    }

    /**
     * Get user by ID
     */
    public function getUserById($user_id) {
        $query = "SELECT id, username, email, first_name, last_name, created_at, last_login 
                 FROM " . $this->table_name . " 
                 WHERE id = :user_id AND is_active = 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Update user profile
     */
    public function updateProfile($user_id, $first_name, $last_name, $email) {
        try {
            // Validate input
            if (empty($first_name) || empty($last_name) || empty($email)) {
                return ['success' => false, 'message' => 'All fields are required'];
            }

            // Validate email format
            if (!validateEmail($email)) {
                return ['success' => false, 'message' => 'Invalid email format'];
            }

            // Check if email exists for other users
            $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email AND id != :user_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already exists'];
            }

            // Update user
            $query = "UPDATE " . $this->table_name . " 
                     SET first_name = :first_name, last_name = :last_name, email = :email 
                     WHERE id = :user_id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':user_id', $user_id);

            if ($stmt->execute()) {
                // Update session variables
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['email'] = $email;
                
                return ['success' => true, 'message' => 'Profile updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Update failed'];
            }

        } catch (Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Update failed'];
        }
    }

    /**
     * Change password
     */
    public function changePassword($user_id, $current_password, $new_password) {
        try {
            // Validate input
            if (empty($current_password) || empty($new_password)) {
                return ['success' => false, 'message' => 'Current and new passwords are required'];
            }

            // Validate new password length
            if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long'];
            }

            // Get current password hash
            $query = "SELECT password_hash FROM " . $this->table_name . " WHERE id = :user_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                // Verify current password
                if (password_verify($current_password, $user['password_hash'])) {
                    // Hash new password
                    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Update password
                    $query = "UPDATE " . $this->table_name . " SET password_hash = :password_hash WHERE id = :user_id";
                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(':password_hash', $new_password_hash);
                    $stmt->bindParam(':user_id', $user_id);

                    if ($stmt->execute()) {
                        return ['success' => true, 'message' => 'Password changed successfully'];
                    } else {
                        return ['success' => false, 'message' => 'Password change failed'];
                    }
                } else {
                    return ['success' => false, 'message' => 'Current password is incorrect'];
                }
            } else {
                return ['success' => false, 'message' => 'User not found'];
            }

        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Password change failed'];
        }
    }
}
?>


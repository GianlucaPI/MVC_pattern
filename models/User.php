<?php
/**
 * =============================================================================
 * USER MODEL - THE "M" IN MVC PATTERN
 * =============================================================================
 * 
 * WHAT IS A MODEL?
 * ================
 * The Model is responsible for:
 * 1. Data management and business logic
 * 2. Database interactions
 * 3. Data validation
 * 4. Data transformation
 * 
 * IMPORTANT PRINCIPLE:
 * The Model should NOT know about Views or Controllers
 * It only deals with data and business rules
 */

// Include the database configuration
require_once __DIR__ . '/../config/Database.php';

class User {
    // Database connection
    private $pdo;
    
    // User properties - these match our database columns
    public $id;
    public $username;
    public $email;
    public $password;
    public $full_name;
    public $is_active;
    public $created_at;
    public $updated_at;
    
    /**
     * CONSTRUCTOR
     * ===========
     * Initialize the model with database connection
     * This is called every time we create a new User object
     */
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    /**
     * CREATE USER (REGISTRATION)
     * ==========================
     * This method handles user registration
     * It validates data and creates a new user in the database
     */
    public function create($username, $email, $password, $full_name) {
        try {
            // STEP 1: Validate input data
            $validation = $this->validateUserData($username, $email, $password, $full_name);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message']
                ];
            }
            
            // STEP 2: Check if username or email already exists
            if ($this->userExists($username, $email)) {
                return [
                    'success' => false,
                    'message' => 'Username or email already exists'
                ];
            }
            
            // STEP 3: Hash the password for security
            // NEVER store plain text passwords!
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // STEP 4: Prepare SQL statement
            // Using prepared statements prevents SQL injection attacks
            $sql = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            // STEP 5: Execute the statement with our data
            $result = $stmt->execute([$username, $email, $hashed_password, $full_name]);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'User created successfully',
                    'user_id' => $this->pdo->lastInsertId() // Get the new user's ID
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create user'
                ];
            }
            
        } catch (PDOException $e) {
            // Log the error for debugging, but don't expose to user
            error_log("User creation error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error occurred'
            ];
        }
    }
    
    /**
     * AUTHENTICATE USER (LOGIN)
     * ========================
     * This method handles user login
     * It verifies credentials and returns user data if valid
     */
    public function authenticate($username, $password) {
        try {
            // STEP 1: Find user by username
            $sql = "SELECT * FROM users WHERE username = ? AND is_active = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            // STEP 2: Check if user exists
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid username or password'
                ];
            }
            
            // STEP 3: Verify password
            // password_verify() checks hashed password against plain text
            if (password_verify($password, $user['password'])) {
                // Remove password from returned data for security
                unset($user['password']);
                
                return [
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => $user
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Invalid username or password'
                ];
            }
            
        } catch (PDOException $e) {
            error_log("Authentication error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error occurred'
            ];
        }
    }
    
    /**
     * GET USER BY ID
     * =============
     * Retrieve a specific user by their ID
     */
    public function getUserById($id) {
        try {
            $sql = "SELECT id, username, email, full_name, is_active, created_at FROM users WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * GET ALL USERS
     * ============
     * Retrieve all users (useful for admin functionality)
     */
    public function getAllUsers() {
        try {
            $sql = "SELECT id, username, email, full_name, is_active, created_at FROM users ORDER BY created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get all users error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * PRIVATE HELPER METHODS
     * =====================
     * These methods are only used within this class
     */
    
    /**
     * Check if username or email already exists
     */
    private function userExists($username, $email) {
        $sql = "SELECT COUNT(*) FROM users WHERE username = ? OR email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username, $email]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Validate user input data
     * This is where we implement business rules
     */
    private function validateUserData($username, $email, $password, $full_name) {
        // Check if all fields are provided
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            return [
                'valid' => false,
                'message' => 'All fields are required'
            ];
        }
        
        // Validate username length and format
        if (strlen($username) < 3 || strlen($username) > 50) {
            return [
                'valid' => false,
                'message' => 'Username must be between 3 and 50 characters'
            ];
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'valid' => false,
                'message' => 'Invalid email format'
            ];
        }
        
        // Validate password strength
        if (strlen($password) < 6) {
            return [
                'valid' => false,
                'message' => 'Password must be at least 6 characters long'
            ];
        }
        
        // Validate full name
        if (strlen($full_name) < 2 || strlen($full_name) > 100) {
            return [
                'valid' => false,
                'message' => 'Full name must be between 2 and 100 characters'
            ];
        }
        
        // If we get here, all validations passed
        return [
            'valid' => true,
            'message' => 'Validation successful'
        ];
    }
}

/**
 * USAGE EXAMPLES:
 * ==============
 * 
 * // Create a new user
 * $user = new User();
 * $result = $user->create('newuser', 'user@email.com', 'password123', 'New User');
 * 
 * // Authenticate user
 * $auth = $user->authenticate('newuser', 'password123');
 * if ($auth['success']) {
 *     echo "Welcome " . $auth['user']['full_name'];
 * }
 * 
 * // Get user by ID
 * $userData = $user->getUserById(1);
 */
?>

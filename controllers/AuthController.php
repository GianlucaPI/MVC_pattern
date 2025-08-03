<?php
/**
 * =============================================================================
 * AUTHENTICATION CONTROLLER - THE "C" IN MVC PATTERN
 * =============================================================================
 * 
 * WHAT IS A CONTROLLER?
 * ====================
 * The Controller is responsible for:
 * 1. Handling user input (HTTP requests)
 * 2. Coordinating between Models and Views
 * 3. Processing business logic
 * 4. Managing user sessions
 * 5. Redirecting users to appropriate pages
 * 
 * IMPORTANT PRINCIPLES:
 * - Controllers should be thin - complex logic goes in Models
 * - Controllers orchestrate the flow between Models and Views
 * - Controllers handle HTTP-specific concerns (sessions, redirects, etc.)
 */

// Start session for authentication state management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required models
require_once __DIR__ . '/../models/User.php';

class AuthController {
    
    private $userModel;
    
    /**
     * CONSTRUCTOR
     * ===========
     * Initialize the controller with required models
     */
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * SHOW LOGIN FORM
     * ==============
     * Display the login page
     * This is a simple action that just shows a view
     */
    public function showLogin() {
        // Check if user is already logged in
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard.php');
            return;
        }
        
        // Include the login view
        $title = "Login";
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
        
        // Clear flash messages after displaying
        unset($_SESSION['errors']);
        unset($_SESSION['success']);
        
        include __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * SHOW REGISTRATION FORM
     * =====================
     * Display the registration page
     */
    public function showRegister() {
        // Check if user is already logged in
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard.php');
            return;
        }
        
        $title = "Register";
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
        
        // Clear flash messages
        unset($_SESSION['errors']);
        unset($_SESSION['success']);
        
        include __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * PROCESS LOGIN
     * ============
     * Handle login form submission
     * This demonstrates the full MVC flow:
     * 1. Controller receives input
     * 2. Controller calls Model to process data
     * 3. Controller decides which View to show based on result
     */
    public function processLogin() {
        // Only allow POST requests for security
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login.php');
            return;
        }
        
        // STEP 1: Get and sanitize input data
        $username = $this->sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // STEP 2: Validate input
        $errors = [];
        if (empty($username)) {
            $errors[] = "Username is required";
        }
        if (empty($password)) {
            $errors[] = "Password is required";
        }
        
        // If validation fails, redirect back with errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('login.php');
            return;
        }
        
        // STEP 3: Call Model to authenticate user
        $result = $this->userModel->authenticate($username, $password);
        
        // STEP 4: Process result and decide what to do next
        if ($result['success']) {
            // LOGIN SUCCESSFUL
            // Store user data in session
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['username'] = $result['user']['username'];
            $_SESSION['full_name'] = $result['user']['full_name'];
            $_SESSION['logged_in'] = true;
            
            // Redirect to dashboard
            $_SESSION['success'] = "Welcome back, " . $result['user']['full_name'] . "!";
            $this->redirect('dashboard.php');
        } else {
            // LOGIN FAILED
            $_SESSION['errors'] = [$result['message']];
            $this->redirect('login.php');
        }
    }
    
    /**
     * PROCESS REGISTRATION
     * ===================
     * Handle registration form submission
     */
    public function processRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('register.php');
            return;
        }
        
        // Get input data
        $username = $this->sanitizeInput($_POST['username'] ?? '');
        $email = $this->sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $full_name = $this->sanitizeInput($_POST['full_name'] ?? '');
        
        // Validate input
        $errors = [];
        
        if (empty($username)) $errors[] = "Username is required";
        if (empty($email)) $errors[] = "Email is required";
        if (empty($password)) $errors[] = "Password is required";
        if (empty($full_name)) $errors[] = "Full name is required";
        
        // Check password confirmation
        if ($password !== $confirm_password) {
            $errors[] = "Passwords do not match";
        }
        
        // If validation fails, redirect back with errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('register.php');
            return;
        }
        
        // Call Model to create user
        $result = $this->userModel->create($username, $email, $password, $full_name);
        
        if ($result['success']) {
            // REGISTRATION SUCCESSFUL
            $_SESSION['success'] = "Registration successful! Please log in.";
            $this->redirect('login.php');
        } else {
            // REGISTRATION FAILED
            $_SESSION['errors'] = [$result['message']];
            $this->redirect('register.php');
        }
    }
    
    /**
     * LOGOUT USER
     * ==========
     * Clear session and redirect to login
     */
    public function logout() {
        // Destroy all session data
        session_destroy();
        
        // Start new session for flash message
        session_start();
        $_SESSION['success'] = "You have been logged out successfully.";
        
        $this->redirect('login.php');
    }
    
    /**
     * SHOW DASHBOARD
     * =============
     * Display user dashboard (protected page)
     */
    public function showDashboard() {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            $_SESSION['errors'] = ["Please log in to access this page"];
            $this->redirect('login.php');
            return;
        }
        
        // Get user data
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!$user) {
            $this->logout(); // User doesn't exist anymore
            return;
        }
        
        $title = "Dashboard";
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
        unset($_SESSION['success']);
        
        include __DIR__ . '/../views/dashboard.php';
    }
    
    /**
     * HELPER METHODS
     * =============
     * These are utility methods used by the controller
     */
    
    /**
     * Check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Sanitize input data to prevent XSS attacks
     */
    private function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Redirect to another page
     */
    private function redirect($page) {
        header("Location: $page");
        exit;
    }
    
    /**
     * Get current user data
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name']
        ];
    }
}

/**
 * UNDERSTANDING THE MVC FLOW:
 * ==========================
 * 
 * 1. USER ACTION: User submits login form
 * 2. CONTROLLER: AuthController::processLogin() receives the request
 * 3. CONTROLLER: Validates and sanitizes input
 * 4. MODEL: Controller calls User::authenticate() to check credentials
 * 5. MODEL: User model queries database and returns result
 * 6. CONTROLLER: Based on result, controller decides next action
 * 7. VIEW: Controller includes appropriate view file
 * 8. RESPONSE: HTML is sent back to user's browser
 * 
 * This separation allows each component to focus on its responsibility:
 * - Model: Data and business logic
 * - View: Presentation and user interface
 * - Controller: Coordination and flow control
 */
?>

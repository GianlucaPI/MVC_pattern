<?php
/**
 * =============================================================================
 * DATABASE CONFIGURATION - THE FOUNDATION OF OUR MVC PATTERN
 * =============================================================================
 * 
 * This file handles the database connection using PDO (PHP Data Objects)
 * PDO is preferred because it's secure and supports multiple databases
 * 
 * LECTURE NOTES:
 * - Always use PDO instead of mysqli for better security
 * - PDO supports prepared statements which prevent SQL injection
 * - This is a Singleton pattern - only one database connection exists
 */

class Database {
    // Database configuration constants
    // In production, these should be in environment variables for security
    private const HOST = 'localhost';           // Database server location
    private const DB_NAME = 'mvc_pattern';  // Name of our database
    private const USERNAME = 'root';            // Database username (MAMP default)
    private const PASSWORD = 'root';                // Database password (MAMP default is empty)
    
    // PDO instance - this will hold our database connection
    private static $pdo = null;
    
    /**
     * SINGLETON PATTERN IMPLEMENTATION
     * ================================
     * This ensures we only create ONE database connection throughout the application
     * Multiple connections waste resources and can cause issues
     */
    public static function getConnection() {
        // If connection doesn't exist yet, create it
        if (self::$pdo === null) {
            try {
                // DSN = Data Source Name - tells PDO how to connect
                $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4";
                
                // PDO options for better security and performance
                $options = [
                    // Use real prepared statements (more secure)
                    PDO::ATTR_EMULATE_PREPARES => false,
                    
                    // Throw exceptions on errors (easier debugging)
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    
                    // Return associative arrays by default
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    
                    // Use UTF-8 encoding
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ];
                
                // Create the PDO connection
                self::$pdo = new PDO($dsn, self::USERNAME, self::PASSWORD, $options);
                
                // Success message for learning purposes
                // In production, remove this for security
                error_log("Database connection established successfully");
                
            } catch (PDOException $e) {
                // Log the error and stop execution
                error_log("Database Connection Error: " . $e->getMessage());
                die("Database connection failed. Please check your configuration.");
            }
        }
        
        // Return the connection
        return self::$pdo;
    }
    
    /**
     * CLOSE CONNECTION METHOD
     * ======================
     * Explicitly close the database connection
     * PHP usually handles this automatically, but it's good practice
     */
    public static function closeConnection() {
        self::$pdo = null;
    }
    
    /**
     * TEST CONNECTION METHOD
     * =====================
     * Useful for debugging - tests if database is reachable
     */
    public static function testConnection() {
        try {
            $pdo = self::getConnection();
            $stmt = $pdo->query("SELECT 1");
            return $stmt !== false;
        } catch (Exception $e) {
            error_log("Database test failed: " . $e->getMessage());
            return false;
        }
    }
}

/**
 * USAGE EXAMPLES:
 * ==============
 * 
 * // Get database connection
 * $pdo = Database::getConnection();
 * 
 * // Execute a query
 * $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
 * $stmt->execute([1]);
 * $user = $stmt->fetch();
 * 
 * // Test connection
 * if (Database::testConnection()) {
 *     echo "Database is working!";
 * }
 */
?>

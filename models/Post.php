<?php
/**
 * =============================================================================
 * POST MODEL - DEMONSTRATING RELATIONSHIPS
 * =============================================================================
 * 
 * This model shows how to work with related data
 * Posts belong to Users (many-to-one relationship)
 * 
 * LEARNING OBJECTIVES:
 * - Understanding foreign key relationships
 * - JOIN queries
 * - Data relationships in MVC
 */

require_once __DIR__ . '/../config/Database.php';

class Post {
    private $pdo;
    
    // Post properties
    public $id;
    public $user_id;
    public $title;
    public $content;
    public $status;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    /**
     * CREATE NEW POST
     * ==============
     * Create a new post for a specific user
     */
    public function create($user_id, $title, $content, $status = 'draft') {
        try {
            // Validate input
            if (empty($title) || empty($content)) {
                return [
                    'success' => false,
                    'message' => 'Title and content are required'
                ];
            }
            
            // Check if user exists
            if (!$this->userExists($user_id)) {
                return [
                    'success' => false,
                    'message' => 'User does not exist'
                ];
            }
            
            $sql = "INSERT INTO posts (user_id, title, content, status) VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([$user_id, $title, $content, $status]);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Post created successfully',
                    'post_id' => $this->pdo->lastInsertId()
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create post'
                ];
            }
            
        } catch (PDOException $e) {
            error_log("Post creation error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error occurred'
            ];
        }
    }
    
    /**
     * GET ALL POSTS WITH USER INFORMATION
     * ==================================
     * This demonstrates JOIN queries - combining data from multiple tables
     */
    public function getAllPostsWithUsers() {
        try {
            $sql = "SELECT 
                        p.id, 
                        p.title, 
                        p.content, 
                        p.status, 
                        p.created_at,
                        u.username,
                        u.full_name 
                    FROM posts p 
                    INNER JOIN users u ON p.user_id = u.id 
                    WHERE p.status = 'published'
                    ORDER BY p.created_at DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get posts error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * GET POSTS BY USER
     * ================
     * Get all posts for a specific user
     */
    public function getPostsByUser($user_id) {
        try {
            $sql = "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get user posts error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Helper method to check if user exists
     */
    private function userExists($user_id) {
        $sql = "SELECT COUNT(*) FROM users WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>

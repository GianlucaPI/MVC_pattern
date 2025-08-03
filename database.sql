-- =============================================================================
-- MVC PATTERN LEARNING EXERCISE - DATABASE SCHEMA
-- =============================================================================
-- This file contains the SQL commands to create our database structure
-- We'll create two tables: users (for authentication) and posts (as additional content)

-- First, let's create the database (uncomment if you want to create a new database)
-- CREATE DATABASE mvc_learning_db;
-- USE mvc_learning_db;

-- =============================================================================
-- TABLE 1: USERS
-- =============================================================================
-- The users table will store all user information for authentication
-- This is the core table for our authentication system

CREATE TABLE IF NOT EXISTS users (
    -- Primary key: unique identifier for each user
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Username: unique identifier chosen by the user
    -- VARCHAR(50) means maximum 50 characters
    -- UNIQUE ensures no two users can have the same username
    username VARCHAR(50) NOT NULL UNIQUE,
    
    -- Email: user's email address, also unique
    email VARCHAR(100) NOT NULL UNIQUE,
    
    -- Password: encrypted/hashed password
    -- We'll use password_hash() function in PHP to encrypt this
    -- VARCHAR(255) gives enough space for hashed passwords
    password VARCHAR(255) NOT NULL,
    
    -- Full name: user's display name
    full_name VARCHAR(100) NOT NULL,
    
    -- Account status: whether the account is active
    -- TINYINT(1) works as boolean: 1 = active, 0 = inactive
    is_active TINYINT(1) DEFAULT 1,
    
    -- Timestamps: when account was created and last updated
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================================================
-- TABLE 2: POSTS
-- =============================================================================
-- The posts table demonstrates relationships and gives us more data to work with
-- Each post belongs to a user (foreign key relationship)

CREATE TABLE IF NOT EXISTS posts (
    -- Primary key for posts
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Foreign key: links to users table
    -- This creates a relationship: each post belongs to one user
    user_id INT NOT NULL,
    
    -- Post content
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    
    -- Post status: published, draft, etc.
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint: ensures user_id exists in users table
    -- CASCADE means if a user is deleted, their posts are also deleted
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================================================
-- SAMPLE DATA FOR TESTING
-- =============================================================================
-- Let's insert some sample data to test our system

-- Insert sample users
-- Note: In real application, passwords should ALWAYS be hashed!
-- password_hash('password123', PASSWORD_DEFAULT) in PHP
INSERT INTO users (username, email, password, full_name) VALUES
('johndoe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe'),
('janedoe', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Doe'),
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Insert sample posts
INSERT INTO posts (user_id, title, content, status) VALUES
(1, 'My First Post', 'This is the content of my first post. Learning MVC is fun!', 'published'),
(1, 'Learning PHP', 'PHP is a great language for web development.', 'published'),
(2, 'Hello World', 'This is Jane\'s first post on the platform.', 'published'),
(2, 'Draft Post', 'This post is still being written...', 'draft');

-- =============================================================================
-- USEFUL QUERIES FOR TESTING
-- =============================================================================
-- These queries will help you test the database structure

-- 1. View all users
-- SELECT * FROM users;

-- 2. View all posts with user information (JOIN)
-- SELECT p.*, u.username, u.full_name 
-- FROM posts p 
-- JOIN users u ON p.user_id = u.id;

-- 3. Count posts per user
-- SELECT u.username, COUNT(p.id) as post_count
-- FROM users u
-- LEFT JOIN posts p ON u.id = p.user_id
-- GROUP BY u.id, u.username;

-- 4. Find user by username (for login)
-- SELECT * FROM users WHERE username = 'johndoe' AND is_active = 1;

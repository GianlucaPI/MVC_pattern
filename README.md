# MVC Pattern Learning Exercise

A comprehensive PHP-based authentication system built to teach the Model-View-Controller (MVC) pattern. This project includes extensive comments and explanations to help developers understand how MVC works in practice.

## 🎯 Learning Objectives

- Understand the MVC architectural pattern
- Learn separation of concerns in web development
- Practice secure authentication implementation
- Explore database relationships and PDO usage
- Understand session management in PHP

## 📋 Features

### Authentication System
- ✅ User registration with validation
- ✅ Secure login system
- ✅ Session-based authentication
- ✅ Protected pages
- ✅ Logout functionality

### Security Features
- ✅ Password hashing with `password_hash()`
- ✅ SQL injection prevention with prepared statements
- ✅ XSS protection with `htmlspecialchars()`
- ✅ Input validation and sanitization
- ✅ CSRF protection considerations

### Database Design
- ✅ Users table with proper indexing
- ✅ Posts table demonstrating relationships
- ✅ Foreign key constraints
- ✅ Sample data for testing

## 🗂️ Project Structure

```
mvc/
├── config/
│   └── Database.php          # Database connection (Singleton pattern)
├── models/
│   ├── User.php              # User data model
│   └── Post.php              # Post model (demonstrates relationships)
├── views/
│   ├── auth/
│   │   ├── login.php         # Login form
│   │   └── register.php      # Registration form
│   └── dashboard.php         # Protected user dashboard
├── controllers/
│   └── AuthController.php    # Authentication controller
├── assets/css/
│   └── style.css             # Basic styling
├── database.sql              # Database schema and sample data
├── index.php                 # Welcome page
├── login.php                 # Login entry point
├── register.php              # Registration entry point
├── process_login.php         # Login form handler
├── process_register.php      # Registration form handler
├── dashboard.php             # Dashboard entry point
└── logout.php                # Logout handler
```

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB
- Web server (Apache/Nginx) or MAMP/XAMPP

### Installation

1. **Clone or download** this project to your web server directory:
   ```
   /Applications/MAMP/htdocs/mvc/  (for MAMP)
   ```

2. **Create the database:**
   - Create a new database named `mvc_learning_db`
   - Import the `database.sql` file

3. **Configure database connection:**
   - Open `config/Database.php`
   - Update the database credentials if needed:
     ```php
     private const HOST = 'localhost';
     private const DB_NAME = 'mvc_learning_db';
     private const USERNAME = 'root';
     private const PASSWORD = '';  // MAMP default
     ```

4. **Start your web server** and visit:
   ```
   http://localhost/mvc/
   ```

### Test Accounts

The sample data includes these test accounts:
- Username: `johndoe`, Password: `password123`
- Username: `janedoe`, Password: `password123`
- Username: `admin`, Password: `password123`

## 📚 How MVC Works in This Project

### 1. Model Layer (`models/`)
**Responsibility:** Data management and business logic

- `User.php`: Handles user authentication, registration, and user data operations
- `Post.php`: Demonstrates database relationships (users have many posts)

**Key Features:**
- Database abstraction using PDO
- Input validation
- Password hashing
- Prepared statements for security

### 2. View Layer (`views/`)
**Responsibility:** User interface and presentation

- Clean separation of HTML and minimal PHP
- Displays data passed from controllers
- Handles user input forms
- Responsive design with CSS

**Key Features:**
- XSS protection with `htmlspecialchars()`
- Form validation feedback
- Session message display
- Semantic HTML structure

### 3. Controller Layer (`controllers/`)
**Responsibility:** Request handling and flow control

- `AuthController.php`: Manages authentication flow
- Coordinates between Models and Views
- Handles HTTP requests and responses
- Manages sessions and redirects

**Key Features:**
- Input sanitization
- Session management
- Error handling
- Route coordination

## 🔐 Security Features Explained

### Password Security
```php
// Hashing passwords (in User model)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Verifying passwords (in User model)
password_verify($password, $user['password'])
```

### SQL Injection Prevention
```php
// Using prepared statements
$sql = "SELECT * FROM users WHERE username = ? AND is_active = 1";
$stmt = $this->pdo->prepare($sql);
$stmt->execute([$username]);
```

### XSS Prevention
```php
// Escaping output in views
echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
```

### Session Security
```php
// Session management in controller
$_SESSION['user_id'] = $result['user']['id'];
$_SESSION['logged_in'] = true;
```

## 🎓 Learning Path

To understand this project, study the files in this order:

1. **`database.sql`** - Understand the data structure
2. **`config/Database.php`** - Database connection pattern
3. **`models/User.php`** - Model layer implementation
4. **`controllers/AuthController.php`** - Controller logic
5. **`views/auth/login.php`** - View layer presentation
6. **`login.php`** - Entry point that connects everything

## 💡 Extension Ideas

Once you understand the basics, try adding:

- [ ] Password reset functionality
- [ ] Email verification
- [ ] User roles and permissions
- [ ] Posts CRUD operations
- [ ] Profile editing
- [ ] File upload (avatar)
- [ ] Admin panel
- [ ] API endpoints
- [ ] AJAX form submissions
- [ ] Input validation with JavaScript

## 🔧 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Posts Table
```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## 🐛 Common Issues

### Database Connection Problems
- Check MAMP/XAMPP is running
- Verify database credentials in `config/Database.php`
- Ensure database `mvc_learning_db` exists

### Permission Issues
- Make sure web server has read access to all files
- Check file permissions (755 for directories, 644 for files)

### Session Issues
- Ensure `session_start()` is called before any output
- Check if sessions are enabled in PHP configuration

## 📖 Educational Comments

Every file in this project contains extensive educational comments explaining:

- **Why** certain decisions were made
- **How** the MVC pattern is implemented
- **What** security considerations are important
- **Where** to find more information

Look for comment blocks like:
```php
/**
 * =============================================================================
 * EDUCATIONAL SECTION
 * =============================================================================
 * Explanation of concepts...
 */
```

## 🤝 Contributing

This is an educational project. If you find errors or have suggestions for better explanations, feel free to contribute!

## 📝 License

This project is for educational purposes. Feel free to use and modify for learning.

---

**Happy Learning! 🎉**

Remember: The goal is not just to make it work, but to understand *how* and *why* it works!

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Pattern Learning Exercise</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>MVC Pattern Learning Exercise</h1>
        </div>
    </div>
    
    <div class="nav">
        <div class="container">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Welcome to the MVC Learning Project!</h2>
            <p>This project demonstrates the Model-View-Controller (MVC) pattern using PHP for user authentication. It's designed as a learning exercise with extensive comments and explanations.</p>
        </div>
        
        <div class="card">
            <h3>🗄️ Project Structure</h3>
            <pre style="background: #f8f9fa; padding: 1rem; border-radius: 4px;">
mvc/
├── <strong>config/</strong>
│   └── Database.php          # Database connection configuration
├── <strong>models/</strong>
│   ├── User.php              # User model (handles user data)
│   └── Post.php              # Post model (demonstrates relationships)
├── <strong>views/</strong>
│   ├── auth/
│   │   ├── login.php         # Login form view
│   │   └── register.php      # Registration form view
│   └── dashboard.php         # Protected dashboard view
├── <strong>controllers/</strong>
│   └── AuthController.php    # Authentication controller
├── <strong>assets/css/</strong>
│   └── style.css             # Basic styling
├── database.sql              # Database schema and sample data
├── index.php                 # This welcome page
├── login.php                 # Login page entry point
├── register.php              # Registration page entry point
├── process_login.php         # Login form handler
├── process_register.php      # Registration form handler
├── dashboard.php             # Dashboard entry point
└── logout.php                # Logout handler
            </pre>
        </div>
        
        <div class="card">
            <h3>📚 What is MVC?</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div style="background: #e8f5e8; padding: 1rem; border-radius: 4px;">
                    <h4>📊 Model</h4>
                    <ul>
                        <li>Manages data and business logic</li>
                        <li>Handles database operations</li>
                        <li>Validates data</li>
                        <li>Independent of presentation</li>
                    </ul>
                </div>
                <div style="background: #e8f0ff; padding: 1rem; border-radius: 4px;">
                    <h4>👁️ View</h4>
                    <ul>
                        <li>Handles user interface</li>
                        <li>Displays data to users</li>
                        <li>Collects user input</li>
                        <li>No business logic</li>
                    </ul>
                </div>
                <div style="background: #fff0e8; padding: 1rem; border-radius: 4px;">
                    <h4>🎮 Controller</h4>
                    <ul>
                        <li>Coordinates Model and View</li>
                        <li>Handles user requests</li>
                        <li>Manages application flow</li>
                        <li>Processes user input</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3>🚀 Getting Started</h3>
            <ol>
                <li><strong>Setup Database:</strong>
                    <ul>
                        <li>Create a database named <code>mvc_learning_db</code></li>
                        <li>Import the <code>database.sql</code> file</li>
                        <li>Update database credentials in <code>config/Database.php</code> if needed</li>
                    </ul>
                </li>
                <li><strong>Start MAMP/XAMPP:</strong> Make sure your local server is running</li>
                <li><strong>Access the Project:</strong> Visit <code>http://localhost/mvc/</code></li>
                <li><strong>Test the System:</strong>
                    <ul>
                        <li>Try registering a new account</li>
                        <li>Login with: username <code>johndoe</code>, password <code>password123</code></li>
                        <li>Explore the dashboard</li>
                    </ul>
                </li>
            </ol>
        </div>
        
        <div class="card">
            <h3>🔧 Features Implemented</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <h4>Authentication</h4>
                    <ul>
                        <li>User registration</li>
                        <li>User login</li>
                        <li>Session management</li>
                        <li>Logout functionality</li>
                    </ul>
                </div>
                <div>
                    <h4>Security</h4>
                    <ul>
                        <li>Password hashing</li>
                        <li>SQL injection prevention</li>
                        <li>XSS protection</li>
                        <li>Input validation</li>
                    </ul>
                </div>
                <div>
                    <h4>Database</h4>
                    <ul>
                        <li>User management</li>
                        <li>Relationship example (Posts)</li>
                        <li>PDO with prepared statements</li>
                        <li>Sample data</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3>💡 Learning Opportunities</h3>
            <p>Each file contains extensive comments explaining:</p>
            <ul>
                <li>How MVC pattern works</li>
                <li>Security best practices</li>
                <li>Database design principles</li>
                <li>Code organization</li>
                <li>Error handling</li>
                <li>Session management</li>
            </ul>
        </div>
        
        <div class="card">
            <h3>🎯 Ready to Start?</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="register.php" class="btn btn-success">Create Account</a>
                <a href="login.php" class="btn btn-primary">Login</a>
            </div>
        </div>
        
        <div class="card">
            <h3>📖 Study Guide</h3>
            <p>To understand this project better, examine the files in this order:</p>
            <ol>
                <li><code>database.sql</code> - Understand the data structure</li>
                <li><code>config/Database.php</code> - Database connection</li>
                <li><code>models/User.php</code> - Data layer (Model)</li>
                <li><code>controllers/AuthController.php</code> - Business logic (Controller)</li>
                <li><code>views/auth/login.php</code> - Presentation layer (View)</li>
                <li><code>login.php</code> - Entry point that ties everything together</li>
            </ol>
        </div>
    </div>
</body>
</html>

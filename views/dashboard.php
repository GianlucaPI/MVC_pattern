<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - MVC Learning</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!--
    =============================================================================
    DASHBOARD VIEW - PROTECTED PAGE DEMONSTRATION
    =============================================================================
    
    This view demonstrates:
    1. Protected pages (requires authentication)
    2. Displaying user session data
    3. Navigation for authenticated users
    4. Logout functionality
    -->
    
    <div class="header">
        <div class="container">
            <h1>MVC Learning Project - Dashboard</h1>
        </div>
    </div>
    
    <div class="nav">
        <div class="container">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
    
    <div class="container">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Welcome to Your Dashboard</h2>
            <p>You have successfully logged in! This is a protected page that can only be accessed by authenticated users.</p>
        </div>
        
        <!--
        DISPLAYING USER INFORMATION
        ==========================
        The Controller passed user data to this view
        Notice how we access session data safely
        -->
        <div class="card">
            <h3>Your Account Information</h3>
            <div class="user-info">
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Account Status:</strong> 
                    <span style="color: <?php echo $user['is_active'] ? 'green' : 'red'; ?>;">
                        <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </p>
                <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
        
        <!--
        UNDERSTANDING AUTHENTICATION FLOW
        ================================
        -->
        <div class="card">
            <h3>How Authentication Works in MVC</h3>
            <ol>
                <li><strong>Login Form (View):</strong> User enters credentials</li>
                <li><strong>Controller Processing:</strong> AuthController validates input</li>
                <li><strong>Model Authentication:</strong> User model checks database</li>
                <li><strong>Session Management:</strong> Controller stores user data in session</li>
                <li><strong>Protected Pages:</strong> Controller checks session before showing views</li>
                <li><strong>Logout:</strong> Controller destroys session data</li>
            </ol>
        </div>
        
        <!--
        SESSION SECURITY DEMONSTRATION
        =============================
        -->
        <div class="card">
            <h3>Session Security Features</h3>
            <ul>
                <li><strong>Password Hashing:</strong> Passwords are never stored in plain text</li>
                <li><strong>Session Management:</strong> User state is maintained securely</li>
                <li><strong>Input Sanitization:</strong> All user input is cleaned and validated</li>
                <li><strong>SQL Injection Prevention:</strong> Prepared statements protect the database</li>
                <li><strong>XSS Prevention:</strong> Output is escaped to prevent script injection</li>
            </ul>
        </div>
        
        <!--
        NEXT STEPS FOR LEARNING
        =======================
        -->
        <div class="card">
            <h3>What You Can Learn Next</h3>
            <ul>
                <li>Add user profile editing functionality</li>
                <li>Implement password reset feature</li>
                <li>Add user roles and permissions</li>
                <li>Create the Posts management system</li>
                <li>Add form validation with JavaScript</li>
                <li>Implement AJAX for dynamic updates</li>
                <li>Add file upload functionality</li>
                <li>Create an admin panel</li>
            </ul>
        </div>
        
        <!--
        ACTIONS
        =======
        -->
        <div class="card">
            <h3>Available Actions</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="logout.php" class="btn btn-danger">Logout</a>
                <a href="#" class="btn btn-primary" onclick="alert('Feature coming soon!')">Edit Profile</a>
                <a href="#" class="btn btn-success" onclick="alert('Feature coming soon!')">View Posts</a>
            </div>
        </div>
        
        <!--
        DEBUGGING INFORMATION (REMOVE IN PRODUCTION)
        ===========================================
        -->
        <div class="card" style="background-color: #f8f9fa; border: 1px dashed #ccc;">
            <h3>Debug Information (Development Only)</h3>
            <p><strong>Current Session Data:</strong></p>
            <pre style="background: #e9ecef; padding: 1rem; border-radius: 4px; overflow-x: auto;">
<?php
// Display session data for learning purposes
$sessionData = [
    'user_id' => $_SESSION['user_id'] ?? 'Not set',
    'username' => $_SESSION['username'] ?? 'Not set',
    'full_name' => $_SESSION['full_name'] ?? 'Not set',
    'logged_in' => $_SESSION['logged_in'] ?? 'Not set',
];
echo htmlspecialchars(print_r($sessionData, true));
?>
            </pre>
            <p><em>Note: This debug information should be removed in production for security reasons.</em></p>
        </div>
    </div>
    
    <!--
    UNDERSTANDING PROTECTED PAGES
    =============================
    
    This page is "protected" because:
    1. The Controller checks if user is logged in before showing this view
    2. If not logged in, user is redirected to login page
    3. Session data is used to maintain authentication state
    4. User information is safely retrieved from the database
    
    MVC Benefits Demonstrated:
    - SEPARATION OF CONCERNS: View only handles presentation
    - SECURITY: Controller handles authentication logic
    - REUSABILITY: Same authentication can protect many pages
    - MAINTAINABILITY: Easy to modify authentication rules
    -->
</body>
</html>

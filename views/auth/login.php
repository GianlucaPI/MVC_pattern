<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - MVC Learning</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!--
    =============================================================================
    LOGIN VIEW - THE "V" IN MVC PATTERN
    =============================================================================
    
    WHAT IS A VIEW?
    ==============
    The View is responsible for:
    1. Presenting data to the user
    2. Handling user interface elements
    3. Displaying information received from the Controller
    4. Collecting user input (forms)
    
    IMPORTANT PRINCIPLES:
    - Views should contain minimal PHP logic
    - Views should NOT directly access Models or databases
    - Views receive data from Controllers through variables
    - Views focus on presentation, not business logic
    -->
    
    <!-- Header section -->
    <div class="header">
        <div class="container">
            <h1>MVC Learning Project</h1>
        </div>
    </div>
    
    <!-- Navigation -->
    <div class="nav">
        <div class="container">
            <ul>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>
    </div>
    
    <div class="container">
        <div class="form-container">
            <h2>Login to Your Account</h2>
            
            <?php
            /**
             * DISPLAYING FLASH MESSAGES
             * ========================
             * The Controller passes messages through session variables
             * This demonstrates how Controllers communicate with Views
             */
            ?>
            
            <!-- Display success messages -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Display error messages -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!--
            THE LOGIN FORM
            =============
            This form submits to process_login.php, which will instantiate
            the AuthController and call the processLogin() method
            
            SECURITY NOTES:
            - Always use POST for sensitive data
            - Form data will be validated by the Controller
            - Controller will sanitize input before passing to Model
            -->
            <form action="process_login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        placeholder="Enter your username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="Enter your password"
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-full">Login</button>
                </div>
            </form>
            
            <div class="text-center mt-2">
                <p>Don't have an account? <a href="register.php" class="link">Register here</a></p>
            </div>
            
            <!-- 
            EDUCATIONAL NOTE: DEFAULT LOGIN CREDENTIALS
            ==========================================
            For testing purposes, you can use these credentials:
            Username: johndoe, Password: password123
            Username: janedoe, Password: password123
            Username: admin, Password: password123
            
            (These are created by the sample data in database.sql)
            -->
            <div class="alert alert-success mt-2">
                <strong>For Testing:</strong><br>
                Username: <code>johndoe</code><br>
                Password: <code>password123</code>
            </div>
        </div>
    </div>
    
    <!--
    MVC FLOW EXPLANATION:
    ====================
    
    1. User sees this VIEW (login.php)
    2. User fills form and clicks submit
    3. Form posts to process_login.php
    4. process_login.php creates AuthController
    5. AuthController::processLogin() is called
    6. Controller validates input
    7. Controller calls User Model to authenticate
    8. Model checks database and returns result
    9. Controller processes result
    10. Controller redirects to appropriate VIEW
    11. User sees result (dashboard or login with errors)
    
    This separation allows:
    - VIEW: Focus on presentation
    - CONTROLLER: Handle user input and flow
    - MODEL: Manage data and business logic
    -->
</body>
</html>

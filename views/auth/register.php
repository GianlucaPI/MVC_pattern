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
    REGISTRATION VIEW - USER SIGN UP INTERFACE
    =============================================================================
    
    This view demonstrates:
    1. Form handling with multiple input fields
    2. Client-side validation (basic)
    3. Server-side validation feedback
    4. Data preservation on validation errors
    -->
    
    <div class="header">
        <div class="container">
            <h1>MVC Learning Project</h1>
        </div>
    </div>
    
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
            <h2>Create New Account</h2>
            
            <!-- Display messages from Controller -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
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
            REGISTRATION FORM
            ================
            This form collects all necessary data for user registration
            Notice how we preserve user input on validation errors
            -->
            <form action="process_register.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        placeholder="Choose a username (3-50 characters)"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    >
                    <small>Must be 3-50 characters long</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        placeholder="Enter your email address"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        required
                        placeholder="Enter your full name"
                        value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="Choose a password (minimum 6 characters)"
                    >
                    <small>Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        required
                        placeholder="Confirm your password"
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-success btn-full">Create Account</button>
                </div>
            </form>
            
            <div class="text-center mt-2">
                <p>Already have an account? <a href="login.php" class="link">Login here</a></p>
            </div>
            
            <!--
            EDUCATIONAL NOTES
            ================
            -->
            <div class="card mt-2">
                <h3>Learning Notes:</h3>
                <ul>
                    <li><strong>Form Validation:</strong> The Controller validates all input before sending to the Model</li>
                    <li><strong>Password Security:</strong> Passwords are hashed using PHP's password_hash() function</li>
                    <li><strong>Data Preservation:</strong> Form retains valid input if some fields have errors</li>
                    <li><strong>XSS Prevention:</strong> All output is escaped using htmlspecialchars()</li>
                    <li><strong>SQL Injection Prevention:</strong> Model uses prepared statements</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!--
    CLIENT-SIDE VALIDATION (OPTIONAL ENHANCEMENT)
    ============================================
    You could add JavaScript here to provide immediate feedback
    But remember: ALWAYS validate on the server side too!
    -->
    <script>
        // Simple password confirmation check
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

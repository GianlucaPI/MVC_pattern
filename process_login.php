<?php
/**
 * =============================================================================
 * LOGIN PROCESSING ENTRY POINT
 * =============================================================================
 * 
 * This file handles the login form submission
 * It's called when the user submits the login form
 * 
 * WORKFLOW:
 * 1. User submits login form (POST request)
 * 2. This file creates AuthController
 * 3. Controller processes the login attempt
 * 4. Controller redirects based on result
 */

require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->processLogin();
?>

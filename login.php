<?php
/**
 * =============================================================================
 * LOGIN PAGE ENTRY POINT
 * =============================================================================
 * 
 * This file serves as the entry point for the login page
 * It demonstrates the MVC pattern in action:
 * 
 * 1. User requests login.php
 * 2. This file creates the Controller
 * 3. Controller decides what to show
 * 4. Controller includes the appropriate View
 * 
 * IMPORTANT: This is a "thin" entry point
 * All logic is handled by the Controller
 */

// Include the authentication controller
require_once 'controllers/AuthController.php';

// Create controller instance
$authController = new AuthController();

// Show the login form
// The controller will handle all the logic:
// - Check if user is already logged in
// - Display any flash messages
// - Include the login view
$authController->showLogin();
?>

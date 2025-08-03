<?php
/**
 * =============================================================================
 * REGISTRATION PAGE ENTRY POINT
 * =============================================================================
 * 
 * Entry point for user registration
 * Follows the same pattern as login.php
 */

require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->showRegister();
?>

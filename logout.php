<?php
/**
 * =============================================================================
 * LOGOUT ENTRY POINT
 * =============================================================================
 * 
 * Handles user logout
 */

require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->logout();
?>

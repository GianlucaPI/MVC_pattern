<?php
/**
 * =============================================================================
 * DASHBOARD ENTRY POINT
 * =============================================================================
 * 
 * Protected page that requires authentication
 * Demonstrates how to protect pages in MVC pattern
 */

require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->showDashboard();
?>

<?php
/**
 * =============================================================================
 * REGISTRATION PROCESSING ENTRY POINT
 * =============================================================================
 * 
 * This file handles the registration form submission
 */

require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->processRegister();
?>

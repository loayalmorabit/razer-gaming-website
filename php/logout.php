<?php
/**
 * Logout Script
 *
 * This script handles user logout by destroying the session
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Include authentication functions
require_once 'auth.php';

// Logout the user
logoutUser();

// Redirect to login page
header('Location: ../login.php');
exit();
?>

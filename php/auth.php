<?php
/**
 * Authentication Helper Functions
 *
 * This file contains functions for user authentication,
 * session management, and security checks
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 *
 * @return boolean True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Check if current user is admin
 *
 * @return boolean True if user is admin, false otherwise
 */
function isAdmin() {
    return isset($_SESSION['username']) && $_SESSION['username'] === 'admin';
}

/**
 * Redirect to login page if user is not logged in
 * Used to protect pages that require authentication
 *
 * @param string $redirect_url URL to redirect to after login
 */
function requireLogin($redirect_url = '') {
    if (!isLoggedIn()) {
        if ($redirect_url) {
            $_SESSION['redirect_after_login'] = $redirect_url;
        }
        header('Location: login.php');
        exit();
    }
}

/**
 * Redirect to login page if user is not admin
 * Used to protect admin-only pages
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: index.php');
        exit();
    }
}

/**
 * Login user and create session
 *
 * @param int $user_id User's ID from database
 * @param string $username User's username
 */
function loginUser($user_id, $username) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = time();
}

/**
 * Logout user and destroy session
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = array();

    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destroy the session
    session_destroy();
}

/**
 * Validate username format
 *
 * @param string $username Username to validate
 * @return boolean True if valid, false otherwise
 */
function validateUsername($username) {
    // Username must be 3-50 characters, alphanumeric and underscores only
    return preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username);
}

/**
 * Validate email format
 *
 * @param string $email Email to validate
 * @return boolean True if valid, false otherwise
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate password strength
 *
 * @param string $password Password to validate
 * @return boolean True if valid, false otherwise
 */
function validatePassword($password) {
    // Password must be at least 6 characters
    return strlen($password) >= 6;
}

/**
 * Sanitize user input to prevent XSS attacks
 *
 * @param string $data Data to sanitize
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}
?>

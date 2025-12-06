<?php
/**
 * Database Connection File
 *
 * This file establishes a connection to the MySQL database
 * Used by all PHP pages that need database access
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Database configuration constants
define('DB_HOST', 'localhost');      // Database host (XAMPP default)
define('DB_USER', 'root');           // Database username (XAMPP default)
define('DB_PASS', '');               // Database password (XAMPP default is empty)
define('DB_NAME', 'razer_website');  // Database name

/**
 * Create database connection using MySQLi
 * MySQLi is chosen for better security and performance
 */
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

/**
 * Check if connection was successful
 * If connection fails, display error and stop script execution
 */
if ($conn->connect_error) {
    // In production, you should log this error instead of displaying it
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Set character set to UTF-8 for proper handling of special characters
 * This prevents encoding issues with international characters
 */
$conn->set_charset("utf8mb4");

// Connection successful - ready for database queries
// No need to output anything here as this file is included in other scripts
?>

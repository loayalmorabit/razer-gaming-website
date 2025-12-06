<?php
/**
 * Admin Account Setup Script
 *
 * Run this script ONCE to create/reset the admin account
 * Access: http://localhost/web1/setup_admin.php
 */

require_once 'php/db_connect.php';

// Admin credentials
$username = 'admin';
$email = 'admin@razer.com';
$password = 'admin123';
$full_name = 'Administrator';

// Hash the password properly
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin user already exists
$check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$check_stmt->bind_param("s", $username);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing admin user
    $update_stmt = $conn->prepare("UPDATE users SET password = ?, email = ?, full_name = ? WHERE username = ?");
    $update_stmt->bind_param("ssss", $hashed_password, $email, $full_name, $username);

    if ($update_stmt->execute()) {
        echo "✅ Admin account password has been RESET successfully!<br><br>";
    } else {
        echo "❌ Error updating admin account: " . $conn->error . "<br><br>";
    }
    $update_stmt->close();
} else {
    // Create new admin user
    $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);

    if ($insert_stmt->execute()) {
        echo "✅ Admin account has been CREATED successfully!<br><br>";
    } else {
        echo "❌ Error creating admin account: " . $conn->error . "<br><br>";
    }
    $insert_stmt->close();
}

$check_stmt->close();

echo "<strong>Admin Login Credentials:</strong><br>";
echo "Username: <code style='background: #f0f0f0; padding: 2px 8px;'>admin</code><br>";
echo "Password: <code style='background: #f0f0f0; padding: 2px 8px;'>admin123</code><br><br>";

echo "<a href='login.php' style='display: inline-block; background: #00FF00; color: #111; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;'>Go to Login Page</a><br><br>";

echo "<hr>";
echo "<small style='color: #666;'>⚠️ For security, delete this file (setup_admin.php) after setup is complete.</small>";

$conn->close();
?>
